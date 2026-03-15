# Stripe Webhook Events Checklist for `/stripe/webhook`

## ✅ Required Events to Add

When creating your new webhook endpoint at `https://yourdomain.com/stripe/webhook`, add these **7 events**:

### Subscription Events (3 events)
1. ✅ **`customer.subscription.created`**
   - Triggered when a new subscription is created
   - Updates tenant with subscription info

2. ✅ **`customer.subscription.updated`**
   - Triggered when subscription changes (status, plan, etc.)
   - Updates tenant expiry date and status
   - Ensures default payment method is set

3. ✅ **`customer.subscription.deleted`**
   - Triggered when subscription is canceled
   - Updates tenant status to 'canceled'

### Invoice Events (3 events)
4. ✅ **`invoice.created`** ⚠️ **CRITICAL FOR AUTO-RENEWAL**
   - Triggered when Stripe creates an invoice (before payment)
   - **Ensures default payment method is set before payment attempt**
   - **This prevents payment failures due to missing default payment method**

5. ✅ **`invoice.payment_succeeded`** ⚠️ **CRITICAL FOR AUTO-RENEWAL**
   - Triggered when payment is successfully charged
   - **Updates tenant expiry_date automatically**
   - **This is how auto-renewal extends subscription**

6. ✅ **`invoice.payment_failed`**
   - Triggered when payment attempt fails
   - Updates tenant status to 'past_due' or 'unpaid'
   - Attempts to retry with alternative payment methods

### Setup Intent Event (1 event)
7. ✅ **`setup_intent.succeeded`**
   - Triggered when payment method is successfully saved (for trial subscriptions)
   - Sets default payment method on subscription

---

## 📋 Quick Copy-Paste List

When adding events in Stripe Dashboard, search for and select:

```
customer.subscription.created
customer.subscription.updated
customer.subscription.deleted
invoice.created
invoice.payment_succeeded
invoice.payment_failed
setup_intent.succeeded
```

---

## 🎯 Step-by-Step in Stripe Dashboard

1. Go to **Stripe Dashboard** → **Developers** → **Webhooks**
2. Click **"Add endpoint"**
3. **Endpoint URL**: `https://yourdomain.com/stripe/webhook`
4. **Description**: "Subscription and Payment Card Management"
5. **Events to send**: Click **"Select events"**
6. **Search and select each event** from the list above
7. Click **"Add endpoint"**
8. **Copy the Signing secret** (starts with `whsec_`)
9. Add to your `.env` file:
   ```env
   STRIPE_WEBHOOK_SECRET=whsec_your_secret_here
   ```

---

## ⚠️ Important Notes

- **`invoice.created`** is the **most critical** new event - it ensures payment methods are set before auto-renewal
- **`invoice.payment_succeeded`** is what actually extends your subscription expiry date
- Without these events, auto-renewal will **NOT work properly**

---

## ✅ Verification

After setup, test the webhook:

1. Go to your webhook endpoint in Stripe Dashboard
2. Click **"Send test webhook"**
3. Test these events:
   - `invoice.created` → Should see log: "Set default payment method on subscription"
   - `invoice.payment_succeeded` → Should see log: "Payment succeeded" and tenant expiry updated

---

## 🔍 What Each Event Does

| Event | Purpose | When It Fires |
|-------|---------|---------------|
| `customer.subscription.created` | Initialize subscription | New subscription created |
| `customer.subscription.updated` | Update subscription status | Subscription modified |
| `customer.subscription.deleted` | Handle cancellation | Subscription canceled |
| `invoice.created` | **Set default PM before payment** | Invoice created (before charge) |
| `invoice.payment_succeeded` | **Extend subscription expiry** | Payment successful |
| `invoice.payment_failed` | Handle failures & retry | Payment failed |
| `setup_intent.succeeded` | Save payment method | Card saved for trial |

---

**That's it! These 7 events will handle all subscription and payment card functionality.**

