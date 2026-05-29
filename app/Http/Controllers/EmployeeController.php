<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\Warehouse;
use App\Models\Biller;
use App\Models\Employee;
use App\Models\User;
use App\Models\Department;
use App\Models\MailSetting;
use App\Mail\UserDetails;
use Auth;
use Illuminate\Validation\Rule;
use App\Traits\TenantInfo;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    use TenantInfo, \App\Traits\MailInfo;

    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('employees-index')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            if(empty($all_permission))
                $all_permission[] = 'dummy text';
            $lims_employee_all = Employee::where('is_active', true)->get();
            $lims_department_list = Department::where('is_active', true)->get();
            $lims_role_list = Role::where('is_active', true)->get();
            $numberOfEmployee = Employee::where('is_active', true)->count();
            return view('backend.employee.index', compact('lims_employee_all', 'lims_department_list', 'lims_role_list', 'all_permission', 'numberOfEmployee'));
        }
        else
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
    }

    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('employees-add')){
            $lims_role_list = Role::where('is_active', true)->get();
            $lims_warehouse_list = Warehouse::where('is_active', true)->get();
            $lims_biller_list = Biller::where('is_active', true)->get();
            $lims_department_list = Department::where('is_active', true)->get();
            $numberOfEmployee = Employee::where('is_active', true)->count();
            $numberOfUserAccount = User::where('is_active', true)->count();
            return view('backend.employee.create', compact('lims_role_list', 'lims_warehouse_list', 'lims_biller_list', 'lims_department_list', 'numberOfEmployee', 'numberOfUserAccount'));
        }
        else
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
    }

    public function store(Request $request)
    {
        $data = $request->except('image');
        $plainPassword = $data['password'];

        $employeeName = $this->resolveEmployeeName($data);
        $loginName = $this->resolveLoginUsername($data);

        $this->validate($request, [
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('is_deleted', false);
                }),
                Rule::unique('employees')->where(function ($query) {
                    return $query->where('is_active', true);
                }),
            ],
            'password' => 'required|min:6',
            'role_id' => 'required|integer|exists:roles,id',
            'department_id' => 'required|integer',
            'phone_number' => 'required|string|max:255',
            'image' => 'image|mimes:jpg,jpeg,png,gif|max:100000',
        ]);

        if ($employeeName === '') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'name' => ['Employee name is required.'],
            ]);
        }

        if ($loginName === '') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'username' => ['Username is required for login.'],
            ]);
        }

        if (User::where('name', $loginName)->where('is_deleted', false)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'username' => ['This username has already been taken.'],
            ]);
        }

        if ((int) $data['role_id'] > 2) {
            if (empty($data['warehouse_id'])) {
                $data['warehouse_id'] = Warehouse::where('is_active', true)->value('id');
            }
            if (empty($data['biller_id'])) {
                $data['biller_id'] = Biller::where('is_active', true)->value('id');
            }
        }

        $userData = [
            'name' => $loginName,
            'email' => $data['email'],
            'password' => bcrypt($plainPassword),
            'phone' => $data['phone_number'] ?? null,
            'role_id' => $data['role_id'],
            'biller_id' => $data['biller_id'] ?? null,
            'warehouse_id' => $data['warehouse_id'] ?? null,
            'is_active' => true,
            'is_deleted' => false,
            'onboarding_completed' => true,
        ];

        $employeePayload = [
            'name' => $employeeName,
            'email' => $data['email'],
            'phone_number' => $data['phone_number'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'country' => $data['country'] ?? null,
            'staff_id' => $data['staff_id'] ?? null,
            'is_active' => true,
        ];

        $image = $request->image;
        if ($image) {
            $ext = pathinfo($image->getClientOriginalName(), PATHINFO_EXTENSION);
            $imageName = date('Ymdhis');
            if (!config('database.connections.saleprosaas_landlord')) {
                $imageName = $imageName . '.' . $ext;
                $image->move(public_path('images/employee'), $imageName);
            } else {
                $imageName = $this->getTenantId() . '_' . $imageName . '.' . $ext;
                $image->move(public_path('images/employee'), $imageName);
            }
            $employeePayload['image'] = $imageName;
        }

        $user = null;
        try {
            DB::transaction(function () use ($userData, $employeePayload, &$user) {
                $user = $this->resolveEmployeeUserAccount($userData);
                $employeePayload['user_id'] = $user->id;
                Employee::create($employeePayload);
            });
        } catch (\Throwable $e) {
            Log::error('Employee creation failed: ' . $e->getMessage());

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Could not create employee account. If this person was employed before, try a different username or contact support.',
                ], 422);
            }

            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => ['Could not create employee account. If this person was employed before, try a different username or contact support.'],
            ]);
        }

        $emailResult = $this->sendEmployeeCredentialEmail($user, $plainPassword);
        if ($emailResult['sent']) {
            $message = 'Employee created successfully and added to user list. Credentials have been sent via email.';
        } elseif ($emailResult['reason'] === 'no_settings') {
            Log::warning('Employee user creation email not sent: mail settings not configured');
            $message = 'Employee created successfully and added to user list. Email could not be sent. Please configure superadmin mail settings.';
        } else {
            Log::error('Employee user creation email error: ' . $emailResult['error']);
            $message = 'Employee created successfully and added to user list. Email could not be sent. Please check superadmin mail settings.';
        }

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'email_sent' => $emailResult['sent'],
            ]);
        }

        return redirect('employees')->with('message', $message);
    }

    public function update(Request $request, $id)
    {
        $lims_employee_data = Employee::findOrFail($id);
        if($lims_employee_data->user_id){
            $this->validate($request, [
                'name' => [
                    'max:255',
                    Rule::unique('users')->ignore($lims_employee_data->user_id)->where(function ($query) {
                        return $query->where('is_deleted', false);
                    }),
                ],
                'email' => [
                    'email',
                    'max:255',
                        Rule::unique('users')->ignore($lims_employee_data->user_id)->where(function ($query) {
                        return $query->where('is_deleted', false);
                    }),
                ],
            ]);
        }
        $this->validate($request, [
            'email' => [
                'email',
                'max:255',
                    Rule::unique('employees')->ignore($lims_employee_data->id)->where(function ($query) {
                    return $query->where('is_active', true);
                }),
            ],
            'image' => 'image|mimes:jpg,jpeg,png,gif|max:100000',
        ]);

        $data = $request->except('image');
        $image = $request->image;
        if ($image) {
            $this->fileDelete(public_path('images/employee/'), $lims_employee_data->image);
            $ext = pathinfo($image->getClientOriginalName(), PATHINFO_EXTENSION);
            $imageName = date('Ymdhis');
            if(!config('database.connections.saleprosaas_landlord')) {
                $imageName = $imageName . '.' . $ext;
                $image->move(public_path('images/employee'), $imageName);
            }
            else {
                $imageName = $this->getTenantId() . '_' . $imageName . '.' . $ext;
                $image->move(public_path('images/employee'), $imageName);
            }
            $data['image'] = $imageName;
        }
        $lims_employee_data->update($data);
        return redirect('employees')->with('message', __('db.Employee updated successfully'));
    }

    public function deleteBySelection(Request $request)
    {
        $employee_id = $request['employeeIdArray'];
        foreach ($employee_id as $id) {
            $lims_employee_data = Employee::find($id);
            if ($lims_employee_data) {
                $this->permanentlyDeleteEmployee($lims_employee_data);
            }
        }

        return 'Employee deleted successfully!';
    }

    public function destroy($id)
    {
        $lims_employee_data = Employee::find($id);
        if (!$lims_employee_data) {
            return redirect('employees')->with('not_permitted', __('db.Employee not found'));
        }

        $this->permanentlyDeleteEmployee($lims_employee_data);

        return redirect('employees')->with('message', __('db.Employee deleted successfully'));
    }

    /**
     * Remove employee row and linked login user from the database (no soft-delete).
     */
    protected function permanentlyDeleteEmployee(Employee $employee): void
    {
        if ($employee->user_id) {
            User::where('id', $employee->user_id)->delete();
        }

        $this->fileDelete(public_path('images/employee/'), $employee->image);
        $employee->delete();
    }

    protected function resolveEmployeeName(array $data): string
    {
        if (!empty($data['employee_name'])) {
            return trim((string) $data['employee_name']);
        }

        if (!empty($data['username'])) {
            return trim((string) ($data['name'] ?? ''));
        }

        return trim((string) ($data['employee_name'] ?? $data['name'] ?? ''));
    }

    protected function resolveLoginUsername(array $data): string
    {
        if (!empty($data['username'])) {
            return trim((string) $data['username']);
        }

        if (!empty($data['employee_name']) && !empty($data['name'])) {
            return trim((string) $data['name']);
        }

        return trim((string) ($data['name'] ?? ''));
    }

    /**
     * Create or reactivate a login user for a new employee hire.
     * Clears stale soft-deleted rows so re-hires with the same email/username work.
     */
    protected function resolveEmployeeUserAccount(array $userData): User
    {
        $email = $userData['email'];
        $loginName = $userData['name'];

        User::where('is_deleted', true)
            ->where(function ($query) use ($email, $loginName) {
                $query->where('email', $email)
                    ->orWhere('name', $loginName);
            })
            ->delete();

        Employee::where('is_active', false)
            ->where('email', $email)
            ->delete();

        $existingUser = User::where('email', $email)->first();
        if ($existingUser) {
            if (!$existingUser->is_deleted) {
                throw new \RuntimeException('An active user already exists for this email.');
            }

            $existingUser->fill($userData);
            $existingUser->is_deleted = false;
            $existingUser->is_active = true;
            $existingUser->save();

            return $existingUser;
        }

        return User::create($userData);
    }

    protected function sendEmployeeCredentialEmail(User $user, string $plainPassword): array
    {
        if (!$user->email) {
            return ['sent' => false, 'reason' => 'no_email', 'error' => null];
        }

        $mail_setting = $this->resolveMailSetting();
        if (!$mail_setting) {
            return ['sent' => false, 'reason' => 'no_settings', 'error' => null];
        }

        $this->setMailInfo($mail_setting);

        try {
            Mail::to($user->email)->send(new UserDetails([
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
                'phone' => $user->phone,
                'login_url' => url('/login'),
            ]));

            return ['sent' => true, 'reason' => null, 'error' => null];
        } catch (\Exception $e) {
            return ['sent' => false, 'reason' => 'send_failed', 'error' => $e->getMessage()];
        }
    }
}
