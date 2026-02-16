<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MoneyTransfer;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class MoneyTransferController extends Controller
{
    public function moneyTransferData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('money-transfer')) {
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

            $query = MoneyTransfer::query();

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $transfers = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $transfers->map(function ($transfer) {
                $fromAccount = Account::find($transfer->from_account_id);
                $toAccount = Account::find($transfer->to_account_id);

                return [
                    'id' => $transfer->id,
                    'reference_no' => $transfer->reference_no,
                    'from_account_id' => $transfer->from_account_id,
                    'from_account_name' => $fromAccount ? $fromAccount->name : null,
                    'to_account_id' => $transfer->to_account_id,
                    'to_account_name' => $toAccount ? $toAccount->name : null,
                    'amount' => $transfer->amount,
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
            Log::error('Money transfer data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch money transfer data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('money-transfer')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $transfer = MoneyTransfer::findOrFail($id);
            $fromAccount = Account::find($transfer->from_account_id);
            $toAccount = Account::find($transfer->to_account_id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $transfer->id,
                    'reference_no' => $transfer->reference_no,
                    'from_account_id' => $transfer->from_account_id,
                    'from_account_name' => $fromAccount ? $fromAccount->name : null,
                    'to_account_id' => $transfer->to_account_id,
                    'to_account_name' => $toAccount ? $toAccount->name : null,
                    'amount' => $transfer->amount,
                    'created_at' => $transfer->created_at ? $transfer->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Money transfer show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Money transfer not found'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('money-transfer')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $transfer = MoneyTransfer::findOrFail($id);
            $transfer->delete();

            return response()->json(['success' => true, 'message' => 'Money transfer deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Money transfer delete error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete money transfer'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('money-transfer')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'from_account_id' => 'required|exists:accounts,id',
                'to_account_id' => 'required|exists:accounts,id|different:from_account_id',
                'amount' => 'required|numeric|min:0',
            ]);

            $data = $request->all();
            $data['reference_no'] = 'mtr-' . date("Ymd") . '-' . date("his");

            $transfer = MoneyTransfer::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Money transferred successfully',
                'data' => $transfer
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Money transfer create error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to transfer money: ' . $e->getMessage()
            ], 500);
        }
    }
}
