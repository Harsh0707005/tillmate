<?php

namespace App\Http\Controllers;

use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use Illuminate\Http\Request;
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

        $stripePublicKey = 'pk_test_51S7fFPRrKFSsR8bjhYNdeqDUJccpWFwD6ip4lGc98H2cHlrTRzgj1BG4nbbWZ4MUEOAi4IzYoDtfWPnooXcQhUJt007PUDpspM';

		return view('backend.wallet.index', [
			'wallet' => $wallet,
			'transactions' => $wallet ? $wallet->transactions : collect(),
			'stripePublicKey' => $stripePublicKey,
		]);
	}

	public function createPaymentIntent(Request $request)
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
