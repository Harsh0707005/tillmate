<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class CouponController extends Controller
{
    public function couponData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('coupon')) {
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

            $query = Coupon::query();

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%");
                });
            }

            $total = $query->count();

            $coupons = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $coupons->map(function ($coupon) {
                return [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'amount' => $coupon->amount,
                    'minimum_amount' => $coupon->minimum_amount,
                    'quantity' => $coupon->quantity,
                    'used' => $coupon->used,
                    'expired_date' => $coupon->expired_date,
                    'is_active' => $coupon->is_active,
                    'created_at' => $coupon->created_at ? $coupon->created_at->toISOString() : null,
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
            Log::error('Coupon data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch coupon data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('coupon')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $coupon = Coupon::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'amount' => $coupon->amount,
                    'minimum_amount' => $coupon->minimum_amount,
                    'quantity' => $coupon->quantity,
                    'used' => $coupon->used,
                    'expired_date' => $coupon->expired_date,
                    'is_active' => $coupon->is_active,
                    'created_at' => $coupon->created_at ? $coupon->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Coupon show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Coupon not found'
            ], 404);
        }
    }

    public function generateCode()
    {
        try {
            // Generate a random 10-character alphanumeric code
            $code = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 10));

            return response()->json([
                'success' => true,
                'code' => $code
            ]);
        } catch (\Exception $e) {
            Log::error('Coupon code generation error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate code'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('coupon')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'code' => 'required|unique:coupons,code',
                'type' => 'required|in:percentage,fixed',
                'amount' => 'required|numeric|min:0',
                'minimum_amount' => 'nullable|numeric|min:0',
                'quantity' => 'required|integer|min:1',
                'expired_date' => 'required|date',
            ]);

            $data = $request->only(['code', 'type', 'amount', 'minimum_amount', 'quantity', 'expired_date']);
            $data['used'] = 0;
            $data['user_id'] = $user->id;
            $data['is_active'] = true;

            if ($data['type'] == 'percentage') {
                $data['minimum_amount'] = 0;
            }

            $coupon = Coupon::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Coupon created successfully',
                'data' => $coupon
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Coupon create error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create coupon: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('coupon')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $coupon = Coupon::findOrFail($id);

            $request->validate([
                'code' => 'required|unique:coupons,code,' . $id,
                'type' => 'required|in:percentage,fixed',
                'amount' => 'required|numeric|min:0',
                'minimum_amount' => 'nullable|numeric|min:0',
                'quantity' => 'required|integer|min:1',
                'expired_date' => 'required|date',
            ]);

            $coupon->update($request->only(['code', 'type', 'amount', 'minimum_amount', 'quantity', 'expired_date']));

            return response()->json([
                'success' => true,
                'message' => 'Coupon updated successfully',
                'data' => $coupon->fresh()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Coupon update error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to update coupon'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('coupon')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $coupon = Coupon::findOrFail($id);
            $coupon->update(['is_active' => false]);

            return response()->json(['success' => true, 'message' => 'Coupon deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Coupon delete error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete coupon'], 500);
        }
    }
}
