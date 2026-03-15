# Action Items Required - Payment Card Auto-Renewal Setup

## ✅ What's Already Done
- ✅ Code fixes for auto-renewal are complete
- ✅ Webhook handlers are enhanced
- ✅ Frontend card management is working
- ✅ All payment flows are implemented

## 🔧 What You Need to Do

### ⚠️ **IMPORTANT: Webhook URL Clarification**

**There are TWO webhook endpoints in your system:**

1. **`/stripe/webhook`** (in `routes/web.php`)
   - ✅ **Use this for subscriptions and payment cards**
   - Handles: `invoice.created`, `invoice.payment_succeeded`, `customer.subscription.*`, etc.
   - Controller: `StripeSubscriptionController@webhookHandler`

2. **`/api/stripe/webhook`** (in `routes/api.php`)
   - ❌ **NOT for subscriptions** - Only for wallet transactions
   - Handles: `payment_intent.succeeded` (wallet top-ups only)
   - Controller: `StripeWebhookController`

**For subscription auto-renewal, you MUST use: `https://yourdomain.com/stripe/webhook`**

---

### 1. **Update Stripe Webhook Configuration** ⚠️ IMPORTANT

You need to add a new webhook event to your existing Stripe webhook endpoint:

1. Go to **Stripe Dashboard** → **Developers** → **Webhooks**
   - **URL for Subscriptions**: `https://yourdomain.com/stripe/webhook` ⚠️ (NOT `/api/stripe/webhook`)
   - **Note**: `/api/stripe/webhook` is for wallet transactions only, NOT subscriptions
   
2. Click on your existing webhook endpoint

3. Click **"Add events"** or **"Edit"** the events list

4. **Add this NEW event** (if not already added):
   - ✅ `invoice.created` ← **NEW EVENT - ADD THIS**

5. **Verify these events are selected**:
   - ✅ `customer.subscription.created`
   - ✅ `customer.subscription.updated`
   - ✅ `customer.subscription.deleted`
   - ✅ `invoice.created` ← **NEW - Required for auto-renewal**
   - ✅ `invoice.payment_succeeded`
   - ✅ `invoice.payment_failed`
   - ✅ `setup_intent.succeeded`

6. **Save** the webhook configuration

### 2. **Verify Environment Variables**

Make sure these are set in your `.env` file:

```env
STRIPE_PUBLIC_KEY=pk_test_... or pk_live_...
STRIPE_SECRET_KEY=sk_test_... or sk_live_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

**To verify:**
```bash
php artisan tinker
>>> env('STRIPE_SECRET_KEY')
>>> env('STRIPE_WEBHOOK_SECRET')
```

### 3. **Test the Webhook Endpoint**

After adding the `invoice.created` event, test it:

1. Go to **Stripe Dashboard** → **Webhooks** → Your endpoint
2. Click **"Send test webhook"**
3. Select **`invoice.created`** event
4. Click **"Send test webhook"**
5. Check your Laravel logs: `storage/logs/laravel.log`
   - Should see: "Set default payment method on subscription from customer settings"

### 4. **Test the Complete Flow**

#### Test 1: Add Multiple Cards
1. Go to **Account Settings** → **Subscriptions** tab
2. Click **"Add Card"**
3. Enter test card: `4242 4242 4242 4242`
4. Add 2-3 different cards
5. ✅ Verify all cards appear in the list

#### Test 2: Set Default Card
1. Click **"Set as Default"** on a non-default card
2. ✅ Verify the card shows "Default" badge
3. ✅ Verify previous default card now shows "Set as Default" button

#### Test 3: Remove Card
1. Try to remove the default card → Should show error
2. Set another card as default first
3. Remove the old default card → Should succeed
4. ✅ Verify card is removed from list

#### Test 4: Auto-Renewal (Manual Test)
Since you can't wait for actual subscription expiry, test via webhook:

1. **Option A: Use Stripe CLI** (Recommended)
   ```bash
   # Install Stripe CLI: https://stripe.com/docs/stripe-cli
   stripe listen --forward-to https://yourdomain.com/stripe/webhook
   
   # In another terminal, trigger test event
   stripe trigger invoice.payment_succeeded
   ```

2. **Option B: Use Stripe Dashboard**
   - Go to **Webhooks** → Your endpoint
   - Click **"Send test webhook"**
   - Select **`invoice.payment_succeeded`**
   - Send test webhook
   - Check if tenant expiry_date is updated in database

### 5. **Monitor Logs**

After setup, monitor your logs for webhook events:

```bash
tail -f storage/logs/laravel.log | grep -i "stripe\|payment\|invoice"
```

**What to look for:**
- ✅ "Payment succeeded" - When auto-renewal works
- ✅ "Set default payment method" - When invoice.created fires
- ⚠️ "Payment failed" - If payment fails (should trigger retry logic)

### 6. **Production Checklist** (When Going Live)

Before going to production:

- [ ] Switch to **Live API keys** in `.env`
- [ ] Update webhook endpoint URL to production domain
- [ ] Create **NEW webhook endpoint** in **Live mode** (not test mode)
- [ ] Copy **Live webhook secret** to `.env`
- [ ] Test with real card (small amount)
- [ ] Verify auto-renewal works in production
- [ ] Set up email notifications for payment failures (optional)

## 🚨 Common Issues & Solutions

### Issue: Webhook not receiving events
**Solution:**
- Verify webhook URL is accessible (not behind firewall)
- Check webhook secret matches in `.env`
- Verify SSL certificate is valid
- Check Stripe Dashboard → Webhooks → Recent events

### Issue: Payment succeeds but expiry_date not updated
**Solution:**
- Check if `invoice.payment_succeeded` webhook is firing
- Verify tenant has `stripe_customer_id` and `stripe_subscription_id`
- Check Laravel logs for errors
- Verify webhook handler is not throwing exceptions

### Issue: Default payment method not set
**Solution:**
- Ensure `invoice.created` event is added to webhook
- Verify customer has at least one payment method attached
- Check logs for "No payment methods available" warnings

## 📋 Quick Verification Commands

```bash
# Check if webhook route exists
php artisan route:list | grep webhook

# Check environment variables
php artisan tinker
>>> env('STRIPE_SECRET_KEY') ? 'Set' : 'Missing'
>>> env('STRIPE_WEBHOOK_SECRET') ? 'Set' : 'Missing'

# Clear cache (if config changes)
php artisan config:clear
php artisan cache:clear
```

## ✅ Final Checklist

Before considering setup complete:

- [ ] `invoice.created` event added to Stripe webhook
- [ ] All environment variables set
- [ ] Webhook endpoint tested and receiving events
- [ ] Can add multiple cards
- [ ] Can set default card
- [ ] Can remove non-default cards
- [ ] Auto-renewal webhook test successful
- [ ] Logs show successful webhook processing

---

## 📞 Need Help?

If you encounter issues:
1. Check `storage/logs/laravel.log` for errors
2. Check Stripe Dashboard → Webhooks → Recent events for failed deliveries
3. Verify webhook URL is accessible from internet
4. Test webhook endpoint manually using Stripe CLI

---

**Most Important:** Don't forget to add the `invoice.created` event to your Stripe webhook! This is critical for ensuring default payment methods are set before auto-renewal attempts.

