<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use App\Models\Warehouse;
use App\Models\Biller;

class EmployeeController extends Controller
{
    /**
     * Get employees data for mobile app data table
     */
    public function employeeData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('employees-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            // Get DataTables parameters (mobile app uses these)
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $search = $request->input('search', '');

            // Build query
            $query = Employee::where('is_active', true);

            // Apply search filter
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhere('staff_id', 'like', "%{$search}%");
                });
            }

            // Get total count before pagination
            $total = $query->count();

            // Apply sorting and pagination
            $employees = $query->orderBy('id', 'desc')
                ->skip($start)
                ->take($length)
                ->get();

            // Load department relationship
            $employees->load('department');

            // Format data for mobile app (DataTables format)
            $formattedData = $employees->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'email' => $employee->email,
                    'phone_number' => $employee->phone_number ?? $employee->phone,
                    'phone' => $employee->phone_number ?? $employee->phone,
                    'employee_id' => $employee->staff_id,
                    'staff_id' => $employee->staff_id,
                    'department_id' => $employee->department_id,
                    'department' => $employee->department ? $employee->department->name : '',
                    'department_name' => $employee->department ? $employee->department->name : '',
                    'designation' => '', // Add if you have this field
                    'address' => $employee->address,
                    'city' => $employee->city,
                    'country' => $employee->country,
                    'image' => $employee->image ? url('images/employee/' . $employee->image) : null,
                    'user_id' => $employee->user_id,
                    'is_active' => $employee->is_active,
                    'created_at' => $employee->created_at ? $employee->created_at->toISOString() : null,
                ];
            });

            // Return DataTables format expected by mobile app
            return response()->json([
                'success' => true,
                'rows' => $formattedData,
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'title' => 'Employees',
                'columns' => [
                    ['name' => 'id', 'label' => 'ID', 'type' => 'text'],
                    ['name' => 'image', 'label' => 'Photo', 'type' => 'image'],
                    ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                    ['name' => 'employee_id', 'label' => 'Employee ID', 'type' => 'text'],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'text'],
                    ['name' => 'phone_number', 'label' => 'Phone', 'type' => 'text'],
                    ['name' => 'department', 'label' => 'Department', 'type' => 'text'],
                    [
                        'name' => 'options',
                        'label' => 'Actions',
                        'type' => 'row',
                        'children' => [
                            [
                                'type' => 'action',
                                'icon' => 'edit',
                                'action' => [
                                    'type' => 'form',
                                    'api_url' => '/employee/{id}/edit',
                                ],
                            ],
                            [
                                'type' => 'action',
                                'icon' => 'delete',
                                'action' => [
                                    'type' => 'delete',
                                    'api_url' => '/employee/{id}',
                                    'confirm_message' => 'Are you sure you want to delete this employee?',
                                ],
                            ],
                        ],
                    ],
                ],
                'add_url' => '/employees/add',
            ]);

        } catch (\Exception $e) {
            Log::error('Employee data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch employees data'
            ], 500);
        }
    }

    /**
     * Get single employee details
     */
    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('employees-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $employee = Employee::with('department')->where('is_active', true)->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'email' => $employee->email,
                    'phone_number' => $employee->phone_number,
                    'staff_id' => $employee->staff_id,
                    'department_id' => $employee->department_id,
                    'department_name' => $employee->department ? $employee->department->name : null,
                    'address' => $employee->address,
                    'city' => $employee->city,
                    'country' => $employee->country,
                    'image' => $employee->image ? url('images/employee/' . $employee->image) : null,
                    'user_id' => $employee->user_id,
                    'is_active' => $employee->is_active,
                    'created_at' => $employee->created_at ? $employee->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Employee show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Employee not found'
            ], 404);
        }
    }

    /**
     * Get employee edit form data
     */
    public function edit($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('employees-edit')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to edit employees'
                ], 403);
            }

            $employee = Employee::with('department')->where('is_active', true)->findOrFail($id);

            // Get departments for dropdown
            $departments = Department::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            // Get roles for dropdown
            $roles = Role::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'title' => 'Edit Employee',
                'data' => [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'email' => $employee->email,
                    'phone_number' => $employee->phone_number,
                    'staff_id' => $employee->staff_id,
                    'department_id' => $employee->department_id,
                    'address' => $employee->address,
                    'city' => $employee->city,
                    'country' => $employee->country,
                    'image' => $employee->image ? url('images/employee/' . $employee->image) : null,
                    'is_active' => $employee->is_active,
                ],
                'fields' => [
                    [
                        'name' => 'name',
                        'label' => 'Employee Name',
                        'type' => 'text',
                        'required' => true,
                        'value' => $employee->name,
                    ],
                    [
                        'name' => 'email',
                        'label' => 'Email',
                        'type' => 'email',
                        'required' => true,
                        'value' => $employee->email,
                    ],
                    [
                        'name' => 'phone_number',
                        'label' => 'Phone Number',
                        'type' => 'text',
                        'required' => false,
                        'value' => $employee->phone_number,
                    ],
                    [
                        'name' => 'staff_id',
                        'label' => 'Employee ID',
                        'type' => 'text',
                        'required' => false,
                        'value' => $employee->staff_id,
                    ],
                    [
                        'name' => 'department_id',
                        'label' => 'Department',
                        'type' => 'select',
                        'required' => false,
                        'value' => $employee->department_id,
                        'options' => $departments->map(function ($dept) {
                            return [
                                'value' => $dept->id,
                                'label' => $dept->name,
                            ];
                        }),
                    ],
                    [
                        'name' => 'address',
                        'label' => 'Address',
                        'type' => 'textarea',
                        'required' => false,
                        'value' => $employee->address,
                    ],
                    [
                        'name' => 'city',
                        'label' => 'City',
                        'type' => 'text',
                        'required' => false,
                        'value' => $employee->city,
                    ],
                    [
                        'name' => 'country',
                        'label' => 'Country',
                        'type' => 'text',
                        'required' => false,
                        'value' => $employee->country,
                    ],
                ],
                'submit_url' => '/employee/' . $id,
                'method' => 'PUT',
            ]);

        } catch (\Exception $e) {
            Log::error('Employee edit error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Employee not found'
            ], 404);
        }
    }

    /**
     * Update employee
     */
    public function update(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('employees-edit')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to edit employees'
                ], 403);
            }

            $employee = Employee::where('is_active', true)->findOrFail($id);

            // Validate input (image optional for multipart)
            $rules = [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:employees,email,' . $id,
                'phone_number' => 'nullable|string|max:20',
                'staff_id' => 'nullable|string|max:50',
                'department_id' => 'nullable|exists:departments,id',
                'address' => 'nullable|string',
                'city' => 'nullable|string|max:100',
                'country' => 'nullable|string|max:100',
            ];
            if ($request->hasFile('image')) {
                $rules['image'] = 'image|mimes:jpg,jpeg,png,gif|max:100000';
            }
            $validated = $request->validate($rules);

            $data = collect($validated)->except('image')->toArray();

            // Handle image upload if present
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                if ($employee->image && File::exists(public_path('images/employee/' . $employee->image))) {
                    File::delete(public_path('images/employee/' . $employee->image));
                }
                $ext = $image->getClientOriginalExtension();
                $imageName = date('Ymdhis') . '.' . $ext;
                $image->move(public_path('images/employee'), $imageName);
                $data['image'] = $imageName;
            }

            // Update employee
            $employee->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Employee updated successfully',
                'data' => [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'email' => $employee->email,
                    'phone_number' => $employee->phone_number,
                    'staff_id' => $employee->staff_id,
                    'department_id' => $employee->department_id,
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Employee update error', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update employee'
            ], 500);
        }
    }

    /**
     * Delete employee (soft delete by setting is_active to false)
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('employees-delete')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to delete employees'
                ], 403);
            }

            $employee = Employee::findOrFail($id);

            if ($employee->user_id) {
                User::where('id', $employee->user_id)->delete();
            }

            if ($employee->image && File::exists(public_path('images/employee/' . $employee->image))) {
                File::delete(public_path('images/employee/' . $employee->image));
            }

            $employee->delete();

            return response()->json([
                'success' => true,
                'message' => 'Employee deleted successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Employee delete error', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete employee'
            ], 500);
        }
    }

    /**
     * Get all departments for dropdown
     */
    public function getDepartments()
    {
        try {
            $departments = Department::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $departments
            ]);

        } catch (\Exception $e) {
            Log::error('Departments fetch error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch departments'
            ], 500);
        }
    }

    /**
     * Get all roles for dropdown
     */
    public function getRoles()
    {
        try {
            $roles = Role::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $roles
            ]);

        } catch (\Exception $e) {
            Log::error('Roles fetch error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch roles'
            ], 500);
        }
    }

    /**
     * Get all warehouses for dropdown
     */
    public function getWarehouses()
    {
        try {
            $warehouses = Warehouse::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $warehouses
            ]);

        } catch (\Exception $e) {
            Log::error('Warehouses fetch error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch warehouses'
            ], 500);
        }
    }

    /**
     * Get all billers for dropdown
     */
    public function getBillers()
    {
        try {
            $billers = Biller::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $billers
            ]);

        } catch (\Exception $e) {
            Log::error('Billers fetch error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch billers'
            ], 500);
        }
    }
    /**
     * Get all employees for dropdown
     */
    public function getEmployees()
    {
        try {
            $employees = Employee::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $employees
            ]);

        } catch (\Exception $e) {
            Log::error('Employees fetch error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch employees'
            ], 500);
        }
    }
}
