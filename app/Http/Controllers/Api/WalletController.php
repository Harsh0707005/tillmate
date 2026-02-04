<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\TillmateToPpnTransaction;
use App\Models\landlord\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class WalletController extends Controller
{
    public function walletOverview(Request $request)
    {
        try {
            $tenantId = tenant()->id;
            $wallet = Wallet::where('tenant_id', $tenantId)->first();

            if (!$wallet) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'balance' => 0,
                        'currency' => 'USD',
                        'ppn_balance' => 0,
                        'ppn_hold' => 0,
                        'clearing_amount' => 0,
                        'reserved_balance' => 0,
                        'available_balance' => 0,
                        'digital_product_spend_limit' => 20000,
                        'funding_request_total' => 0,
                        'funding_request_completed' => 0,
                        'funding_request_pending' => 0,
                        'recent_transactions' => []
                    ]
                ]);
            }

            // Calculate various balances
            $ppnPendingNonHold = (float) TillmateToPpnTransaction::where('wallet_id', $wallet->id)
                ->where('tenant_id', $tenantId)
                ->where('isHoldTransaction', false)
                ->where('status', 'pending')
                ->sum('amount');

            $ppnPendingHold = (float) TillmateToPpnTransaction::where('wallet_id', $wallet->id)
                ->where('tenant_id', $tenantId)
                ->where('isHoldTransaction', true)
                ->where('status', 'pending')
                ->sum('amount');

            $ppnProcessingNonHold = (float) TillmateToPpnTransaction::where('wallet_id', $wallet->id)
                ->where('tenant_id', $tenantId)
                ->where('isHoldTransaction', false)
                ->where('status', 'processing')
                ->sum('amount');

            $stripePending = (float) WalletTransaction::where('wallet_id', $wallet->id)
                ->where('tenant_id', $tenantId)
                ->where('status', 'pending')
                ->sum('amount');

            // Clearing amount = pending + processing transactions
            $clearingAmount = abs($stripePending) + abs($ppnPendingNonHold) + abs($ppnProcessingNonHold);

            // Reserved Balance = hold transactions
            $reservedBalance = abs($wallet->ppn_hold ?? 0) + abs($ppnPendingHold);

            // Available balance
            $availableBalance = $wallet->balance - $reservedBalance;

            // Get recent transactions
            $recentTransactions = WalletTransaction::where('tenant_id', $tenantId)
                ->where('wallet_id', $wallet->id)
                ->latest('created_at')
                ->take(5)
                ->get()
                ->map(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'reference' => $transaction->reference,
                        'description' => $transaction->description,
                        'amount' => $transaction->amount,
                        'status' => $transaction->status,
                        'currency' => $transaction->currency ?? 'USD',
                        'created_at' => $transaction->created_at ? $transaction->created_at->toISOString() : null,
                    ];
                });

            // Funding request summary (wallet transactions by status) - matches web WalletController
            $fundingRequestTotal = WalletTransaction::on('saleprosaas_landlord')
                ->where('tenant_id', $tenantId)
                ->where('wallet_id', $wallet->id)
                ->count();
            $fundingRequestCompleted = WalletTransaction::on('saleprosaas_landlord')
                ->where('tenant_id', $tenantId)
                ->where('wallet_id', $wallet->id)
                ->where('status', 'completed')
                ->count();
            $fundingRequestPending = WalletTransaction::on('saleprosaas_landlord')
                ->where('tenant_id', $tenantId)
                ->where('wallet_id', $wallet->id)
                ->where('status', 'pending')
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'balance' => $wallet->balance,
                    'currency' => $wallet->currency ?? 'USD',
                    'ppn_balance' => $wallet->ppn_balance ?? 0,
                    'ppn_hold' => $wallet->ppn_hold ?? 0,
                    'clearing_amount' => $clearingAmount,
                    'reserved_balance' => $reservedBalance,
                    'available_balance' => $availableBalance,
                    'digital_product_spend_limit' => 20000,
                    'funding_request_total' => $fundingRequestTotal,
                    'funding_request_completed' => $fundingRequestCompleted,
                    'funding_request_pending' => $fundingRequestPending,
                    'recent_transactions' => $recentTransactions
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Wallet overview fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch wallet overview'
            ], 500);
        }
    }

    public function walletTransactionData(Request $request)
    {
        try {
            $tenantId = tenant()->id;
            $wallet = Wallet::where('tenant_id', $tenantId)->first();

            if (!$wallet) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'pagination' => [
                        'current_page' => 1,
                        'per_page' => 20,
                        'total' => 0,
                        'last_page' => 1,
                        'from' => 0,
                        'to' => 0,
                    ]
                ]);
            }

            $page = (int) $request->input('page', 1);
            $perPage = (int) $request->input('per_page', 20);
            $search = $request->input('search', '');
            $sortBy = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');

            $query = WalletTransaction::where('tenant_id', $tenantId)
                ->where('wallet_id', $wallet->id);

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            $total = $query->count();

            $transactions = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $transactions->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'reference' => $transaction->reference,
                    'description' => $transaction->description,
                    'amount' => $transaction->amount,
                    'status' => $transaction->status,
                    'type' => $transaction->type ?? 'funding',
                    'created_at' => $transaction->created_at ? $transaction->created_at->toISOString() : null,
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
            Log::error('Wallet transaction data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch wallet transaction data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $tenantId = tenant()->id;
            $wallet = Wallet::where('tenant_id', $tenantId)->first();

            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Wallet not found'
                ], 404);
            }

            $transaction = WalletTransaction::where('tenant_id', $tenantId)
                ->where('wallet_id', $wallet->id)
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $transaction->id,
                    'reference' => $transaction->reference,
                    'description' => $transaction->description,
                    'amount' => $transaction->amount,
                    'status' => $transaction->status,
                    'type' => $transaction->type ?? 'funding',
                    'meta' => $transaction->meta,
                    'created_at' => $transaction->created_at ? $transaction->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Wallet transaction show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Wallet transaction not found'
            ], 404);
        }
    }
}
