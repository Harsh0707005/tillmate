<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class DepartmentController extends Controller
{
    private function checkPermission()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }
        $role = Role::find($user->role_id);
        if (!$role || !$role->hasPermissionTo('department')) {
            return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
        }
        return null;
    }

    /**
     * List all active departments (simple format for dropdowns)
     */
    public function index(Request $request)
    {
        if ($err = $this->checkPermission()) {
            return $err;
        }
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'is_active']);
        return response()->json([
            'success' => true,
            'data' => $departments,
        ]);
    }

    /**
     * Get departments data for mobile app data table
     */
    public function departmentData(Request $request)
    {
        if ($err = $this->checkPermission()) {
            return $err;
        }

        // Get DataTables parameters
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search', '');

        // Build query
        $query = Department::where('is_active', true);

        // Apply search filter
        if (!empty($search)) {
            $query->where('name', 'like', "%{$search}%");
        }

        // Get total count before pagination
        $total = $query->count();

        // Apply sorting and pagination
        $departments = $query->orderBy('name')
            ->skip($start)
            ->take($length)
            ->get();

        // Format data for mobile app
        $formattedData = $departments->map(function ($department) {
            return [
                'id' => $department->id,
                'name' => $department->name,
                'is_active' => $department->is_active,
                'created_at' => $department->created_at ? $department->created_at->toISOString() : null,
            ];
        });

        // Return DataTables format
        return response()->json([
            'success' => true,
            'rows' => $formattedData,
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'title' => 'Departments',
            'columns' => [
                ['name' => 'id', 'label' => 'ID', 'type' => 'text'],
                ['name' => 'name', 'label' => 'Department Name', 'type' => 'text'],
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
                                'api_url' => '/department/{id}/edit',
                            ],
                        ],
                        [
                            'type' => 'action',
                            'icon' => 'delete',
                            'action' => [
                                'type' => 'delete',
                                'api_url' => '/department/{id}',
                                'confirm_message' => 'Are you sure you want to delete this department?',
                            ],
                        ],
                    ],
                ],
            ],
            'add_url' => '/departments/add',
        ]);
    }

    /**
     * Get department edit form data
     */
    public function edit($id)
    {
        if ($err = $this->checkPermission()) {
            return $err;
        }

        $department = Department::where('is_active', true)->find($id);
        if (!$department) {
            return response()->json([
                'success' => false,
                'message' => 'Department not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'title' => 'Edit Department',
            'data' => [
                'id' => $department->id,
                'name' => $department->name,
            ],
            'fields' => [
                [
                    'name' => 'name',
                    'label' => 'Department Name',
                    'type' => 'text',
                    'required' => true,
                    'value' => $department->name,
                ],
            ],
            'submit_url' => '/department/' . $id,
            'method' => 'PUT',
        ]);
    }

    /**
     * Create a department
     */
    public function store(Request $request)
    {
        if ($err = $this->checkPermission()) {
            return $err;
        }
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments')->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
        ]);
        $department = Department::create([
            'name' => $request->name,
            'is_active' => true,
        ]);
        return response()->json([
            'success' => true,
            'message' => __('db.Department created successfully'),
            'data' => $department,
        ], 201);
    }

    /**
     * Update a department
     */
    public function update(Request $request, $id)
    {
        if ($err = $this->checkPermission()) {
            return $err;
        }
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments')->ignore($id)->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
        ]);
        $department = Department::find($id);
        if (!$department) {
            return response()->json(['success' => false, 'message' => 'Department not found'], 404);
        }
        $department->update(['name' => $request->name]);
        return response()->json([
            'success' => true,
            'message' => __('db.Department updated successfully'),
            'data' => $department->fresh(),
        ]);
    }

    /**
     * Soft delete a department
     */
    public function destroy($id)
    {
        if ($err = $this->checkPermission()) {
            return $err;
        }
        $department = Department::find($id);
        if (!$department) {
            return response()->json(['success' => false, 'message' => 'Department not found'], 404);
        }
        $department->update(['is_active' => false]);
        return response()->json([
            'success' => true,
            'message' => __('db.Department deleted successfully'),
        ]);
    }
}
