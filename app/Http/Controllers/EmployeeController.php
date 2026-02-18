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
        $message = 'Employee created successfully';
        $user = null;

        // Index page modal uses "create_account", create page uses "user"
        $createUserAccount = !empty($data['user']) || !empty($data['create_account']);

        if ($createUserAccount) {
            // Login username: index modal sends "username", create page sends "name"
            $loginName = trim((string) ($data['username'] ?? $data['name'] ?? ''));

            $this->validate($request, [
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users')->where(function ($query) {
                        return $query->where('is_deleted', false);
                    }),
                ],
                'password' => 'required|min:6',
            ]);

            if ($loginName === '') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'username' => ['Please enter a username when creating an account.'],
                ]);
            }
            $existing = User::where('name', $loginName)->where('is_deleted', false)->first();
            if ($existing) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'username' => ['This username has already been taken.'],
                ]);
            }

            // Prepare user data - only include User model fillable fields
            $userData = [
                'name' => $loginName,
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'phone' => $data['phone_number'] ?? null,
                'role_id' => $data['role_id'] ?? null,
                'biller_id' => $data['biller_id'] ?? null,
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'is_active' => true,
                'is_deleted' => false,
                'onboarding_completed' => false,
            ];

            // Create user and get the created instance directly
            $user = User::create($userData);
            $data['user_id'] = $user->id;
            
            // Send email notification with credentials using superadmin mail settings
            if($user->email) {
                // Get superadmin mail settings from landlord database
                $mail_setting = null;
                if(config('database.connections.saleprosaas_landlord')) {
                    $mail_setting_data = DB::connection('saleprosaas_landlord')
                        ->table('mail_settings')
                        ->latest()
                        ->first();
                    
                    if($mail_setting_data) {
                        // Create MailSetting object from superadmin settings
                        $mail_setting_array = [
                            'driver' => $mail_setting_data->driver,
                            'host' => $mail_setting_data->host,
                            'port' => $mail_setting_data->port,
                            'from_address' => $mail_setting_data->from_address,
                            'from_name' => $mail_setting_data->from_name,
                            'username' => $mail_setting_data->username,
                            'password' => $mail_setting_data->password,
                            'encryption' => $mail_setting_data->encryption,
                        ];
                        $mail_setting = new MailSetting();
                        foreach ($mail_setting_array as $key => $value) {
                            $mail_setting->$key = $value;
                        }
                    }
                }
                
                if($mail_setting) {
                    $this->setMailInfo($mail_setting);
                    try {
                        // Prepare email data with password (plain text for email) and login URL
                        $emailData = [
                            'name' => $user->name,
                            'email' => $user->email,
                            'password' => $data['password'], // Plain password for email
                            'phone' => $user->phone,
                            'login_url' => url('/login'),
                        ];
                        Mail::to($user->email)->send(new UserDetails($emailData));
                        $message = 'Employee created successfully and added to user list. Credentials have been sent via email.';
                    }
                    catch(\Exception $e){
                        Log::error('Employee user creation email error: ' . $e->getMessage());
                        $message = 'Employee created successfully and added to user list. Email could not be sent. Please check superadmin mail settings.';
                    }
                } else {
                    Log::warning('Employee user creation email not sent: Superadmin mail settings not configured');
                    $message = 'Employee created successfully and added to user list. Email could not be sent. Please configure superadmin mail settings.';
                }
            }
        }
        
        //validation in employee table
        $this->validate($request, [
            'email' => [
                'required',
                'email',
                'max:255',
                    Rule::unique('employees')->where(function ($query) {
                    return $query->where('is_active', true);
                }),
            ],
            'image' => 'image|mimes:jpg,jpeg,png,gif|max:100000',
        ]);

        $image = $request->image;
        if ($image) {
            $ext = pathinfo($image->getClientOriginalName(), PATHINFO_EXTENSION);
            $imageName = date("Ymdhis");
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
        
        // Prepare employee data - exclude user account fields
        $employeeData = [
            'name' => $data['employee_name'] ?? $data['name'] ?? '',
            'email' => $data['email'],
            'phone_number' => $data['phone_number'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'country' => $data['country'] ?? null,
            'staff_id' => $data['staff_id'] ?? null,
            'user_id' => $data['user_id'] ?? null,
            'image' => $data['image'] ?? null,
            'is_active' => true,
        ];
        
        Employee::create($employeeData);

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message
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
        //validation in employee table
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
            $imageName = date("Ymdhis");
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
            if($lims_employee_data->user_id){
                $lims_user_data = User::find($lims_employee_data->user_id);
                $lims_user_data->is_deleted = true;
                $lims_user_data->save();
            }
            $lims_employee_data->is_active = false;
            $lims_employee_data->save();

            $this->fileDelete(public_path('images/employee/'), $lims_employee_data->image);
        }

        return 'Employee deleted successfully!';
    }


    public function destroy($id)
    {
        $lims_employee_data = Employee::find($id);
        if($lims_employee_data->user_id){
            $lims_user_data = User::find($lims_employee_data->user_id);
            $lims_user_data->is_deleted = true;
            $lims_user_data->save();
        }

        $this->fileDelete(public_path('images/employee/'), $lims_employee_data->image);

        // if($lims_employee_data->image && !config('database.connections.saleprosaas_landlord')) {
        //     unlink('images/employee/'.$lims_employee_data->image);
        // }
        // elseif($lims_employee_data->image) {
        //     unlink('images/employee/'.$lims_employee_data->image);
        // }

        $lims_employee_data->is_active = false;
        $lims_employee_data->save();
        return redirect('employees')->with('not_permitted', __('db.Employee deleted successfully'));
    }
}
