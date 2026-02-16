<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class TaxController extends Controller
{
    public function taxData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('tax')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $page = (int) $request->input('page', 1);
            $perPage = (int) $request->input('per_page', 20);
            $search = $request->input('search', '');
            $sortBy = $request->input('sort_by', 'id');
            $sortOrder = $request->input('sort_order', 'desc');

            $query = Tax::where('is_active', true);

            if (!empty($search)) {
                $query->where('name', 'like', "%{$search}%");
            }

            $total = $query->count();

            $taxes = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $taxes->map(function ($tax) {
                return [
                    'id' => $tax->id,
                    'name' => $tax->name,
                    'rate' => $tax->rate,
                    'is_active' => $tax->is_active,
                    'created_at' => $tax->created_at ? $tax->created_at->toISOString() : null,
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
            Log::error('Tax data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tax data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('tax')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $tax = Tax::where('is_active', true)->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $tax->id,
                    'name' => $tax->name,
                    'rate' => $tax->rate,
                    'is_active' => $tax->is_active,
                    'created_at' => $tax->created_at ? $tax->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Tax show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Tax not found'
            ], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('tax')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'name' => 'required|max:255|unique:taxes,name,NULL,id,is_active,1',
                'rate' => 'required|numeric|min:0|max:100',
            ]);

            $data = $request->all();
            $data['is_active'] = true;

            $tax = Tax::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Tax created successfully',
                'data' => $tax
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Tax create error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create tax: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('tax')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $tax = Tax::where('is_active', true)->findOrFail($id);

            $request->validate([
                'name' => 'required|max:255|unique:taxes,name,' . $id . ',id,is_active,1',
                'rate' => 'required|numeric|min:0|max:100',
            ]);

            $tax->update($request->only(['name', 'rate']));

            return response()->json([
                'success' => true,
                'message' => 'Tax updated successfully',
                'data' => $tax->fresh()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Tax update error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to update tax'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('tax')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $tax = Tax::where('is_active', true)->findOrFail($id);
            $tax->update(['is_active' => false]);

            return response()->json(['success' => true, 'message' => 'Tax deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Tax delete error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete tax'], 500);
        }
    }
}
