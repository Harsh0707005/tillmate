<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Mail\PayrollDetails;
use Illuminate\Support\Facades\Mail;
use App\Models\MailSetting;

class PayrollController extends Controller
{
    /**
     * Get payroll data for mobile app data table
     */
    public function payrollData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('payroll')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            // Get pagination parameters
            $page = (int) $request->input('page', 1);
            $perPage = (int) $request->input('per_page', 20);
            $search = $request->input('search', '');
            $sortBy = $request->input('sort_by', 'id');
            $sortOrder = $request->input('sort_order', 'desc');

            // Build query
            $general_setting = DB::table('general_settings')->latest()->first();

            if ($user->role_id > 2 && $general_setting && $general_setting->staff_access == 'own') {
                $query = Payroll::where('user_id', $user->id);
            } else {
                $query = Payroll::query();
            }

            // Apply search filter
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('reference_no', 'like', "%{$search}%")
                        ->orWhere('amount', 'like', "%{$search}%")
                        ->orWhereHas('employee', function ($eq) use ($search) {
                            $eq->where('name', 'like', "%{$search}%");
                        });
                });
            }

            // Get total count before pagination
            $total = $query->count();

            // Apply sorting and pagination
            $payrolls = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            // Load employee relationship
            $payrolls->load('employee');

            // Format data for mobile app
            $formattedData = $payrolls->map(function ($payroll) {
                return [
                    'id' => $payroll->id,
                    'reference_no' => $payroll->reference_no,
                    'employee_id' => $payroll->employee_id,
                    'employee_name' => $payroll->employee ? $payroll->employee->name : null,
                    'account_id' => $payroll->account_id,
                    'amount' => $payroll->amount,
                    'paying_method' => $payroll->paying_method,
                    'note' => $payroll->note,
                    'user_id' => $payroll->user_id,
                    'created_at' => $payroll->created_at ? $payroll->created_at->toISOString() : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => ceil($total / $perPage),
                    'from' => ($page - 1) * $perPage + 1,
                    'to' => min($page * $perPage, $total),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Payroll data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch payroll data'
            ], 500);
        }
    }

    /**
     * Get single payroll details
     */
    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('payroll')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $payroll = Payroll::with('employee')->findOrFail($id);

            // Check staff access
            $general_setting = DB::table('general_settings')->latest()->first();
            if ($user->role_id > 2 && $general_setting && $general_setting->staff_access == 'own') {
                if ($payroll->user_id != $user->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You are not allowed to access this payroll'
                    ], 403);
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $payroll->id,
                    'reference_no' => $payroll->reference_no,
                    'employee_id' => $payroll->employee_id,
                    'employee_name' => $payroll->employee ? $payroll->employee->name : null,
                    'account_id' => $payroll->account_id,
                    'amount' => $payroll->amount,
                    'paying_method' => $payroll->paying_method,
                    'note' => $payroll->note,
                    'user_id' => $payroll->user_id,
                    'created_at' => $payroll->created_at ? $payroll->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Payroll show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payroll not found'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('payroll')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $payroll = Payroll::findOrFail($id);

            // Check staff access
            $general_setting = DB::table('general_settings')->latest()->first();
            if ($user->role_id > 2 && $general_setting && $general_setting->staff_access == 'own') {
                if ($payroll->user_id != $user->id) {
                    return response()->json(['success' => false, 'message' => 'You are not allowed to delete this payroll'], 403);
                }
            }

            $payroll->delete();

            return response()->json(['success' => true, 'message' => 'Payroll deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Payroll delete error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete payroll'], 500);
        }
    }

    use \App\Traits\MailInfo;

    /**
     * Create new payroll
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);
            if (!$role->hasPermissionTo('payroll')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $data = $request->all();

            // Validate required fields
            if (!isset($data['employee_id']) || !isset($data['account_id']) || !isset($data['amount']) || !isset($data['paying_method'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing required fields'
                ], 400);
            }

            if (isset($data['created_at']))
                $data['created_at'] = date("Y-m-d", strtotime(str_replace("/", "-", $data['created_at'])));
            else
                $data['created_at'] = date("Y-m-d");

            $data['reference_no'] = 'payroll-' . date("Ymd") . '-' . date("his");
            $data['user_id'] = $user->id;

            $payroll = Payroll::create($data);

            $message = 'Payroll created successfully';

            try {
                // collecting mail data
                $lims_employee_data = Employee::find($data['employee_id']);
                if ($lims_employee_data && $lims_employee_data->email) {
                    $mail_data['reference_no'] = $data['reference_no'];
                    $mail_data['amount'] = $data['amount'];
                    $mail_data['name'] = $lims_employee_data->name;
                    $mail_data['email'] = $lims_employee_data->email;
                    // API might not have config('currency') set correctly for view, but we can try
                    $mail_data['currency'] = config('currency');

                    $mail_setting = MailSetting::latest()->first();
                    if ($mail_setting) {
                        $this->setMailInfo($mail_setting);
                        Mail::to($mail_data['email'])->send(new PayrollDetails($mail_data));
                    }
                }
            } catch (\Exception $e) {
                // Ignore mail errors in API to prevent failure of creation
                Log::error('Payroll mail error: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $payroll
            ], 201);

        } catch (\Exception $e) {
            Log::error('Payroll create error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create payroll: ' . $e->getMessage()
            ], 500);
        }
    }
}
