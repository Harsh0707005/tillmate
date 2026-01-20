<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Adjustment;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class AdjustmentController extends Controller
{
    public function adjustmentData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('adjustment')) {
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

            $query = Adjustment::query();

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $adjustments = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $adjustments->map(function ($adjustment) {
                $warehouse = Warehouse::find($adjustment->warehouse_id);

                return [
                    'id' => $adjustment->id,
                    'reference_no' => $adjustment->reference_no,
                    'warehouse_id' => $adjustment->warehouse_id,
                    'warehouse_name' => $warehouse ? $warehouse->name : null,
                    'total_qty' => $adjustment->total_qty,
                    'item' => $adjustment->item,
                    'note' => $adjustment->note,
                    'created_at' => $adjustment->created_at ? $adjustment->created_at->toISOString() : null,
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
            Log::error('Adjustment data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch adjustment data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('adjustment')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $adjustment = Adjustment::findOrFail($id);
            $warehouse = Warehouse::find($adjustment->warehouse_id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $adjustment->id,
                    'reference_no' => $adjustment->reference_no,
                    'warehouse_id' => $adjustment->warehouse_id,
                    'warehouse_name' => $warehouse ? $warehouse->name : null,
                    'total_qty' => $adjustment->total_qty,
                    'item' => $adjustment->item,
                    'note' => $adjustment->note,
                    'created_at' => $adjustment->created_at ? $adjustment->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Adjustment show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Adjustment not found'
            ], 404);
        }
    }
}
