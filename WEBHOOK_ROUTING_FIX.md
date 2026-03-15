# 🔧 Webhook Routing Fix - Subscription Payment Intents

## Problem

Payment was being charged successfully, but:
- ❌ Subscription was NOT created in Stripe
- ❌ Subscription was NOT saved to local database

**Root Cause:**
- Webhook was hitting `StripeWebhookController` (wallet transactions)
- It only handles wallet transactions, not subscription payments
- When it couldn't find a wallet transaction, it just logged a warning and returned
- The subscription webhook handler (`StripeSubscriptionController@webhookHandler`) was never called

## Solution

Updated `StripeWebhookController` to:
1. ✅ Check if payment intent is for subscription (`purpose: subscription_initial_payment`)
2. ✅ Forward subscription payment intents to subscription webhook handler
3. ✅ Forward all subscription-related events to subscription handler

## Code Changes

**File:** `app/Http/Controllers/StripeWebhookController.php`

**Added:** Detection and forwarding logic before wallet transaction processing

```php
// Check if this is a subscription-related event and forward to subscription handler
if (in_array($event->type ?? '', [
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
])) {
    // Check if this is a subscription payment intent
    if ($event->type === 'payment_intent.succeeded' || 
        $event->type === 'payment_intent.payment_failed' || 
        $event->type === 'payment_intent.requires_action') {
        $object = $event->data->object ?? null;
        $metadata = $object->metadata ?? (object) [];
        
        // If this is a subscription initial payment, forward to subscription handler
        if (isset($metadata->purpose) && $metadata->purpose === 'subscription_initial_payment') {
            Log::info('Forwarding subscription payment intent to subscription webhook handler');
            
            // Forward to subscription webhook handler
            $subscriptionController = new \App\Http\Controllers\StripeSubscriptionController();
            return $subscriptionController->webhookHandler($request);
        }
    } else {
        // All other subscription events should go to subscription handler
        $subscriptionController = new \App\Http\Controllers\StripeSubscriptionController();
        return $subscriptionController->webhookHandler($request);
    }
}
```

## Flow After Fix

```
Stripe Webhook → StripeWebhookController
    │
    ├─→ Check event type
    │   │
    │   ├─→ payment_intent.succeeded?
    │   │   │
    │   │   ├─→ Check metadata.purpose
    │   │   │   │
    │   │   │   ├─→ subscription_initial_payment? 
    │   │   │   │   └─→ Forward to StripeSubscriptionController@webhookHandler
    │   │   │   │       └─→ handlePaymentIntentSucceeded()
    │   │   │   │           └─→ Create subscription
    │   │   │   │           └─→ Update database
    │   │   │   │
    │   │   │   └─→ wallet_transaction_id?
    │   │   │       └─→ Process wallet transaction (existing flow)
    │   │   │
    │   └─→ Other subscription events?
    │       └─→ Forward to StripeSubscriptionController@webhookHandler
```

## Testing

After this fix, when a user purchases a subscription:

1. ✅ Payment intent created
2. ✅ Payment confirmed on frontend
3. ✅ `payment_intent.succeeded` webhook received
4. ✅ Webhook detects `purpose: subscription_initial_payment`
5. ✅ Forwards to subscription handler
6. ✅ Subscription created in Stripe
7. ✅ Subscription saved to database
8. ✅ Tenant activated with plan

## Expected Logs After Fix

```
[INFO] Stripe webhook received {"type":"payment_intent.succeeded"}
[INFO] Forwarding subscription payment intent to subscription webhook handler
[INFO] Payment intent succeeded {"payment_intent_id":"pi_xxx","purpose":"subscription_initial_payment"}
[INFO] Set default payment method on customer
[INFO] Subscription created after payment success {"subscription_id":"sub_xxx"}
[INFO] Tenant subscription fully activated {"tenant_id":"prospace1"}
```

## Status: ✅ FIXED

The webhook routing issue is now resolved. Subscription payments will be properly processed and subscriptions will be created automatically.

