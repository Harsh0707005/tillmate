<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IncomeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class IncomeCategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('search', $request->input('q', '')));
        $categories = IncomeCategory::where('is_active', true)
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

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $role = Role::find($user->role_id);
        if (!$role || !$role->hasPermissionTo('income_category-add')) {
            return response()->json(['success' => false, 'message' => 'You are not allowed to access this module'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
        ]);

        $category = new IncomeCategory();
        $category->name = $request->input('name');
        $category->code = $request->input('code');
        $category->is_active = true;
        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Income category created successfully',
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->code,
            ],
        ], 201);
    }
}
