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
     * List all active departments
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
