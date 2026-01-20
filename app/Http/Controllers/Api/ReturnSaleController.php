<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Returns;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class ReturnSaleController extends Controller
{
    public function returnSaleData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('returns-index')) {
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

            $query = Returns::query();

            if ($user->role_id > 2 && config('staff_access') == 'own') {
                $query->where('user_id', $user->id);
            }

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $returns = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $returns->load(['warehouse', 'biller', 'customer']);

            $formattedData = $returns->map(function ($return) {
                return [
                    'id' => $return->id,
                    'reference_no' => $return->reference_no,
                    'warehouse' => $return->warehouse ? $return->warehouse->name : null,
                    'biller' => $return->biller ? $return->biller->name : null,
                    'customer' => $return->customer ? $return->customer->name : null,
                    'total_qty' => $return->total_qty,
                    'total_tax' => $return->total_tax,
                    'total_price' => $return->total_price,
                    'grand_total' => $return->grand_total,
                    'created_at' => $return->created_at ? $return->created_at->toISOString() : null,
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
            Log::error('Return sale data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch return sale data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('returns-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $return = Returns::with(['warehouse', 'biller', 'customer'])->findOrFail($id);

            if ($user->role_id > 2 && config('staff_access') == 'own' && $return->user_id != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this return'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $return->id,
                    'reference_no' => $return->reference_no,
                    'warehouse' => $return->warehouse ? $return->warehouse->name : null,
                    'biller' => $return->biller ? $return->biller->name : null,
                    'customer' => $return->customer ? $return->customer->name : null,
                    'total_qty' => $return->total_qty,
                    'total_tax' => $return->total_tax,
                    'total_price' => $return->total_price,
                    'grand_total' => $return->grand_total,
                    'note' => $return->note,
                    'created_at' => $return->created_at ? $return->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Return sale show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Return sale not found'
            ], 404);
        }
    }
}
