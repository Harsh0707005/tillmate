<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Webhook;
use App\Models\landlord\WalletTransaction;
use App\Models\landlord\Wallet;
use App\Models\landlord\Tenant as LandlordTenant;
use App\Models\GeneralSetting;
use App\Models\MailSetting;
use App\Mail\FundingThankYou;
use App\Mail\FundingReceived;
use App\Traits\MailInfo;
use Stancl\Tenancy\Facades\Tenancy;
use App\Models\TenantStripeTransaction;

class StripeWebhookController extends Controller
{
    use MailInfo;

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

        // Check if this is a subscription-related event and forward to subscription handler
        $subscriptionEventTypes = [
            'payment_intent.succeeded',
            'payment_intent.payment_failed',
            'payment_intent.requires_action',
            'customer.subscription.created',
            'customer.subscription.updated',
            'customer.subscription.deleted',
            'invoice.created',
            'invoice.payment_succeeded',
            'invoice.payment_failed',
            'setup_intent.succeeded',
        ];

        if (in_array($event->type ?? '', $subscriptionEventTypes)) {
            // Check if this is a subscription payment intent
            if ($event->type === 'payment_intent.succeeded' || 
                $event->type === 'payment_intent.payment_failed' || 
                $event->type === 'payment_intent.requires_action') {
                $object = $event->data->object ?? null;
                if (!$object) {
                    Log::warning('Payment intent object missing in webhook', ['event_type' => $event->type]);
                    return response()->json(['received' => true]);
                }
                
                // Access metadata correctly (can be object or array)
                $metadata = $object->metadata ?? (object) [];
                $purpose = is_object($metadata) ? ($metadata->purpose ?? null) : ($metadata['purpose'] ?? null);
                $tenantId = is_object($metadata) ? ($metadata->tenant_id ?? null) : ($metadata['tenant_id'] ?? null);
                
                Log::info('Checking payment intent metadata', [
                    'payment_intent_id' => $object->id ?? null,
                    'purpose' => $purpose,
                    'tenant_id' => $tenantId,
                    'metadata_type' => is_object($metadata) ? 'object' : 'array',
                ]);
                
                // If this is a subscription initial payment, forward to subscription handler
                if ($purpose === 'subscription_initial_payment') {
                    Log::info('✅ Forwarding subscription payment intent to subscription webhook handler', [
                        'event_type' => $event->type,
                        'payment_intent_id' => $object->id ?? null,
                        'tenant_id' => $tenantId,
                        'purpose' => $purpose,
                    ]);
                    
                    // Forward to subscription webhook handler (it will verify signature again)
                    try {
                        $subscriptionController = new \App\Http\Controllers\StripeSubscriptionController();
                        $result = $subscriptionController->webhookHandler($request);
                        Log::info('Subscription webhook handler processed successfully', [
                            'payment_intent_id' => $object->id ?? null,
                        ]);
                        return $result;
                    } catch (\Exception $e) {
                        Log::error('Failed to forward to subscription webhook handler', [
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString(),
                            'payment_intent_id' => $object->id ?? null,
                        ]);
                        // Don't return error - let wallet handler try to process it
                    }
                } else {
                    Log::info('Payment intent is not for subscription, continuing with wallet processing', [
                        'payment_intent_id' => $object->id ?? null,
                        'purpose' => $purpose,
                    ]);
                }
            } else {
                // All other subscription events should go to subscription handler
                Log::info('Forwarding subscription event to subscription webhook handler', [
                    'event_type' => $event->type,
                ]);
                
                try {
                    $subscriptionController = new \App\Http\Controllers\StripeSubscriptionController();
                    return $subscriptionController->webhookHandler($request);
                } catch (\Exception $e) {
                    Log::error('Failed to forward subscription event', [
                        'error' => $e->getMessage(),
                        'event_type' => $event->type,
                    ]);
                    return response()->json(['received' => true]);
                }
            }
        }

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

                // Mark transaction completed. DO NOT credit wallet here.
                $tx->status = 'completed';
                $tx->meta = array_merge((array) ($tx->meta ?? []), [
                    'stripe_payment_intent_id' => $object->id ?? null,
                    'stripe_charge_id' => ($object->latest_charge ?? null),
                ]);
                $tx->save();
                // Wallet balance will be updated only when non-hold PPN batch is completed.

