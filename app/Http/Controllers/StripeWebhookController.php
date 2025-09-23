<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\Wallet;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_TEST_WEBHOOK_SECRET', env('STRIPE_WEBHOOK_SECRET'));

        // If signing secret is configured, verify signature
        if (!empty($endpointSecret)) {
            try {
                $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
            } catch (\UnexpectedValueException $e) {
                // Invalid payload
                Log::warning('Stripe webhook invalid payload', ['error' => $e->getMessage()]);
                return response()->json(['message' => 'Invalid payload'], 400);
            } catch (\Stripe\Exception\SignatureVerificationException $e) {
                // Invalid signature
                Log::warning('Stripe webhook signature verification failed', ['error' => $e->getMessage()]);
                return response()->json(['message' => 'Invalid signature'], 400);
            }
        } else {
            // No signing secret configured; parse JSON without verification
            $event = json_decode($payload);
        }

        // Log event summary
        Log::info('Stripe webhook received', [ 'type' => $event->type ?? null, 'id' => $event->id ?? null ]);

        // Only handle payment_intent.succeeded to finalize wallet top-ups
        if (($event->type ?? '') === 'payment_intent.succeeded') {
            $object = $event->data->object ?? null; // PaymentIntent
            $metadata = $object->metadata ?? (object) [];
            $walletTransactionId = $metadata->wallet_transaction_id ?? null;
            $walletId = $metadata->wallet_id ?? null;
            $tenantId = $metadata->tenant_id ?? null;
            $amount = isset($object->amount) ? ((int) $object->amount) / 100 : null;
            $currency = $object->currency ?? null;
            $piId = $object->id ?? null;

            // Try locate transaction by explicit metadata first
            $tx = null;
            if ($walletTransactionId && $walletId && $tenantId) {
                $tx = WalletTransaction::where('id', (int) $walletTransactionId)
                    ->where('wallet_id', (int) $walletId)
                    ->where('tenant_id', (string) $tenantId)
                    ->first();
            }
            // Fallback: find by saved payment_intent_id if metadata wasn't set by CF
            if (!$tx && $piId) {
                $tx = WalletTransaction::where('status', 'pending')
                    ->where('meta->payment_intent_id', $piId)
                    ->first();
                if ($tx) {
                    $walletId = $tx->wallet_id;
                    $tenantId = $tx->tenant_id;
                }
            }

            if ($tx && $tx->status !== 'completed') {
                // Double check PI id matches if present on tx
                $existingPiId = is_array($tx->meta) ? ($tx->meta['payment_intent_id'] ?? null) : (is_object($tx->meta) ? ($tx->meta->payment_intent_id ?? null) : null);
                if ($existingPiId && $piId && $existingPiId !== $piId) {
                    Log::warning('Stripe webhook PI mismatch', ['tx_id' => $tx->id, 'saved' => $existingPiId, 'incoming' => $piId]);
                    return response()->json(['received' => true]);
                }

                // Mark transaction completed and credit wallet
                $tx->status = 'completed';
                $tx->meta = array_merge((array) ($tx->meta ?? []), [
                    'stripe_payment_intent_id' => $object->id ?? null,
                    'stripe_charge_id' => ($object->latest_charge ?? null),
                ]);
                $tx->save();

                $wallet = Wallet::where('id', (int) $walletId)
                    ->where('tenant_id', (string) $tenantId)
                    ->first();
                if ($wallet) {
                    $wallet->balance = ($wallet->balance ?? 0) + (float) $tx->amount;
                    $wallet->save();
                }
            } else if (!$tx) {
                Log::warning('Stripe webhook could not match transaction', [
                    'pi' => $piId,
                    'wallet_transaction_id' => $walletTransactionId,
                    'wallet_id' => $walletId,
                    'tenant_id' => $tenantId,
                ]);
            }
        }

        return response()->json(['received' => true]);
    }
}


