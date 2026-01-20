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
}
