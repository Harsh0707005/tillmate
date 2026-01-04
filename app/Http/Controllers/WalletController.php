<?php

namespace App\Http\Controllers;

use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\Batch;
use App\Models\landlord\TillmateToPpnTransaction;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use App\Services\WalletFundingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\FundingThankYou;
use App\Mail\FundingReceived;

class WalletController extends Controller
{
	public function index(Request $request)
	{
		$tenantId = tenant()->id;
		$wallet = Wallet::where('tenant_id', $tenantId)
			->with(['transactions' => function ($q) {
				$q->latest('id');
			}])
			->first();

		$ppnPendingNonHold = 0;
		$ppnPendingHold = 0;
		$ppnProcessingNonHold = 0;
		$stripePending = 0;
		$stripeCompleted = 0;
		$ppnTransactions = collect();
		$currentBatch = null;
		$clearingAmount = 0; // Hold/Pending in clearing (24-48 hours)
		$reservedBalance = 0;
		$digitalProductSpendLimit = 0;
		
		if ($wallet) {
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

			$stripeCompleted = (float) WalletTransaction::where('wallet_id', $wallet->id)
				->where('tenant_id', $tenantId)
				->where('status', 'completed')
				->sum('amount');

			// Clearing amount = pending + processing transactions (hold/pending in clearing)
			$clearingAmount = abs($stripePending) + abs($ppnPendingNonHold) + abs($ppnProcessingNonHold);
			
			// Reserved Balance = hold transactions
			$reservedBalance = abs($wallet->ppn_hold ?? 0) + abs($ppnPendingHold);
			
			// Digital Product Spend Limit (can be set as a config or calculated)
			// For now, using a placeholder - you may want to add this as a wallet field
			$digitalProductSpendLimit = 20000; // Default or from config

			$ppnTransactions = TillmateToPpnTransaction::where('tenant_id', $tenantId)
				->where('wallet_id', $wallet->id)
				->with('batch')
				->latest('id')
				->take(20)
				->get();
		}

		$currentBatch = Batch::where('status', 'pending')
			->orderBy('id', 'asc')
			->first();

		// Get funding requests (wallet transactions) for summary and table
		$search = $request->get('search', '');
		$status = $request->get('status', '');
		$perPage = $request->get('per_page', 10);
		
		$fundingQuery = WalletTransaction::where('tenant_id', $tenantId);
		if ($wallet) {
			$fundingQuery->where('wallet_id', $wallet->id);
		} else {
			// If no wallet exists, return empty results
			$fundingQuery->whereRaw('1 = 0');
		}
		
		if ($search) {
			$fundingQuery->where(function ($q) use ($search) {
				$q->where('reference', 'like', '%' . $search . '%')
					->orWhere('description', 'like', '%' . $search . '%');
			});
		}
		
		if ($status) {
			$fundingQuery->where('status', $status);
		}
		
		$fundingRequests = $fundingQuery->orderBy('created_at', 'desc')->paginate($perPage);
		
		// Funding Request Summary
		$fundingRequestQuery = WalletTransaction::where('tenant_id', $tenantId);
		if ($wallet) {
			$fundingRequestQuery->where('wallet_id', $wallet->id);
		} else {
			$fundingRequestQuery->whereRaw('1 = 0');
		}
		
		$fundingRequestTotal = (clone $fundingRequestQuery)->count();
		$fundingRequestCompleted = (clone $fundingRequestQuery)->where('status', 'completed')->count();
		$fundingRequestPending = (clone $fundingRequestQuery)->where('status', 'pending')->count();
		
		// Recent transactions (last 3)
		$recentTransactionsQuery = WalletTransaction::where('tenant_id', $tenantId);
		if ($wallet) {
			$recentTransactionsQuery->where('wallet_id', $wallet->id);
		} else {
			$recentTransactionsQuery->whereRaw('1 = 0');
		}
		$recentTransactions = $recentTransactionsQuery->latest('created_at')->take(3)->get();

        $stripePublicKey = env('STRIPE_PUBLIC_KEY');
        
        // Get business info for share functionality
        $generalSetting = GeneralSetting::first();
        $businessName = $generalSetting->company_name ?? 'Business';

		return view('backend.wallet.index', [
			'wallet' => $wallet,
			'transactions' => $wallet ? $wallet->transactions : collect(),
			'ppnPendingNonHold' => $ppnPendingNonHold,
			'ppnPendingHold' => $ppnPendingHold,
			'ppnProcessingNonHold' => $ppnProcessingNonHold,
			'stripePending' => $stripePending,
			'stripeCompleted' => $stripeCompleted,
			'ppnTransactions' => $ppnTransactions,
			'currentBatch' => $currentBatch,
			'stripePublicKey' => $stripePublicKey,
			'clearingAmount' => $clearingAmount,
			'reservedBalance' => $reservedBalance,
			'digitalProductSpendLimit' => $digitalProductSpendLimit,
			'fundingRequests' => $fundingRequests,
			'fundingRequestTotal' => $fundingRequestTotal,
			'fundingRequestCompleted' => $fundingRequestCompleted,
			'fundingRequestPending' => $fundingRequestPending,
			'recentTransactions' => $recentTransactions,
			'search' => $search,
			'status' => $status,
			'businessName' => $businessName,
		]);
	}

