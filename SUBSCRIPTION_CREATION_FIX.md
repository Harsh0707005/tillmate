# 🔧 Subscription Creation Fix - Webhook Routing & Metadata

## Problem Identified

**Symptoms:**
- ✅ Payment charged successfully
- ❌ Subscription NOT created in Stripe
- ❌ Subscription NOT saved to database

**Root Cause:**
1. Webhook hitting `StripeWebhookController` (wallet handler)
2. Webhook trying to match payment to wallet transaction
3. When no wallet transaction found → logs warning and returns
4. Subscription webhook handler never called
5. PaymentIntent metadata missing `price_id` (needed for subscription creation)

---

## ✅ Fixes Applied

### 1. **Webhook Forwarding Logic** (`StripeWebhookController.php`)

**Fixed:**
- ✅ Properly detects subscription payment intents
- ✅ Accesses metadata correctly (handles object/array)
- ✅ Forwards to subscription handler BEFORE wallet processing
- ✅ Added comprehensive logging
- ✅ Error handling for forwarding failures

**Key Change:**
```php
// Check metadata for subscription purpose
$purpose = is_object($metadata) ? ($metadata->purpose ?? null) : ($metadata['purpose'] ?? null);

if ($purpose === 'subscription_initial_payment') {
    // Forward to subscription handler
    $subscriptionController = new \App\Http\Controllers\StripeSubscriptionController();
    return $subscriptionController->webhookHandler($request);
}
```

---

### 2. **PaymentIntent Metadata** (`StripeSubscriptionController.php::createFromTrial()`)

**Added:**
- ✅ Stripe `price_id` in PaymentIntent metadata
- ✅ Validates price_id exists before creating PaymentIntent
- ✅ All required metadata for webhook processing

**Key Change:**
```php
// Get Stripe price ID based on subscription type
$priceId = null;
switch ($validated['subscription_type']) {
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

// Add to PaymentIntent metadata
'metadata' => [
    'tenant_id' => $tenant->id,
    'package_id' => $package->id,
    'package_name' => $package->name,
    'subscription_type' => $validated['subscription_type'],
    'price_id' => $priceId, // ✅ CRITICAL: Stripe price ID
    'purpose' => 'subscription_initial_payment',
],
```

---

### 3. **Webhook Handler Metadata Access** (`StripeSubscriptionController.php::handlePaymentIntentSucceeded()`)

**Fixed:**
- ✅ Properly accesses metadata (handles object/array)
- ✅ Uses `price_id` from metadata (preferred)
- ✅ Falls back to package lookup if price_id missing
- ✅ Better error logging

**Key Change:**
```php
// Access metadata correctly
$metadata = $paymentIntent->metadata ?? (object) [];
$priceId = is_object($metadata) ? ($metadata->price_id ?? null) : ($metadata['price_id'] ?? null);

// Use price_id from metadata if available (preferred)
if (empty($priceId)) {
    // Fallback: get from package
    // ...
}
```

---

## 🔄 Complete Flow (After Fix)

```
1. User selects plan → Frontend creates payment method
2. Backend creates PaymentIntent with:
   - amount
   - customer
   - payment_method
   - metadata: { tenant_id, package_id, price_id, purpose: 'subscription_initial_payment' }
3. Frontend confirms payment → confirmCardPayment()
4. Stripe sends payment_intent.succeeded webhook
5. StripeWebhookController receives webhook
   - Checks metadata.purpose
   - If 'subscription_initial_payment' → Forwards to StripeSubscriptionController
6. StripeSubscriptionController::handlePaymentIntentSucceeded()
   - Gets price_id from metadata
   - Sets default payment method
   - Creates Stripe subscription
   - Updates database
   - Grants permissions
7. ✅ Subscription active in Stripe
8. ✅ Tenant activated in database
```

---

## 📋 Expected Logs (After Fix)

**When webhook is received:**
```
[INFO] Stripe webhook received {"type":"payment_intent.succeeded"}
[INFO] Checking payment intent metadata {"purpose":"subscription_initial_payment","tenant_id":"prospace1"}
[INFO] ✅ Forwarding subscription payment intent to subscription webhook handler
[INFO] Payment intent succeeded {"payment_intent_id":"pi_xxx","purpose":"subscription_initial_payment"}
[INFO] Set default payment method on customer
[INFO] Subscription created after payment success {"subscription_id":"sub_xxx"}
[INFO] Tenant subscription fully activated {"tenant_id":"prospace1"}
```

---

## ✅ Checklist

- [x] PaymentIntent includes `price_id` in metadata
- [x] Webhook detects subscription payment intents
- [x] Webhook forwards to subscription handler
- [x] Subscription handler accesses metadata correctly
- [x] Subscription created with correct price_id
- [x] Database updated after subscription creation
- [x] Idempotency checks in place
- [x] Comprehensive logging added

---

## 🧪 Testing

**Test the flow:**
1. Set `stripe_customer_id` to NULL for test tenant
2. Purchase a subscription
3. Check logs for:
   - "Forwarding subscription payment intent"
   - "Subscription created after payment success"
   - "Tenant subscription fully activated"
4. Verify in Stripe dashboard:
   - Subscription exists
   - Status is "active"
   - Payment method is set as default
5. Verify in database:
   - `stripe_subscription_id` is set
   - `package_id` is set
   - `subscription_type` is set
   - `expiry_date` is set

---

## 🚨 If Still Not Working

**Check:**
1. **Webhook endpoint:** Ensure Stripe is configured to hit the correct endpoint
2. **Webhook secret:** Ensure `STRIPE_WEBHOOK_SECRET` is correct
3. **Metadata:** Check logs to see if metadata is being read correctly
4. **Price ID:** Verify package has `stripe_monthly_price_id` (or weekly/yearly) configured

**Debug logs to check:**
- "Checking payment intent metadata" - shows what metadata was found
- "Forwarding subscription payment intent" - confirms forwarding happened
- "Payment intent succeeded" - confirms subscription handler was called
- "Subscription created after payment success" - confirms subscription was created

---

## ✅ Status: FIXED

All issues addressed:
- ✅ Webhook routing fixed
- ✅ Metadata includes price_id
- ✅ Subscription creation in webhook
- ✅ Database updates after subscription creation

The subscription should now be created automatically after payment succeeds! 🎉

