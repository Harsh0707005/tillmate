<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('search', $request->input('q', '')));
        $categories = ExpenseCategory::where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('name', 'LIKE', "%{$q}%")
                       ->orWhere('code', 'LIKE', "%{$q}%");
                });
            })
            ->orderBy('name', 'asc')
            ->get();

        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->code,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function show($id)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        $role = Role::find($user->role_id);
        if ($role && !$role->hasPermissionTo('expenses-index')) {
            return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
        }

        $category = ExpenseCategory::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->code,
                'is_active' => (bool) $category->is_active,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        $role = Role::find($user->role_id);

        // Keep consistent with mobile expense permission gate.
        if ($role && !$role->hasPermissionTo('expenses-add')) {
            return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:191',
            'code' => 'nullable|string|max:191',
        ]);

        $code = trim((string) $request->input('code', ''));
        if ($code === '') {
            // Simple code generator, similar spirit to web gencode.
            $code = 'ec-' . date('Ymd') . '-' . substr((string) microtime(true), -6);
        }

        $category = new ExpenseCategory();
        $category->name = $request->input('name');
        $category->code = $code;
        $category->is_active = true;
        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Expense category created successfully',
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->code,
            ],
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        $role = Role::find($user->role_id);
        if ($role && !$role->hasPermissionTo('expenses-edit')) {
            return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:191',
            'code' => 'nullable|string|max:191',
        ]);

        $category = ExpenseCategory::findOrFail($id);
        $category->name = $request->input('name');
        $code = trim((string) $request->input('code', ''));
        if ($code !== '') {
            $category->code = $code;
        }
        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Expense category updated successfully',
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->code,
            ],
        ]);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        $role = Role::find($user->role_id);
        if ($role && !$role->hasPermissionTo('expenses-delete')) {
            return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
        }

        $category = ExpenseCategory::findOrFail($id);
        $category->delete();

        return response()->json(['success' => true, 'message' => 'Expense category deleted successfully']);
    }
}