    public function createPaymentIntent(Request $request, WalletFundingService $fundingService)
	{
		$request->validate([
			'amount' => ['required', 'numeric', 'min:0.5'],
		]);

		$tenantId = tenant()->id;
		$amount = (float) $request->input('amount');
		$currency = 'usd';

		$wallet = Wallet::firstOrCreate([
			'tenant_id' => $tenantId,
		], [
			'balance' => 0,
			'currency' => 'USD',
		]);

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
			'initiated_by' => Auth::user()->id ?? null,
		]);
		$transaction->save();

        // Apply business logic for merchant adding funds to PPN system
        try {
            $fundingService->addFunds($tenantId, $wallet->id, $amount, strtoupper($currency));
        } catch (\Throwable $e) {
            Log::error('WalletFundingService failed', ['error' => $e->getMessage()]);
        }

        // Create PaymentIntent via Cloud Function (hardcoded URL)
        $amountInCents = (int) round($amount * 100);
        $cloudFunctionUrl = 'https://us-central1-upercart-fd922.cloudfunctions.net/createPaymentIntentTillmate';

        try {
            $client = new \GuzzleHttp\Client();
            $resp = $client->post($cloudFunctionUrl, [
                'headers' => [ 'Content-Type' => 'application/json' ],
                'body' => json_encode([
                    'amount' => $amountInCents,
                    'currency' => $currency,
                    // Pass metadata for reconciliation on webhook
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
            // Derive PaymentIntent ID from client secret (format: pi_XXX_secret_YYY)
            $paymentIntentId = null;
            if (preg_match('/^(pi_[^_]+)_secret_/i', $clientSecret, $m)) {
                $paymentIntentId = $m[1];
            }
            // Persist PI id for webhook reconciliation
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
            'client_secret' => $clientSecret,
            'transaction_id' => $transaction->id,
            'reference' => $reference,
        ]);
	}

	public function transactions(Request $request)
	{
		$tenantId = tenant()->id;
		$wallet = Wallet::where('tenant_id', $tenantId)->first();

		if (!$wallet) {
			$wallet = Wallet::create([
				'tenant_id' => $tenantId,
				'balance' => 0,
				'currency' => 'USD',
			]);
		}

		// Get search and filter parameters
		$search = $request->get('search', '');
		$status = $request->get('status', '');
		$perPage = $request->get('per_page', 10);

		// Build query for wallet transactions
		$query = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id);

		// Apply search filter
		if ($search) {
			$query->where(function ($q) use ($search) {
				$q->where('reference', 'like', '%' . $search . '%')
					->orWhere('description', 'like', '%' . $search . '%');
			});
		}

		// Apply status filter
		if ($status) {
			$query->where('status', $status);
		}

		// Get paginated transactions
		$transactions = $query->orderBy('created_at', 'desc')->paginate($perPage);

		// Load PPN transaction details for each wallet transaction
		// We'll try to match by checking if there's a sale_id in meta or by matching timestamps
		$transactions->each(function ($transaction) use ($tenantId) {
			$ppnTransaction = null;

			// Check if meta contains sale_id or reference
			if ($transaction->meta && is_array($transaction->meta)) {
				if (isset($transaction->meta['sale_id'])) {
					$ppnTransaction = \App\Models\PpnTransaction::where('sale_id', $transaction->meta['sale_id'])
						->where('merchant_id', $tenantId)
						->first();
				}
			}

			$transaction->ppn_details = $ppnTransaction;
		});

		// Calculate summary statistics
		$totalTransactions = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id)
			->count();

		$totalAmount = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id)
			->sum('amount');

		$pendingCount = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id)
			->where('status', 'pending')
			->count();

		$processingCount = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id)
			->where('status', 'processing')
			->count();

		$completedCount = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id)
			->where('status', 'completed')
			->count();

		$pendingAmount = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id)
			->where('status', 'pending')
			->sum('amount');

		$processingAmount = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id)
			->where('status', 'processing')
			->sum('amount');

		$completedAmount = WalletTransaction::where('tenant_id', $tenantId)
			->where('wallet_id', $wallet->id)
			->where('status', 'completed')
			->sum('amount');

		return view('backend.wallet.transactions', [
			'wallet' => $wallet,
			'transactions' => $transactions,
			'totalTransactions' => $totalTransactions,
			'totalAmount' => $totalAmount,
			'pendingCount' => $pendingCount,
			'processingCount' => $processingCount,
			'completedCount' => $completedCount,
			'pendingAmount' => $pendingAmount,
			'processingAmount' => $processingAmount,
			'completedAmount' => $completedAmount,
			'search' => $search,
			'status' => $status,
		]);
	}

	public function downloadReceipt($id)
	{
		$tenantId = tenant()->id;
		$transaction = WalletTransaction::where('id', $id)
			->where('tenant_id', $tenantId)
			->first();

		if (!$transaction) {
			abort(404, 'Transaction not found');
		}

		// For now, return a simple text response or redirect
		// You can implement PDF generation here using a library like dompdf or snappy
		// For now, we'll return a JSON response with transaction details
		// In production, you would generate a PDF receipt
		
		return response()->json([
			'message' => 'Receipt download is not yet implemented',
			'transaction' => [
				'reference' => $transaction->reference,
				'amount' => $transaction->amount,
				'currency' => $transaction->currency,
				'status' => $transaction->status,
				'date' => $transaction->created_at->format('Y-m-d H:i:s'),
			]
		], 200);
		
		// TODO: Implement PDF generation
		// Example:
		// $pdf = PDF::loadView('backend.wallet.receipt', ['transaction' => $transaction]);
		// return $pdf->download('receipt-' . $transaction->reference . '.pdf');
	}

	/**
	 * Show the funding link page (public, no auth required)
	 */
	public function fundLink(Request $request, $tenantId)
	{
		// Get amount from query parameter if provided (fixed amount)
		$amount = $request->get('amount');
		$isFixedAmount = !empty($amount);
		
		// Validate tenant exists
		$wallet = Wallet::where('tenant_id', $tenantId)->first();
		if (!$wallet) {
			abort(404, 'Merchant not found');
		}

		// Get business information from GeneralSetting
		$generalSetting = GeneralSetting::first();
		$businessName = $generalSetting->company_name ?? 'Business';
		$businessLogo = $generalSetting->site_logo ?? null;
		$businessEmail = $generalSetting->email ?? null;

		$stripePublicKey = env('STRIPE_PUBLIC_KEY');

		return view('backend.wallet.fund-link', [
			'tenantId' => $tenantId,
			'amount' => $amount ? (float) $amount : null,
			'isFixedAmount' => $isFixedAmount,
			'stripePublicKey' => $stripePublicKey,
			'currency' => $wallet->currency ?? 'USD',
			'businessName' => $businessName,
			'businessLogo' => $businessLogo,
			'businessEmail' => $businessEmail,
		]);
	}

	/**
	 * Create payment intent for funding link (public, no auth required)
	 */
	public function createFundLinkPaymentIntent(Request $request, WalletFundingService $fundingService, $tenantId)
	{
		$request->validate([
			'amount' => ['required', 'numeric', 'min:0.5'],
			'payer_name' => ['required', 'string', 'max:255'],
			'payer_email' => ['required', 'email', 'max:255'],
		]);

		$amount = (float) $request->input('amount');
		$payerName = $request->input('payer_name');
		$payerEmail = $request->input('payer_email');
		$currency = 'usd';

		$wallet = Wallet::firstOrCreate([
			'tenant_id' => $tenantId,
		], [
			'balance' => 0,
			'currency' => 'USD',
		]);

		$reference = 'WT-' . Str::upper(Str::random(10));

		$transaction = new WalletTransaction([
			'tenant_id' => $tenantId,
			'wallet_id' => $wallet->id,
			'amount' => $amount,
			'currency' => strtoupper($currency),
			'status' => 'pending',
			'type' => 'credit',
			'reference' => $reference,
			'description' => 'Business funding via shareable link',
			'initiated_by' => null, // Public funding, no user
			'payer_name' => $payerName,
			'payer_email' => $payerEmail,
			'meta' => [
				'funding_source' => 'shareable_link',
			],
		]);
		$transaction->save();

		// Apply business logic for merchant adding funds to PPN system
		try {
			$fundingService->addFunds($tenantId, $wallet->id, $amount, strtoupper($currency));
		} catch (\Throwable $e) {
			Log::error('WalletFundingService failed for fund link', ['error' => $e->getMessage()]);
		}

		// Create PaymentIntent via Cloud Function
		$amountInCents = (int) round($amount * 100);
		$cloudFunctionUrl = 'https://us-central1-upercart-fd922.cloudfunctions.net/createPaymentIntentTillmate';

		try {
			$client = new \GuzzleHttp\Client();
			$resp = $client->post($cloudFunctionUrl, [
				'headers' => [ 'Content-Type' => 'application/json' ],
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
						'funding_source' => 'shareable_link',
					],
				]),
				'timeout' => 15,
			]);
			$body = json_decode((string) $resp->getBody(), true);
			$clientSecret = $body['clientSecret'] ?? null;
			if (!$clientSecret) {
				return response()->json(['message' => 'Failed to obtain client secret'], 500);
			}
			// Derive PaymentIntent ID from client secret
			$paymentIntentId = null;
			if (preg_match('/^(pi_[^_]+)_secret_/i', $clientSecret, $m)) {
				$paymentIntentId = $m[1];
			}
			// Persist PI id for webhook reconciliation
			$txMeta = (array) ($transaction->meta ?? []);
			if ($paymentIntentId) {
				$txMeta['payment_intent_id'] = $paymentIntentId;
			}
			$transaction->meta = $txMeta;
			$transaction->save();
		} catch (\Throwable $e) {
			Log::error('Wallet createFundLinkPaymentIntent failed', ['error' => $e->getMessage()]);
			return response()->json(['message' => 'Payment initialization failed'], 500);
		}

		return response()->json([
			'client_secret' => $clientSecret,
			'transaction_id' => $transaction->id,
			'reference' => $reference,
		]);
	}
}
