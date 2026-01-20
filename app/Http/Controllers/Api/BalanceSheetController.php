<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class BalanceSheetController extends Controller
{
    public function balanceSheet(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('account')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            // Get all active accounts
            $accounts = Account::where('is_active', true)->get();

            $assets = [];
            $liabilities = [];
            $equity = [];

            $totalAssets = 0;
            $totalLiabilities = 0;
            $totalEquity = 0;

            foreach ($accounts as $account) {
                $accountData = [
                    'id' => $account->id,
                    'name' => $account->name,
                    'account_no' => $account->account_no,
                    'initial_balance' => $account->initial_balance,
                    'total_balance' => $account->total_balance,
                    'note' => $account->note,
                ];

                // Categorize accounts (simplified categorization)
                // You may need to adjust this based on your actual account types
                if (
                    stripos($account->name, 'asset') !== false ||
                    stripos($account->name, 'cash') !== false ||
                    stripos($account->name, 'bank') !== false
                ) {
                    $assets[] = $accountData;
                    $totalAssets += $account->total_balance;
                } elseif (
                    stripos($account->name, 'liability') !== false ||
                    stripos($account->name, 'payable') !== false
                ) {
                    $liabilities[] = $accountData;
                    $totalLiabilities += $account->total_balance;
                } elseif (
                    stripos($account->name, 'equity') !== false ||
                    stripos($account->name, 'capital') !== false
                ) {
                    $equity[] = $accountData;
                    $totalEquity += $account->total_balance;
                } else {
                    // Default to assets if not categorized
                    $assets[] = $accountData;
                    $totalAssets += $account->total_balance;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'assets' => [
                        'accounts' => $assets,
                        'total' => $totalAssets
                    ],
                    'liabilities' => [
                        'accounts' => $liabilities,
                        'total' => $totalLiabilities
                    ],
                    'equity' => [
                        'accounts' => $equity,
                        'total' => $totalEquity
                    ],
                    'total_assets' => $totalAssets,
                    'total_liabilities_equity' => $totalLiabilities + $totalEquity,
                    'balanced' => abs($totalAssets - ($totalLiabilities + $totalEquity)) < 0.01
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Balance sheet fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch balance sheet data'
            ], 500);
        }
    }
}
