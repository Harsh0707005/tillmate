<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\TillmateToPpnTransaction;
use App\Models\landlord\Batch;
use App\Services\WalletFundingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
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
                        'tenant_id' => (string) $tenantId,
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
                    'tenant_id' => (string) $tenantId,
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

    /**
     * Get Stripe config (publishable key) for mobile app
     */
    public function getConfig(Request $request)
    {
        $stripePublicKey = env('STRIPE_PUBLIC_KEY');
        return response()->json([
            'stripe_public_key' => $stripePublicKey,
            'stripePublicKey' => $stripePublicKey,
        ]);
    }

    /**
     * Create payment intent for Add Balance (mobile app)
     * Mirrors WalletController::createPaymentIntent
     */
    public function createPaymentIntent(Request $request, WalletFundingService $fundingService)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.5'],
        ]);

        $tenantId = tenant()->id;
        $amount = (float) $request->input('amount');
        $currency = 'usd';

        $wallet = Wallet::firstOrCreate(
            ['tenant_id' => $tenantId],
            ['balance' => 0, 'currency' => 'USD']
        );

        $reference = 'WT-' . Str::upper(Str::random(10));

        $transaction = new WalletTransaction([
            'tenant_id' => $tenantId,
            'wallet_id' => $wallet->id,
            'amount' => $amount,
            'currency' => strtoupper($currency),
            'status' => 'pending',
            'type' => 'credit',
            'reference' => $reference,
            'description' => 'Wallet top-up',
            'initiated_by' => Auth::id(),
        ]);
        $transaction->save();

        try {
            $fundingService->addFunds($tenantId, $wallet->id, $amount, strtoupper($currency));
        } catch (\Throwable $e) {
            Log::error('WalletFundingService failed', ['error' => $e->getMessage()]);
        }

        $amountInCents = (int) round($amount * 100);
        $cloudFunctionUrl = 'https://us-central1-upercart-fd922.cloudfunctions.net/createPaymentIntentTillmate';

        try {
            $client = new \GuzzleHttp\Client();
            $resp = $client->post($cloudFunctionUrl, [
                'headers' => ['Content-Type' => 'application/json'],
                'body' => json_encode([
                    'amount' => $amountInCents,
                    'currency' => $currency,
                    'metadata' => [
                        'tenant_id' => $tenantId,
                        'wallet_id' => (string) $wallet->id,
                        'wallet_transaction_id' => (string) $transaction->id,
                        'reference' => $reference,
                        'amount' => number_format($amount, 2, '.', ''),
                        'currency' => strtoupper($currency),
                    ],
                ]),
                'timeout' => 15,
            ]);
            $body = json_decode((string) $resp->getBody(), true);
            $clientSecret = $body['clientSecret'] ?? null;
            if (!$clientSecret) {
                return response()->json(['message' => 'Failed to obtain client secret'], 500);
            }
            $paymentIntentId = null;
            if (preg_match('/^(pi_[^_]+)_secret_/i', $clientSecret, $m)) {
                $paymentIntentId = $m[1];
            }
            $txMeta = (array) ($transaction->meta ?? []);
            if ($paymentIntentId) {
                $txMeta['payment_intent_id'] = $paymentIntentId;
            }
            $transaction->meta = $txMeta;
            $transaction->save();
        } catch (\Throwable $e) {
            Log::error('Wallet createPaymentIntent failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Payment initialization failed'], 500);
        }

        return response()->json([
            'clientSecret' => $clientSecret,
            'client_secret' => $clientSecret,
            'txRef' => $reference,
            'reference' => $reference,
            'transaction_id' => $transaction->id,
        ]);
    }
}
