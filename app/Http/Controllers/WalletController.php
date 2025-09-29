<?php

namespace App\Http\Controllers;

use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\Batch;
use App\Models\landlord\TillmateToPpnTransaction;
use Illuminate\Http\Request;
use App\Services\WalletFundingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WalletController extends Controller
{
	public function index()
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

        $stripePublicKey = 'pk_test_51S7fFPRrKFSsR8bjhYNdeqDUJccpWFwD6ip4lGc98H2cHlrTRzgj1BG4nbbWZ4MUEOAi4IzYoDtfWPnooXcQhUJt007PUDpspM';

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
}
