<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\landlord\Package;
use App\Models\landlord\Tenant;
use App\Traits\TenantInfo;

class StripeSubscriptionController extends Controller
{
    use TenantInfo;
    public function createSubscription(Request $request)
    {
        try {
            $validated = $request->validate([
                'package_id' => 'required',
                'subscription_type' => 'required|in:weekly,monthly,yearly',
                'email' => 'required|email',
                'tenant_id' => 'nullable|string', // For existing tenants
            ]);

            $package = Package::on('saleprosaas_landlord')->findOrFail($request->package_id);
            
            // Determine which price ID to use based on subscription type
            $priceId = null;
            switch ($request->subscription_type) {
                case 'weekly':
                    $priceId = $package->stripe_weekly_price_id;
                    break;
                case 'monthly':
                    $priceId = $package->stripe_monthly_price_id;
                    break;
                case 'yearly':
                    $priceId = $package->stripe_yearly_price_id;
                    break;
            }

            if (empty($priceId)) {
                return response()->json([
                    'error' => 'Stripe price ID not configured for this package'
                ], 400);
            }

            // Initialize Stripe
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // Check if tenant already exists (for trial users upgrading)
            $tenant = null;
            $customer = null;
            
            if (!empty($request->tenant_id)) {
                $tenant = Tenant::find($request->tenant_id);
                if ($tenant && !empty($tenant->stripe_customer_id)) {
                    // Use existing customer
                    $customer = \Stripe\Customer::retrieve($tenant->stripe_customer_id);
                } elseif ($tenant && !empty($tenant->email)) {
                    // Create customer with tenant email
                    $customer = \Stripe\Customer::create([
                        'email' => $tenant->email ?? $request->email,
                        'metadata' => [
                            'tenant_id' => $tenant->id,
                            'package_id' => $package->id,
                            'subscription_type' => $request->subscription_type,
                        ]
                    ]);
                }
            }
            
            // Create new customer if not found
            if (!$customer) {
                $customer = \Stripe\Customer::create([
                    'email' => $request->email,
                    'metadata' => [
                        'package_id' => $package->id,
                        'subscription_type' => $request->subscription_type,
                    ]
                ]);
            }

            // Create subscription - NO TRIAL for existing trial users upgrading
            $subscriptionData = [
                'customer' => $customer->id,
                'items' => [[
                    'price' => $priceId,
                ]],
                'payment_behavior' => 'default_incomplete',
                'payment_settings' => [
                    'save_default_payment_method' => 'on_subscription'
                ],
                'expand' => ['latest_invoice.payment_intent', 'pending_setup_intent'],
                'metadata' => [
                    'package_id' => $package->id,
                    'package_name' => $package->name,
                    'subscription_type' => $request->subscription_type,
                    'tenant_id' => $request->tenant_id ?? null,
                ]
            ];

            // Only add trial if it's a NEW subscription (not upgrading from trial)
            if (empty($request->tenant_id) && $package->is_free_trial && $package->trial_days > 0) {
                $subscriptionData['trial_period_days'] = $package->trial_days;
            }

            $subscription = \Stripe\Subscription::create($subscriptionData);

            // Update tenant with Stripe customer and subscription info
            if ($tenant) {
                $tenant->update([
                    'stripe_customer_id' => $customer->id,
                    'stripe_subscription_id' => $subscription->id,
                    'stripe_status' => $subscription->status,
                    'package_id' => $package->id,
                    'subscription_type' => $request->subscription_type,
                ]);
            }

            // Return client secret for payment/setup confirmation
            $clientSecret = null;
            $intentType = null;
            
            if (isset($subscription->latest_invoice->payment_intent->client_secret)) {
                // No trial - payment required immediately
                $clientSecret = $subscription->latest_invoice->payment_intent->client_secret;
                $intentType = 'payment';
            } elseif (isset($subscription->pending_setup_intent->client_secret)) {
                // Has trial - just saving card for future use
                $clientSecret = $subscription->pending_setup_intent->client_secret;
                $intentType = 'setup';
            }

            return response()->json([
                'subscription_id' => $subscription->id,
                'client_secret' => $clientSecret,
                'intent_type' => $intentType,
                'customer_id' => $customer->id,
                'status' => $subscription->status,
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function setDefaultPaymentMethod(Request $request)
    {
        try {
            $validated = $request->validate([
                'subscription_id' => 'required',
                'payment_method_id' => 'required',
            ]);

            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // Update subscription with default payment method
            $subscription = \Stripe\Subscription::update(
                $request->subscription_id,
                [
                    'default_payment_method' => $request->payment_method_id,
                ]
            );

            // Also update customer's default payment method for invoices
            \Stripe\Customer::update(
                $subscription->customer,
                [
                    'invoice_settings' => [
                        'default_payment_method' => $request->payment_method_id,
                    ],
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Default payment method set successfully',
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function webhookHandler(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        // Use same webhook secret logic as main webhook handler
        $webhookSecret = env('STRIPE_TEST_WEBHOOK_SECRET', env('STRIPE_WEBHOOK_SECRET'));

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $sigHeader, $webhookSecret
            );
            
            \Log::info('Subscription webhook event constructed', [
                'event_type' => $event->type ?? null,
                'event_id' => $event->id ?? null,
            ]);
        } catch (\Exception $e) {
            \Log::error('Subscription webhook signature verification failed', [
                'error' => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Handle different event types
        \Log::info('Processing subscription webhook event', [
            'event_type' => $event->type ?? null,
        ]);
        
        switch ($event->type) {
            case 'customer.subscription.created':
            case 'customer.subscription.updated':
                $subscription = $event->data->object;
                $this->handleSubscriptionUpdate($subscription);
                break;

            case 'customer.subscription.deleted':
                $subscription = $event->data->object;
                $this->handleSubscriptionCancellation($subscription);
                break;

            case 'setup_intent.succeeded':
                $setupIntent = $event->data->object;
                $this->handleSetupIntentSucceeded($setupIntent);
                break;

            case 'invoice.created':
                $invoice = $event->data->object;
                $this->handleInvoiceCreated($invoice);
                break;

            case 'invoice.payment_succeeded':
                $invoice = $event->data->object;
                $this->handlePaymentSucceeded($invoice);
                break;

            case 'invoice.payment_failed':
                $invoice = $event->data->object;
                $this->handlePaymentFailed($invoice);
                break;

            case 'payment_intent.succeeded':
                $paymentIntent = $event->data->object;
                \Log::info('Calling handlePaymentIntentSucceeded', [
                    'payment_intent_id' => $paymentIntent->id ?? null,
                ]);
                $this->handlePaymentIntentSucceeded($paymentIntent);
                break;

            case 'payment_intent.requires_action':
                $paymentIntent = $event->data->object;
                $this->handlePaymentIntentRequiresAction($paymentIntent);
                break;

            case 'payment_intent.payment_failed':
                $paymentIntent = $event->data->object;
                $this->handlePaymentIntentFailed($paymentIntent);
                break;

            default:
                \Log::info('Unhandled Stripe webhook event in subscription handler', [
                    'event_type' => $event->type ?? 'unknown',
                ]);
        }

        \Log::info('Subscription webhook handler completed', [
            'event_type' => $event->type ?? null,
        ]);
        
        return response()->json(['status' => 'success']);
    }

    private function handleSubscriptionUpdate($subscription)
    {
        // Ensure default payment method is set on subscription and customer
        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // Retrieve a fresh, fully expanded subscription to inspect intents
            $fullSub = \Stripe\Subscription::retrieve([
                'id' => $subscription->id,
                'expand' => [
                    'latest_invoice.payment_intent',
                    'pending_setup_intent',
                ],
            ]);

            $defaultPaymentMethodId = null;

            // If already has default PM on subscription, keep it
            if (!empty($fullSub->default_payment_method)) {
                $defaultPaymentMethodId = $fullSub->default_payment_method;
                \Log::info('Subscription already has default payment method', [
                    'subscription_id' => $fullSub->id,
                    'payment_method_id' => $defaultPaymentMethodId,
                ]);
            }

            // Try to infer from latest invoice's payment intent (no-trial flows)
            if (!$defaultPaymentMethodId && isset($fullSub->latest_invoice) && isset($fullSub->latest_invoice->payment_intent)) {
                $pi = $fullSub->latest_invoice->payment_intent;
                if (!empty($pi->payment_method)) {
                    $defaultPaymentMethodId = $pi->payment_method;
                    \Log::info('Found payment method from payment intent', [
                        'subscription_id' => $fullSub->id,
                        'payment_method_id' => $defaultPaymentMethodId,
                    ]);
                }
            }

            // Try to infer from pending setup intent (trial flows)
            if (!$defaultPaymentMethodId && isset($fullSub->pending_setup_intent)) {
                $setupIntentId = is_string($fullSub->pending_setup_intent) 
                    ? $fullSub->pending_setup_intent 
                    : $fullSub->pending_setup_intent->id;
                
                // Retrieve the full setup intent to get payment method
                try {
                    $setupIntent = \Stripe\SetupIntent::retrieve($setupIntentId);
                    if (!empty($setupIntent->payment_method)) {
                        $defaultPaymentMethodId = $setupIntent->payment_method;
                        \Log::info('Found payment method from setup intent', [
                            'subscription_id' => $fullSub->id,
                            'setup_intent_id' => $setupIntentId,
                            'payment_method_id' => $defaultPaymentMethodId,
                        ]);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to retrieve setup intent', [
                        'setup_intent_id' => $setupIntentId,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            // If we found a PM, set it as default on both subscription and customer
            if (!empty($defaultPaymentMethodId)) {
                if (empty($fullSub->default_payment_method) || $fullSub->default_payment_method !== $defaultPaymentMethodId) {
                    \Stripe\Subscription::update($fullSub->id, [
                        'default_payment_method' => $defaultPaymentMethodId,
                    ]);

                    \Log::info('Set default payment method on subscription', [
                        'subscription_id' => $fullSub->id,
                        'payment_method_id' => $defaultPaymentMethodId,
                    ]);
                }

                // Also set on customer invoice settings to be safe for future invoices
                \Stripe\Customer::update($fullSub->customer, [
                    'invoice_settings' => [
                        'default_payment_method' => $defaultPaymentMethodId,
                    ],
                ]);

                \Log::info('Set default payment method on customer invoice settings', [
                    'customer_id' => $fullSub->customer,
                    'payment_method_id' => $defaultPaymentMethodId,
                ]);
            } else {
                \Log::warning('No payment method found to set as default', [
                    'subscription_id' => $fullSub->id,
                    'status' => $fullSub->status,
                    'has_pending_setup_intent' => !empty($fullSub->pending_setup_intent),
                    'has_latest_invoice' => !empty($fullSub->latest_invoice),
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Failed ensuring default payment method', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        // Find tenant by customer ID or subscription ID
        $tenant = Tenant::where('stripe_customer_id', $subscription->customer)
            ->orWhere('stripe_subscription_id', $subscription->id)
            ->first();

        \Log::info('Looking for tenant in handleSubscriptionUpdate', [
            'subscription_id' => $subscription->id,
            'customer_id' => $subscription->customer,
            'tenant_found' => $tenant ? $tenant->id : null,
        ]);

        if ($tenant) {
            // Get package info from subscription metadata
            $subscriptionMetadata = $subscription->metadata ?? (object) [];
            $packageId = is_object($subscriptionMetadata) ? ($subscriptionMetadata->package_id ?? null) : ($subscriptionMetadata['package_id'] ?? null);
            $subscriptionType = is_object($subscriptionMetadata) ? ($subscriptionMetadata->subscription_type ?? null) : ($subscriptionMetadata['subscription_type'] ?? null);
            
            \Log::info('Extracted package info from subscription metadata', [
                'subscription_id' => $subscription->id,
                'package_id' => $packageId,
                'subscription_type' => $subscriptionType,
            ]);
            
            $updateData = [
                'stripe_subscription_id' => $subscription->id,
                'stripe_status' => $subscription->status,
                'expiry_date' => date('Y-m-d', $subscription->current_period_end),
            ];
            
            // Update package if provided in metadata
            if ($packageId) {
                $updateData['package_id'] = $packageId;
            }
            if ($subscriptionType) {
                $updateData['subscription_type'] = $subscriptionType;
            }
            
            $tenant->update($updateData);
            
            \Log::info('Tenant updated with subscription info', [
                'tenant_id' => $tenant->id,
                'subscription_id' => $subscription->id,
                'package_id' => $packageId,
                'subscription_type' => $subscriptionType,
                'expiry_date' => $updateData['expiry_date'],
            ]);
            
            // Update tenant permissions and modules if package changed
            if ($packageId && $subscriptionType && ($tenant->package_id != $packageId || $tenant->subscription_type != $subscriptionType)) {
                $this->updateTenantPackage($tenant, $packageId, $subscriptionType);
                
                \Log::info('Tenant package permissions updated', [
                    'tenant_id' => $tenant->id,
                    'package_id' => $packageId,
                    'subscription_type' => $subscriptionType,
                ]);
            }
            
            // Also update general_settings expiry_date in tenant database
            try {
                tenancy()->initialize($tenant);
                $generalSetting = \App\Models\GeneralSetting::latest()->first();
                if ($generalSetting) {
                    $generalSetting->update(['expiry_date' => $updateData['expiry_date']]);
                    \Log::info('Updated tenant general settings expiry date', [
                        'tenant_id' => $tenant->id,
                        'expiry_date' => $updateData['expiry_date'],
                    ]);
                }
                tenancy()->end();
            } catch (\Exception $e) {
                \Log::error('Failed to update tenant general settings in handleSubscriptionUpdate', [
                    'tenant_id' => $tenant->id,
                    'error' => $e->getMessage(),
                ]);
            }
        } else {
            \Log::warning('Tenant not found for subscription', [
                'subscription_id' => $subscription->id,
                'customer_id' => $subscription->customer,
            ]);
        }

        \Log::info('Subscription updated', ['subscription_id' => $subscription->id]);
    }

    private function handleSubscriptionCancellation($subscription)
    {
        $tenant = Tenant::where('stripe_subscription_id', $subscription->id)->first();

        if ($tenant) {
            $tenant->update([
                'stripe_status' => 'canceled',
                'expiry_date' => date('Y-m-d', $subscription->ended_at),
            ]);
        }

        \Log::info('Subscription canceled', ['subscription_id' => $subscription->id]);
    }

    private function handleInvoiceCreated($invoice)
    {
        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            
            // When an invoice is created (before payment), ensure default payment method is set
            if (!empty($invoice->subscription)) {
                $subscription = \Stripe\Subscription::retrieve($invoice->subscription);
                
                // CRITICAL: Always ensure subscription has a default payment method before payment attempt
                // This is the most important safeguard for auto-renewal
                $needsDefaultPaymentMethod = empty($subscription->default_payment_method);
                
                if ($needsDefaultPaymentMethod) {
                    \Log::warning('Subscription missing default payment method before invoice payment', [
                        'subscription_id' => $subscription->id,
                        'invoice_id' => $invoice->id,
                        'customer_id' => $subscription->customer,
                    ]);
                    
                    // Priority 1: Get customer's default payment method
                    $customer = \Stripe\Customer::retrieve($subscription->customer);
                    $defaultPaymentMethodId = $customer->invoice_settings->default_payment_method ?? null;
                    
                    // Priority 2: If customer doesn't have default, get first available payment method
                    if (!$defaultPaymentMethodId) {
                        $paymentMethods = \Stripe\PaymentMethod::all([
                            'customer' => $subscription->customer,
                            'type' => 'card',
                        ]);
                        
                        if (!empty($paymentMethods->data)) {
                            // Find the first valid (non-expired) payment method
                            foreach ($paymentMethods->data as $pm) {
                                if (isset($pm->card)) {
                                    $expYear = $pm->card->exp_year ?? 0;
                                    $expMonth = $pm->card->exp_month ?? 0;
                                    $currentYear = (int)date('Y');
                                    $currentMonth = (int)date('n');
                                    
                                    // Check if card is not expired
                                    if ($expYear > $currentYear || ($expYear == $currentYear && $expMonth >= $currentMonth)) {
                                        $defaultPaymentMethodId = $pm->id;
                                        break;
                                    }
                                }
                            }
                            
                            // If no valid card found, use first one anyway (Stripe will handle expiry)
                            if (!$defaultPaymentMethodId && !empty($paymentMethods->data)) {
                                $defaultPaymentMethodId = $paymentMethods->data[0]->id;
                            }
                        }
                    }
                    
                    // Set default payment method if we found one
                    if ($defaultPaymentMethodId) {
                        // Update subscription FIRST (most critical)
                        \Stripe\Subscription::update($subscription->id, [
                            'default_payment_method' => $defaultPaymentMethodId,
                        ]);
                        
                        // Also update customer (for consistency)
                        if (!$customer->invoice_settings->default_payment_method) {
                            \Stripe\Customer::update($subscription->customer, [
                                'invoice_settings' => [
                                    'default_payment_method' => $defaultPaymentMethodId,
                                ],
                            ]);
                        }
                        
                        \Log::info('Set default payment method on subscription before invoice payment', [
                            'subscription_id' => $subscription->id,
                            'payment_method_id' => $defaultPaymentMethodId,
                            'invoice_id' => $invoice->id,
                            'source' => $customer->invoice_settings->default_payment_method ? 'customer_default' : 'first_available',
                        ]);
                    } else {
                        // CRITICAL: No payment methods available - this will cause payment failure
                        \Log::error('CRITICAL: No payment methods available for subscription invoice - payment will fail', [
                            'subscription_id' => $subscription->id,
                            'invoice_id' => $invoice->id,
                            'customer_id' => $subscription->customer,
                            'amount_due' => $invoice->amount_due ?? 0,
                        ]);
                        
                        // Find tenant and log for admin notification
                        $tenant = Tenant::where('stripe_subscription_id', $subscription->id)
                            ->orWhere('stripe_customer_id', $subscription->customer)
                            ->first();
                        
                        if ($tenant) {
                            \Log::error('Tenant will experience payment failure - no payment methods', [
                                'tenant_id' => $tenant->id,
                                'subscription_id' => $subscription->id,
                            ]);
                        }
                    }
                } else {
                    // Verify the default payment method is still valid
                    try {
                        $pm = \Stripe\PaymentMethod::retrieve($subscription->default_payment_method);
                        if (empty($pm->customer) || $pm->customer !== $subscription->customer) {
                            // Payment method not attached to customer - this is a problem
                            \Log::warning('Subscription default payment method not attached to customer', [
                                'subscription_id' => $subscription->id,
                                'payment_method_id' => $subscription->default_payment_method,
                                'invoice_id' => $invoice->id,
                            ]);
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Could not verify subscription default payment method', [
                            'subscription_id' => $subscription->id,
                            'payment_method_id' => $subscription->default_payment_method,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to handle invoice created', [
                'invoice_id' => $invoice->id ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    private function handlePaymentSucceeded($invoice)
    {
        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            
            \Log::info('Payment succeeded', [
                'invoice_id' => $invoice->id,
                'customer' => $invoice->customer,
                'subscription' => $invoice->subscription ?? 'none',
                'amount_paid' => $invoice->amount_paid,
            ]);

            // If this invoice is for a subscription, update tenant expiry date
            if (!empty($invoice->subscription)) {
                $subscription = \Stripe\Subscription::retrieve($invoice->subscription);
                
                // Find tenant by customer ID or subscription ID
                $tenant = Tenant::where('stripe_customer_id', $invoice->customer)
                    ->orWhere('stripe_subscription_id', $invoice->subscription)
                    ->first();

                if ($tenant) {
                    // Update tenant expiry date based on subscription period end
                    $expiryDate = date('Y-m-d', $subscription->current_period_end);
                    
                    $updateData = [
                        'expiry_date' => $expiryDate,
                        'stripe_status' => $subscription->status,
                    ];
                    
                    // Update package info from subscription metadata if available
                    $packageId = null;
                    $subscriptionType = null;
                    
                    if (!empty($subscription->metadata->package_id)) {
                        $packageId = $subscription->metadata->package_id;
                        $updateData['package_id'] = $packageId;
                    }
                    if (!empty($subscription->metadata->subscription_type)) {
                        $subscriptionType = $subscription->metadata->subscription_type;
                        $updateData['subscription_type'] = $subscriptionType;
                    }
                    
                    $tenant->update($updateData);
                
                // Also update general_settings expiry_date in tenant database
                try {
                    tenancy()->initialize($tenant);
                    $generalSetting = \App\Models\GeneralSetting::latest()->first();
                    if ($generalSetting) {
                        $generalSetting->update(['expiry_date' => $expiryDate]);
                    }
                    tenancy()->end();
                } catch (\Exception $e) {
                    \Log::error('Failed to update tenant general settings in handlePaymentSucceeded', [
                        'tenant_id' => $tenant->id,
                        'error' => $e->getMessage(),
                    ]);
                }
                
                // Update tenant package permissions and modules after successful payment
                    if ($packageId && $subscriptionType) {
                        $this->updateTenantPackage($tenant, $packageId, $subscriptionType);
                        
                        \Log::info('Tenant subscription activated with permissions', [
                            'tenant_id' => $tenant->id,
                            'package_id' => $packageId,
                            'subscription_type' => $subscriptionType,
                            'expiry_date' => $expiryDate,
                        ]);
                    }
                    
                    \Log::info('Tenant subscription renewed via auto-payment', [
                        'tenant_id' => $tenant->id,
                        'expiry_date' => $expiryDate,
                        'subscription_id' => $subscription->id,
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to handle payment succeeded', [
                'invoice_id' => $invoice->id ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    private function handlePaymentFailed($invoice)
    {
        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            
            \Log::warning('Payment failed', [
                'invoice_id' => $invoice->id,
                'customer' => $invoice->customer,
                'subscription' => $invoice->subscription ?? 'none',
                'amount_due' => $invoice->amount_due,
                'attempt_count' => $invoice->attempt_count ?? 0,
            ]);

            // If this invoice is for a subscription, handle the failure
            if (!empty($invoice->subscription)) {
                $subscription = \Stripe\Subscription::retrieve($invoice->subscription);
                
                // Find tenant by customer ID or subscription ID
                $tenant = Tenant::where('stripe_customer_id', $invoice->customer)
                    ->orWhere('stripe_subscription_id', $invoice->subscription)
                    ->first();

                if ($tenant) {
                    // Check if subscription is past_due or unpaid
                    if (in_array($subscription->status, ['past_due', 'unpaid'])) {
                        // Update tenant status
                        $tenant->update([
                            'stripe_status' => $subscription->status,
                        ]);
                        
                        \Log::warning('Subscription payment failed - tenant status updated', [
                            'tenant_id' => $tenant->id,
                            'subscription_id' => $subscription->id,
                            'status' => $subscription->status,
                            'attempt_count' => $invoice->attempt_count ?? 0,
                        ]);
                        
                        // TODO: Send notification email to tenant about payment failure
                        // You can add email notification logic here
                    }
                    
                    // If payment failed and subscription will be canceled, try to use another payment method
                    if ($subscription->status === 'unpaid' && $invoice->attempt_count >= 3) {
                        // Get all payment methods for this customer
                        $paymentMethods = \Stripe\PaymentMethod::all([
                            'customer' => $invoice->customer,
                            'type' => 'card',
                        ]);
                        
                        // Try to find another payment method that's not the current default
                        $currentDefault = $subscription->default_payment_method ?? null;
                        $alternativePaymentMethod = null;
                        
                        foreach ($paymentMethods->data as $pm) {
                            if ($pm->id !== $currentDefault) {
                                $alternativePaymentMethod = $pm->id;
                                break;
                            }
                        }
                        
                        // If we found an alternative, try to update subscription
                        if ($alternativePaymentMethod) {
                            try {
                                \Stripe\Subscription::update($subscription->id, [
                                    'default_payment_method' => $alternativePaymentMethod,
                                ]);
                                
                                \Stripe\Customer::update($invoice->customer, [
                                    'invoice_settings' => [
                                        'default_payment_method' => $alternativePaymentMethod,
                                    ],
                                ]);
                                
                                // Retry the invoice payment
                                $invoiceObj = \Stripe\Invoice::retrieve($invoice->id);
                                $invoiceObj->pay();
                                
                                \Log::info('Retried payment with alternative payment method', [
                                    'tenant_id' => $tenant->id,
                                    'subscription_id' => $subscription->id,
                                    'payment_method_id' => $alternativePaymentMethod,
                                ]);
                            } catch (\Exception $e) {
                                \Log::error('Failed to retry payment with alternative method', [
                                    'tenant_id' => $tenant->id,
                                    'error' => $e->getMessage(),
                                ]);
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to handle payment failed', [
                'invoice_id' => $invoice->id ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    private function handleSetupIntentSucceeded($setupIntent)
    {
        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            \Log::info('Setup intent succeeded', [
                'setup_intent_id' => $setupIntent->id,
                'payment_method' => $setupIntent->payment_method ?? 'none',
                'customer' => $setupIntent->customer ?? 'none',
            ]);

            // If setup intent has a payment method and customer, find subscription and set default
            if (!empty($setupIntent->payment_method) && !empty($setupIntent->customer)) {
                // Find all active subscriptions for this customer
                $subscriptions = \Stripe\Subscription::all([
                    'customer' => $setupIntent->customer,
                    'status' => 'trialing',
                    'limit' => 10,
                ]);

                foreach ($subscriptions->data as $subscription) {
                    // Set default payment method on subscription
                    if (empty($subscription->default_payment_method) || $subscription->default_payment_method !== $setupIntent->payment_method) {
                        \Stripe\Subscription::update($subscription->id, [
                            'default_payment_method' => $setupIntent->payment_method,
                        ]);

                        \Log::info('Set default payment method from setup intent', [
                            'subscription_id' => $subscription->id,
                            'payment_method_id' => $setupIntent->payment_method,
                        ]);
                    }

                    // Also set on customer invoice settings
                    \Stripe\Customer::update($setupIntent->customer, [
                        'invoice_settings' => [
                            'default_payment_method' => $setupIntent->payment_method,
                        ],
                    ]);

                    \Log::info('Set default payment method on customer', [
                        'customer_id' => $setupIntent->customer,
                        'payment_method_id' => $setupIntent->payment_method,
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to handle setup intent succeeded', [
                'setup_intent_id' => $setupIntent->id ?? 'unknown',
                'error' => $e->getMessage(),
            ]);
        }
    }
    
    public function confirmSubscription(Request $request)
    {
        try {
            $validated = $request->validate([
                'subscription_id' => 'required',
                'payment_method_id' => 'required',
                'tenant_id' => 'required',
            ]);
            
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            
            // Retrieve subscription to get customer ID
            $subscription = \Stripe\Subscription::retrieve($request->subscription_id);
            
            // Ensure payment method is attached to customer
            try {
                $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method_id);
                if (empty($paymentMethod->customer) || $paymentMethod->customer !== $subscription->customer) {
                    // Attach payment method to customer if not already attached
                    $paymentMethod->attach(['customer' => $subscription->customer]);
                    \Log::info('Attached payment method to customer during subscription confirmation', [
                        'payment_method_id' => $request->payment_method_id,
                        'customer_id' => $subscription->customer,
                    ]);
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to attach payment method to customer', [
                    'payment_method_id' => $request->payment_method_id,
                    'error' => $e->getMessage(),
                ]);
                // Continue anyway - payment method might already be attached
            }
            
            // Set default payment method on subscription FIRST (most important)
            $subscription = \Stripe\Subscription::update(
                $request->subscription_id,
                [
                    'default_payment_method' => $request->payment_method_id,
                ]
            );
            
            // Update customer default payment method (for future invoices)
            \Stripe\Customer::update(
                $subscription->customer,
                [
                    'invoice_settings' => [
                        'default_payment_method' => $request->payment_method_id,
                    ],
                ]
            );
            
            // Confirm the payment intent if it exists
            if (isset($subscription->latest_invoice->payment_intent)) {
                $paymentIntent = \Stripe\PaymentIntent::retrieve($subscription->latest_invoice->payment_intent);
                if ($paymentIntent->status === 'requires_confirmation') {
                    $paymentIntent->confirm();
                }
            }
            
            // Update tenant package and permissions
            $tenant = Tenant::find($request->tenant_id);
            if ($tenant) {
                // Update tenant with subscription info
                $tenant->update([
                    'stripe_customer_id' => $subscription->customer,
                    'stripe_subscription_id' => $subscription->id,
                    'stripe_status' => $subscription->status,
                ]);
                
                $packageId = $subscription->metadata->package_id ?? null;
                $subscriptionType = $subscription->metadata->subscription_type ?? null;
                
                if ($packageId && $subscriptionType) {
                    $this->updateTenantPackage($tenant, $packageId, $subscriptionType);
                }
            }
            
            \Log::info('Subscription confirmed with default payment method set', [
                'subscription_id' => $subscription->id,
                'payment_method_id' => $request->payment_method_id,
                'tenant_id' => $request->tenant_id,
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Subscription confirmed successfully',
                'redirect_url' => 'https://' . $request->tenant_id . '.' . env('CENTRAL_DOMAIN') . '/dashboard'
            ]);
            
        } catch (\Stripe\Exception\ApiErrorException $e) {
            \Log::error('Stripe API error in confirmSubscription', [
                'error' => $e->getMessage(),
                'subscription_id' => $request->subscription_id ?? 'unknown',
            ]);
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            \Log::error('Error in confirmSubscription', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Handle payment_intent.succeeded webhook
     * This fires when a payment is successfully confirmed
     * PAYMENT-FIRST FLOW: Create subscription AFTER payment succeeds
     */
    private function handlePaymentIntentSucceeded($paymentIntent)
    {
        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            
            // Access metadata safely
            $metadataObj = $paymentIntent->metadata ?? (object) [];
            $metadataArray = is_object($metadataObj) ? (array) $metadataObj : $metadataObj;
            
            \Log::info('Payment intent succeeded - handler called', [
                'payment_intent_id' => $paymentIntent->id,
                'amount' => $paymentIntent->amount,
                'customer' => $paymentIntent->customer ?? 'none',
                'invoice' => $paymentIntent->invoice ?? 'none',
                'status' => $paymentIntent->status,
                'metadata' => $metadataArray,
                'purpose' => $metadataArray['purpose'] ?? ($metadataObj->purpose ?? null),
            ]);

            // Check if this is a subscription initial payment
            $purpose = is_object($metadataObj) ? ($metadataObj->purpose ?? null) : ($metadataArray['purpose'] ?? null);
            
            \Log::info('Checking payment intent purpose', [
                'payment_intent_id' => $paymentIntent->id,
                'purpose' => $purpose,
                'is_subscription' => ($purpose === 'subscription_initial_payment'),
            ]);
            
            if ($purpose === 'subscription_initial_payment') {
                
                // Find tenant
                $tenantId = is_object($metadataObj) ? ($metadataObj->tenant_id ?? null) : ($metadataArray['tenant_id'] ?? null);
                
                \Log::info('Extracted tenant ID from metadata', [
                    'payment_intent_id' => $paymentIntent->id,
                    'tenant_id' => $tenantId,
                ]);
                
                if (!$tenantId) {
                    \Log::warning('No tenant_id in payment intent metadata', [
                        'payment_intent_id' => $paymentIntent->id,
                        'metadata' => $metadataArray,
                    ]);
                    return;
                }

                $tenant = Tenant::find($tenantId);
                if (!$tenant) {
                    \Log::warning('Tenant not found', ['tenant_id' => $tenantId]);
                    return;
                }

                // IDEMPOTENCY CHECK: If subscription already exists for this payment intent, skip
                $subscriptionCreated = is_object($metadataObj) ? ($metadataObj->subscription_created ?? null) : ($metadataArray['subscription_created'] ?? null);
                
                \Log::info('Checking idempotency', [
                    'payment_intent_id' => $paymentIntent->id,
                    'subscription_created' => $subscriptionCreated,
                ]);
                
                if (!empty($subscriptionCreated)) {
                    \Log::info('Subscription already created for this payment intent (idempotency)', [
                        'payment_intent_id' => $paymentIntent->id,
                        'tenant_id' => $tenantId,
                    ]);
                    return;
                }

                // Check if tenant already has an active subscription for this package
                if ($tenant->stripe_subscription_id) {
                    try {
                        $existingSubscription = \Stripe\Subscription::retrieve($tenant->stripe_subscription_id);
                        if ($existingSubscription->status === 'active' && 
                            isset($existingSubscription->metadata->initial_payment_intent) &&
                            $existingSubscription->metadata->initial_payment_intent === $paymentIntent->id) {
                            \Log::info('Subscription already exists and is active (idempotency)', [
                                'payment_intent_id' => $paymentIntent->id,
                                'subscription_id' => $tenant->stripe_subscription_id,
                                'tenant_id' => $tenantId,
                            ]);
                            return;
                        }
                    } catch (\Exception $e) {
                        // Subscription might not exist, continue with creation
                        \Log::info('Could not retrieve existing subscription, proceeding with creation', [
                            'error' => $e->getMessage(),
                        ]);
                    }
                }

                // STEP 2: Set payment method as default on customer
                if (!empty($paymentIntent->payment_method) && !empty($paymentIntent->customer)) {
                    \Stripe\Customer::update($paymentIntent->customer, [
                        'invoice_settings' => [
                            'default_payment_method' => $paymentIntent->payment_method,
                        ],
                    ]);

                    \Log::info('Set default payment method on customer', [
                        'customer_id' => $paymentIntent->customer,
                        'payment_method_id' => $paymentIntent->payment_method,
                    ]);
                }

                // STEP 3: Create subscription (will be ACTIVE immediately)
                // Access metadata correctly (Stripe metadata can be object or array)
                $packageId = is_object($metadataObj) ? ($metadataObj->package_id ?? null) : ($metadataArray['package_id'] ?? null);
                $subscriptionType = is_object($metadataObj) ? ($metadataObj->subscription_type ?? null) : ($metadataArray['subscription_type'] ?? null);
                $priceId = is_object($metadataObj) ? ($metadataObj->price_id ?? null) : ($metadataArray['price_id'] ?? null);
                
                \Log::info('Extracted subscription details from metadata', [
                    'payment_intent_id' => $paymentIntent->id,
                    'package_id' => $packageId,
                    'subscription_type' => $subscriptionType,
                    'price_id' => $priceId,
                ]);

                // Use price_id from metadata if available (preferred), otherwise get from package
                if (empty($priceId)) {
                    if (!$packageId || !$subscriptionType) {
                        \Log::error('Missing package info in payment intent metadata', [
                            'payment_intent_id' => $paymentIntent->id,
                            'metadata' => (array) $metadata,
                        ]);
                        return;
                    }

                    $package = \App\Models\landlord\Package::on('saleprosaas_landlord')->find($packageId);
                    if (!$package) {
                        \Log::error('Package not found', [
                            'package_id' => $packageId,
                            'payment_intent_id' => $paymentIntent->id,
                        ]);
                        return;
                    }

                    // Get Stripe price ID from package as fallback
                    switch ($subscriptionType) {
                        case 'weekly':
                            $priceId = $package->stripe_weekly_price_id;
                            break;
                        case 'monthly':
                            $priceId = $package->stripe_monthly_price_id;
                            break;
                        case 'yearly':
                            $priceId = $package->stripe_yearly_price_id;
                            break;
                    }
                }

                if (empty($priceId)) {
                    \Log::error('Stripe price ID not configured', [
                        'package_id' => $packageId,
                        'subscription_type' => $subscriptionType,
                        'payment_intent_id' => $paymentIntent->id,
                    ]);
                    return;
                }

                // Get package name for metadata (load package if not already loaded)
                $packageName = is_object($metadataObj) ? ($metadataObj->package_name ?? 'Unknown') : ($metadataArray['package_name'] ?? 'Unknown');
                if ($packageName === 'Unknown' && $packageId) {
                    $package = \App\Models\landlord\Package::on('saleprosaas_landlord')->find($packageId);
                    if ($package) {
                        $packageName = $package->name;
                    }
                }
                
                \Log::info('About to create Stripe subscription', [
                    'payment_intent_id' => $paymentIntent->id,
                    'customer_id' => $paymentIntent->customer,
                    'price_id' => $priceId,
                    'package_id' => $packageId,
                    'subscription_type' => $subscriptionType,
                ]);

                // Create subscription with payment method already charged
                // Collection method: charge_automatically ensures future renewals work
                $subscription = \Stripe\Subscription::create([
                    'customer' => $paymentIntent->customer,
                    'items' => [[
                        'price' => $priceId,
                    ]],
                    'default_payment_method' => $paymentIntent->payment_method,
                    'collection_method' => 'charge_automatically', // Auto-charge on renewal
                    'metadata' => [
                        'package_id' => $packageId,
                        'package_name' => $packageName,
                        'subscription_type' => $subscriptionType,
                        'tenant_id' => $tenantId,
                        'initial_payment_intent' => $paymentIntent->id,
                    ],
                ]);

                // Mark payment intent metadata to prevent duplicate processing
                // Build clean metadata from values we already extracted
                $cleanMetadata = [
                    'tenant_id' => $tenantId,
                    'package_id' => $packageId,
                    'package_name' => $packageName,
                    'subscription_type' => $subscriptionType,
                    'price_id' => $priceId,
                    'purpose' => 'subscription_initial_payment',
                ];
                
                \Stripe\PaymentIntent::update($paymentIntent->id, [
                    'metadata' => array_merge($cleanMetadata, [
                        'subscription_created' => 'true',
                        'subscription_id' => $subscription->id,
                    ]),
                ]);
                
                \Log::info('Updated payment intent metadata with subscription info', [
                    'payment_intent_id' => $paymentIntent->id,
                    'subscription_id' => $subscription->id,
                ]);

                \Log::info('Subscription created after payment success', [
                    'subscription_id' => $subscription->id,
                    'status' => $subscription->status,
                    'tenant_id' => $tenantId,
                    'package_id' => $packageId,
                ]);

                // Update tenant with subscription info and activate
                $expiryDate = date('Y-m-d', $subscription->current_period_end);
                $tenant->update([
                    'stripe_subscription_id' => $subscription->id,
                    'stripe_status' => $subscription->status,
                    'package_id' => $packageId,
                    'subscription_type' => $subscriptionType,
                    'expiry_date' => $expiryDate,
                ]);

                // Update tenant general settings expiry_date
                try {
                    tenancy()->initialize($tenant);
                    $generalSetting = \App\Models\GeneralSetting::latest()->first();
                    if ($generalSetting) {
                        $generalSetting->update(['expiry_date' => $expiryDate]);
                    }
                    tenancy()->end();
                } catch (\Exception $e) {
                    \Log::error('Failed to update tenant general settings', [
                        'tenant_id' => $tenantId,
                        'error' => $e->getMessage(),
                    ]);
                }

                // Grant permissions and modules
                $this->updateTenantPackage($tenant, $packageId, $subscriptionType);

                \Log::info('Tenant subscription fully activated', [
                    'tenant_id' => $tenantId,
                    'subscription_id' => $subscription->id,
                    'package_id' => $packageId,
                    'subscription_type' => $subscriptionType,
                    'expiry_date' => $expiryDate,
                    'status' => $subscription->status,
                ]);
            } else {
                \Log::info('Payment intent is not for subscription initial payment', [
                    'payment_intent_id' => $paymentIntent->id ?? 'unknown',
                    'purpose' => $purpose,
                ]);
            }
            
        } catch (\Exception $e) {
            \Log::error('Failed to handle payment intent succeeded', [
                'payment_intent_id' => $paymentIntent->id ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }
    }

    /**
     * Handle payment_intent.requires_action webhook
     * This fires when payment requires additional authentication (3DS/SCA)
     */
    private function handlePaymentIntentRequiresAction($paymentIntent)
    {
        try {
            \Log::info('Payment intent requires action (3DS/SCA)', [
                'payment_intent_id' => $paymentIntent->id,
                'amount' => $paymentIntent->amount,
                'customer' => $paymentIntent->customer ?? 'none',
                'invoice' => $paymentIntent->invoice ?? 'none',
                'status' => $paymentIntent->status,
                'next_action' => $paymentIntent->next_action->type ?? 'unknown',
            ]);

            // Find tenant by customer ID
            if (!empty($paymentIntent->customer)) {
                $tenant = Tenant::where('stripe_customer_id', $paymentIntent->customer)->first();
                
                if ($tenant) {
                    \Log::info('Payment requires customer action', [
                        'tenant_id' => $tenant->id,
                        'payment_intent_id' => $paymentIntent->id,
                        'next_action' => $paymentIntent->next_action->type ?? 'unknown',
                    ]);
                    
                    // TODO: You could send an email notification here to remind the customer
                    // to complete the payment authentication
                }
            }
            
        } catch (\Exception $e) {
            \Log::error('Failed to handle payment intent requires action', [
                'payment_intent_id' => $paymentIntent->id ?? 'unknown',
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle payment_intent.payment_failed webhook
     * This fires when a payment attempt fails
     */
    private function handlePaymentIntentFailed($paymentIntent)
    {
        try {
            \Log::warning('Payment intent failed', [
                'payment_intent_id' => $paymentIntent->id,
                'amount' => $paymentIntent->amount,
                'customer' => $paymentIntent->customer ?? 'none',
                'invoice' => $paymentIntent->invoice ?? 'none',
                'last_payment_error' => $paymentIntent->last_payment_error->message ?? 'unknown',
                'decline_code' => $paymentIntent->last_payment_error->decline_code ?? null,
                'status' => $paymentIntent->status,
                'last_payment_error' => $paymentIntent->last_payment_error->message ?? 'unknown',
            ]);

            // Check if this is a subscription initial payment
            if (isset($paymentIntent->metadata->purpose) && $paymentIntent->metadata->purpose === 'subscription_initial_payment') {
                $tenantId = $paymentIntent->metadata->tenant_id ?? null;
                if ($tenantId) {
                    $tenant = Tenant::find($tenantId);
                    
                    if ($tenant) {
                        \Log::warning('Subscription payment failed - tenant stays on trial', [
                            'tenant_id' => $tenant->id,
                            'payment_intent_id' => $paymentIntent->id,
                            'error_message' => $paymentIntent->last_payment_error->message ?? 'unknown',
                            'error_code' => $paymentIntent->last_payment_error->code ?? 'unknown',
                            'decline_code' => $paymentIntent->last_payment_error->decline_code ?? null,
                        ]);
                        
                        // CRITICAL: Keep tenant on trial - do NOT upgrade
                        // Tenant remains on trial, can retry payment
                        // TODO: Send notification email to tenant about payment failure
                        // You can add email notification logic here
                    }
                }
            } else {
                // Find tenant by customer ID for other payment types
                if (!empty($paymentIntent->customer)) {
                    $tenant = Tenant::where('stripe_customer_id', $paymentIntent->customer)->first();
                    
                    if ($tenant) {
                        \Log::warning('Tenant payment failed', [
                            'tenant_id' => $tenant->id,
                            'payment_intent_id' => $paymentIntent->id,
                            'error_message' => $paymentIntent->last_payment_error->message ?? 'unknown',
                            'error_code' => $paymentIntent->last_payment_error->code ?? 'unknown',
                        ]);
                    }
                }
            }
            
        } catch (\Exception $e) {
            \Log::error('Failed to handle payment intent failed', [
                'payment_intent_id' => $paymentIntent->id ?? 'unknown',
                'error' => $e->getMessage(),
            ]);
        }
    }
    
    private function updateTenantPackage($tenant, $packageId, $subscriptionType)
    {
        try {
            $package = Package::on('saleprosaas_landlord')->find($packageId);
            if (!$package) {
                return;
            }
            
            $features = json_decode($package->features ?? '[]');
            $modules = [];
            if (in_array('manufacturing', $features)) {
                $modules[] = 'manufacturing';
            }
            if (in_array('ecommerce', $features)) {
                $modules[] = 'ecommerce';
            }
            if (in_array('woocommerce', $features)) {
                $modules[] = 'woocommerce';
            }
            if (count($modules)) {
                $modules = implode(",", $modules);
            } else {
                $modules = null;
            }
            
            $permission_ids = [];
            if (!empty($package->permission_id)) {
                $permission_ids = explode(",", $package->permission_id);
            }
            
            // Get previous package permissions
            $prevPackage = Package::on('saleprosaas_landlord')->find($tenant->package_id ?? null);
            $prev_permission_ids = [];
            if ($prevPackage && !empty($prevPackage->permission_id)) {
                $prev_permission_ids = explode(",", $prevPackage->permission_id);
            }
            
            // Find abandoned permissions
            $abandoned_permission_ids = [];
            foreach ($prev_permission_ids as $prev_permission_id) {
                if (!in_array($prev_permission_id, $permission_ids)) {
                    $abandoned_permission_ids[] = $prev_permission_id;
                }
            }
            
            // Use TenantInfo trait to update permissions
            $daysToAdd = 30; // default monthly
            if ($subscriptionType === 'yearly') {
                $daysToAdd = 365;
            } elseif ($subscriptionType === 'weekly') {
                $daysToAdd = 7;
            }
            $expiryDate = date('Y-m-d', strtotime('+' . $daysToAdd . ' days'));
            
            $this->changePermission(
                $tenant,
                json_encode($abandoned_permission_ids),
                json_encode($permission_ids),
                $packageId,
                $modules,
                $expiryDate,
                $subscriptionType
            );
            
        } catch (\Exception $e) {
            \Log::error('Failed to update tenant package', [
                'tenant_id' => $tenant->id ?? 'unknown',
                'package_id' => $packageId,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create a paid subscription for a tenant currently on trial (or wanting to upgrade early).
     * PAYMENT-FIRST APPROACH: Charge the card first, then create subscription.
     */
    public function createFromTrial(Request $request)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'package_id' => 'required',
                'subscription_type' => 'required|in:weekly,monthly,yearly',
                'payment_method_id' => 'required|string',
            ]);

            if (!config('database.connections.saleprosaas_landlord') || !function_exists('tenant') || !tenant()) {
                return response()->json([
                    'error' => 'Subscription creation is only available for SaaS tenants'
                ], 400);
            }

            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            $tenant = tenant();

            // Stripe payments are always in USD regardless of tenant currency
            $currency = 'usd';

            // Ensure we have a Stripe customer - create if doesn't exist
            if (!$tenant->stripe_customer_id) {
                // Get user email from authenticated user or tenant (robust lookup)
                $userEmail = null;
                if (auth()->check()) {
                    $userEmail = auth()->user()->email;
                }
                
                // If no email from auth, try tenant email
                if (!$userEmail && $tenant->email) {
                    $userEmail = $tenant->email;
                }
                
                // If still no email, try to get from tenant's first user
                if (!$userEmail) {
                    try {
                        tenancy()->initialize($tenant);
                        $firstUser = \DB::table('users')->orderBy('id', 'asc')->first();
                        if ($firstUser && !empty($firstUser->email)) {
                            $userEmail = $firstUser->email;
                        }
                        tenancy()->end();
                    } catch (\Exception $e) {
                        \Log::warning('Could not get email from tenant database', [
                            'tenant_id' => $tenant->id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }

                if (!$userEmail) {
                    return response()->json([
                        'error' => 'Unable to create Stripe customer: No email found for this tenant'
                    ], 400);
                }

                // Create Stripe customer
                $customer = \Stripe\Customer::create([
                    'email' => $userEmail,
                    'metadata' => [
                        'tenant_id' => $tenant->id,
                    ],
                ]);

                // Save customer ID to tenant
                $tenant->update([
                    'stripe_customer_id' => $customer->id,
                ]);
                
                // Refresh tenant object to get updated stripe_customer_id
                $tenant->refresh();
                
                \Log::info('Created new Stripe customer for tenant', [
                    'tenant_id' => $tenant->id,
                    'customer_id' => $customer->id,
                    'email' => $userEmail,
                ]);
            } else {
                // Retrieve existing customer
                try {
                    $customer = \Stripe\Customer::retrieve($tenant->stripe_customer_id);
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    // Customer might have been deleted in Stripe, create a new one
                    \Log::warning('Stripe customer not found, creating new one', [
                        'tenant_id' => $tenant->id,
                        'old_customer_id' => $tenant->stripe_customer_id,
                        'error' => $e->getMessage(),
                    ]);
                    
                    // Get email for new customer
                    $userEmail = null;
                    if (auth()->check()) {
                        $userEmail = auth()->user()->email;
                    }
                    if (!$userEmail && $tenant->email) {
                        $userEmail = $tenant->email;
                    }
                    if (!$userEmail) {
                        try {
                            tenancy()->initialize($tenant);
                            $firstUser = \DB::table('users')->orderBy('id', 'asc')->first();
                            if ($firstUser && !empty($firstUser->email)) {
                                $userEmail = $firstUser->email;
                            }
                            tenancy()->end();
                        } catch (\Exception $e) {
                            \Log::warning('Could not get email from tenant database (retry)', [
                                'tenant_id' => $tenant->id,
                                'error' => $e->getMessage(),
                            ]);
                        }
                    }
                    
                    if (!$userEmail) {
                        return response()->json([
                            'error' => 'Unable to create Stripe customer: No email found for this tenant'
                        ], 400);
                    }
                    
                    $customer = \Stripe\Customer::create([
                        'email' => $userEmail,
                        'metadata' => [
                            'tenant_id' => $tenant->id,
                        ],
                    ]);
                    
                    $tenant->update([
                        'stripe_customer_id' => $customer->id,
                    ]);
                    $tenant->refresh();
                }
            }

            // Get package details
            $package = \App\Models\landlord\Package::on('saleprosaas_landlord')->findOrFail($validated['package_id']);
            
            // Determine Stripe price ID and amount
            $priceId = null;
            $amount = 0;
            switch ($validated['subscription_type']) {
                case 'weekly':
                    $priceId = $package->stripe_weekly_price_id;
                    $amount = $package->weekly_fee * 100; // Convert to cents
                    break;
                case 'monthly':
                    $priceId = $package->stripe_monthly_price_id;
                    $amount = $package->monthly_fee * 100;
                    break;
                case 'yearly':
                    $priceId = $package->stripe_yearly_price_id;
                    $amount = $package->yearly_fee * 100;
                    break;
            }

            if ($amount <= 0) {
                return response()->json([
                    'error' => 'Invalid package price'
                ], 400);
            }

            if (empty($priceId)) {
                return response()->json([
                    'error' => 'Stripe price ID not configured for this package and subscription type'
                ], 400);
            }

            // Attach payment method to customer if not already attached
            try {
                $pm = \Stripe\PaymentMethod::retrieve($validated['payment_method_id']);
                if (empty($pm->customer) || $pm->customer !== $customer->id) {
                    $pm->attach(['customer' => $customer->id]);
                }
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Invalid payment method: ' . $e->getMessage()
                ], 400);
            }

            // STEP 1: Create PaymentIntent to charge the card FIRST
            // This follows the PAY → CONFIRM → SUBSCRIBE → ACTIVATE pattern
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => $amount,
                'currency' => $currency,
                'customer' => $customer->id,
                'payment_method' => $validated['payment_method_id'],
                'setup_future_usage' => 'off_session', // Save payment method for future renewals
                'automatic_payment_methods' => [
                    'enabled' => true, // Enable automatic payment methods (cards, etc.)
                ],
                'metadata' => [
                    'tenant_id' => $tenant->id,
                    'package_id' => $package->id,
                    'package_name' => $package->name,
                    'subscription_type' => $validated['subscription_type'],
                    'price_id' => $priceId, // CRITICAL: Stripe price ID for subscription creation
                    'purpose' => 'subscription_initial_payment',
                ],
            ]);

            // Store payment intent info temporarily (will be used by webhook)
            $tenant->update([
                'stripe_customer_id' => $customer->id,
            ]);

            \Log::info('Payment intent created for subscription', [
                'payment_intent_id' => $paymentIntent->id,
                'amount' => $amount,
                'tenant_id' => $tenant->id,
                'package_id' => $package->id,
                'subscription_type' => $validated['subscription_type'],
                'status' => $paymentIntent->status,
            ]);

            // Return client_secret for frontend confirmation
            return response()->json([
                'success' => true,
                'message' => 'Please confirm your payment to activate your subscription.',
                'payment_intent_id' => $paymentIntent->id,
                'client_secret' => $paymentIntent->client_secret,
                'status' => $paymentIntent->status,
                'package_name' => $package->name,
                'subscription_type' => $validated['subscription_type'],
                'amount' => $amount / 100,
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            \Log::error('Stripe API error in createFromTrial', [
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            \Log::error('Error in createFromTrial', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
}
