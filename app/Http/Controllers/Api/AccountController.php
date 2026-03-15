<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class AccountController extends Controller
{
    public function accountData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('account-index')) {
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

            $query = Account::where('is_active', true);

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('account_no', 'like', "%{$search}%");
                });
            }

            $total = $query->count();

            $accounts = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $accounts->map(function ($account) {
                return [
                    'id' => $account->id,
                    'name' => $account->name,
                    'account_no' => $account->account_no,
                    'initial_balance' => $account->initial_balance,
                    'total_balance' => $account->total_balance,
                    'note' => $account->note,
                    'is_default' => $account->is_default,
                    'is_active' => $account->is_active,
                    'created_at' => $account->created_at ? $account->created_at->toISOString() : null,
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
            Log::error('Account data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch account data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('account-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $account = Account::where('is_active', true)->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $account->id,
                    'name' => $account->name,
                    'account_no' => $account->account_no,
                    'initial_balance' => $account->initial_balance,
                    'total_balance' => $account->total_balance,
                    'note' => $account->note,
                    'is_default' => $account->is_default,
                    'is_active' => $account->is_active,
                    'created_at' => $account->created_at ? $account->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Account show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Account not found'
            ], 404);
        }
    }
    public function getAccounts()
    {
        try {
            $accounts = Account::where('is_active', true)
                ->select('id', 'name', 'account_no')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $accounts
            ]);

        } catch (\Exception $e) {
            Log::error('Accounts fetch error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch accounts'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('account-index')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $account = Account::where('is_active', true)->findOrFail($id);

            if ($account->is_default) {
                return response()->json(['success' => false, 'message' => 'Cannot delete the default account'], 422);
            }

            $account->update(['is_active' => false]);

            return response()->json(['success' => true, 'message' => 'Account deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Account delete error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete account'], 500);
        }
    }
}