                // Send emails if this is a funding link transaction
                if ($tx->payer_email && $tx->payer_name && isset($tx->meta['funding_source']) && $tx->meta['funding_source'] === 'shareable_link') {
                    try {
                        // Initialize tenant context to access tenant-specific settings
                        $tenant = LandlordTenant::on('saleprosaas_landlord')->find($tenantId);
                        if (!$tenant) {
                            Log::warning('Tenant not found for email sending', ['tenant_id' => $tenantId]);
                            // Continue webhook processing even if tenant not found
                        } else {
                            // Run code in tenant context
                            tenancy()->initialize($tenant);

                            // Get mail settings for tenant (now in tenant context)
                            $mailSetting = MailSetting::latest()->first();
                            if (!$mailSetting) {
                                Log::warning('Mail settings not configured for tenant', ['tenant_id' => $tenantId]);
                                tenancy()->end();
                                // Continue webhook processing even if mail settings not configured
                            } else {

                                // Configure mail settings
                                $this->setMailInfo($mailSetting);

                                // Get business info from tenant database
                                $generalSetting = GeneralSetting::first();
                                $businessName = $generalSetting->company_name ?? 'Business';
                                $businessEmail = $generalSetting->email ?? null;

                                // Send thank you email to payer
                                Mail::to($tx->payer_email)->send(new FundingThankYou([
                                    'payer_name' => $tx->payer_name,
                                    'payer_email' => $tx->payer_email,
                                    'amount' => number_format((float) $tx->amount, 2),
                                    'currency' => $tx->currency,
                                    'reference' => $tx->reference,
                                    'business_name' => $businessName,
                                    'date' => $tx->created_at->format('F d, Y h:i A'),
                                ]));

                                Log::info('Funding thank you email sent', [
                                    'payer_email' => $tx->payer_email,
                                    'transaction_id' => $tx->id,
                                ]);

                                // Send notification email to merchant
                                if ($businessEmail) {
                                    Mail::to($businessEmail)->send(new FundingReceived([
                                        'payer_name' => $tx->payer_name,
                                        'payer_email' => $tx->payer_email,
                                        'amount' => number_format((float) $tx->amount, 2),
                                        'currency' => $tx->currency,
                                        'reference' => $tx->reference,
                                        'business_name' => $businessName,
                                        'date' => $tx->created_at->format('F d, Y h:i A'),
                                    ]));

                                    Log::info('Funding received email sent', [
                                        'business_email' => $businessEmail,
                                        'transaction_id' => $tx->id,
                                    ]);
                                } else {
                                    Log::warning('Business email not configured', [
                                        'tenant_id' => $tenantId,
                                        'transaction_id' => $tx->id,
                                    ]);
                                }

                                // End tenant context
                                tenancy()->end();
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to send funding emails', [
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString(),
                            'transaction_id' => $tx->id,
                            'tenant_id' => $tenantId,
                        ]);
                        
                        // Make sure to end tenancy even on error
                        try {
                            tenancy()->end();
                        } catch (\Exception $endError) {
                            Log::error('Failed to end tenancy', ['error' => $endError->getMessage()]);
                        }
                    }
                }
            } else if (!$tx) {
                // Check if this is an inwallet payment for digital items
                $isInwalletDigitalItem = isset($metadata->is_inwallet_digital_item) && $metadata->is_inwallet_digital_item === 'true';
                $orderId = $metadata->order_id ?? null;
                $webhookTenantId = $metadata->tenant_id ?? null;
                
                if ($isInwalletDigitalItem && $orderId && $webhookTenantId) {
                    // Find the TenantStripeTransaction by order_id
                    $tenant = LandlordTenant::on('saleprosaas_landlord')->find($webhookTenantId);
                    if ($tenant) {
                        try {
                            tenancy()->initialize($tenant);
                            
                            $stripeTransaction = TenantStripeTransaction::where('order_id', $orderId)->first();
                            if ($stripeTransaction && !$stripeTransaction->payment_intent_id) {
                                // Update the transaction with payment intent ID
                                $stripeTransaction->payment_intent_id = $piId;
                                $stripeTransaction->status = 'completed';
                                
                                // Update metadata to include payment intent info
                                $txMetadata = is_array($stripeTransaction->metadata) ? $stripeTransaction->metadata : [];
                                $txMetadata['payment_intent_id'] = $piId;
                                $txMetadata['webhook_received_at'] = now()->toDateTimeString();
                                $stripeTransaction->metadata = $txMetadata;
                                $stripeTransaction->save();
                                
                                Log::info('Inwallet digital item payment marked as completed', [
                                    'order_id' => $orderId,
                                    'payment_intent_id' => $piId,
                                    'tenant_id' => $webhookTenantId,
                                    'transaction_type' => $txMetadata['transaction_type'] ?? null,
                                ]);
                            }
                            
                            tenancy()->end();
                        } catch (\Exception $e) {
                            Log::error('Failed to process inwallet digital item webhook', [
                                'error' => $e->getMessage(),
                                'trace' => $e->getTraceAsString(),
                                'order_id' => $orderId,
                                'tenant_id' => $webhookTenantId,
                            ]);
                            
                            try {
                                tenancy()->end();
                            } catch (\Exception $endError) {
                                Log::error('Failed to end tenancy', ['error' => $endError->getMessage()]);
                            }
                        }
                    }
                } else {
                    Log::warning('Stripe webhook could not match transaction', [
                        'pi' => $piId,
                        'wallet_transaction_id' => $walletTransactionId,
                        'wallet_id' => $walletId,
                        'tenant_id' => $tenantId,
                    ]);
                }
            }
        }

        return response()->json(['received' => true]);
    }
}


