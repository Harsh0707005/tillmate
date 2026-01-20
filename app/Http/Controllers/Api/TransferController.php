<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class TransferController extends Controller
{
    public function transferData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('transfers-index')) {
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

            $query = Transfer::query();

            if ($user->role_id > 2 && config('staff_access') == 'own') {
                $query->where('user_id', $user->id);
            } elseif ($user->role_id > 2 && config('staff_access') == 'warehouse') {
                $query->where(function ($q) use ($user) {
                    $q->where('from_warehouse_id', $user->warehouse_id)
                        ->orWhere('to_warehouse_id', $user->warehouse_id);
                });
            }

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $transfers = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $transfers->load(['fromWarehouse', 'toWarehouse', 'user']);

            $formattedData = $transfers->map(function ($transfer) {
                $status = 'Pending';
                if ($transfer->status == 1)
                    $status = 'Completed';
                elseif ($transfer->status == 3)
                    $status = 'Sent';

                return [
                    'id' => $transfer->id,
                    'reference_no' => $transfer->reference_no,
                    'from_warehouse' => $transfer->fromWarehouse ? $transfer->fromWarehouse->name : null,
                    'to_warehouse' => $transfer->toWarehouse ? $transfer->toWarehouse->name : null,
                    'status' => $status,
                    'status_code' => $transfer->status,
                    'total_qty' => $transfer->total_qty,
                    'total_cost' => $transfer->total_cost,
                    'total_tax' => $transfer->total_tax,
                    'grand_total' => $transfer->grand_total,
                    'is_sent' => $transfer->is_sent,
                    'created_at' => $transfer->created_at ? $transfer->created_at->toISOString() : null,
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
            Log::error('Transfer data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch transfer data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('transfers-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $transfer = Transfer::with(['fromWarehouse', 'toWarehouse', 'user'])->findOrFail($id);

            if ($user->role_id > 2 && config('staff_access') == 'own' && $transfer->user_id != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this transfer'
                ], 403);
            }

            $status = 'Pending';
            if ($transfer->status == 1)
                $status = 'Completed';
            elseif ($transfer->status == 3)
                $status = 'Sent';

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $transfer->id,
                    'reference_no' => $transfer->reference_no,
                    'from_warehouse' => $transfer->fromWarehouse ? $transfer->fromWarehouse->name : null,
                    'to_warehouse' => $transfer->toWarehouse ? $transfer->toWarehouse->name : null,
                    'status' => $status,
                    'status_code' => $transfer->status,
                    'total_qty' => $transfer->total_qty,
                    'total_cost' => $transfer->total_cost,
                    'total_tax' => $transfer->total_tax,
                    'grand_total' => $transfer->grand_total,
                    'is_sent' => $transfer->is_sent,
                    'note' => $transfer->note,
                    'created_at' => $transfer->created_at ? $transfer->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Transfer show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Transfer not found'
            ], 404);
        }
    }
}
