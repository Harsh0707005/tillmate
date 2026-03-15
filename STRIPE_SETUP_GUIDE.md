# Stripe Subscription Integration Setup Guide

## 1. Environment Variables (.env file)

Add these variables to your `.env` file:

```env
# Stripe API Keys (from https://dashboard.stripe.com/apikeys)
STRIPE_PUBLIC_KEY=pk_test_your_publishable_key_here
STRIPE_SECRET_KEY=sk_test_your_secret_key_here

# Webhook Secret (from https://dashboard.stripe.com/webhooks)
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here
```

## 2. Create Products and Prices in Stripe

### For Each Package (Basic, Pro, Max):

1. Go to https://dashboard.stripe.com/products
2. Click "Add product"
3. Create a product for each plan:
   - **Product Name**: "Basic Plan", "Pro Plan", "Max Plan"
   - **Pricing Model**: Recurring
   - Create TWO prices for each product:
     - Monthly price (e.g., $20/month)
     - Yearly price (e.g., $200/year)

4. Copy the **Price IDs** (they look like: `price_xxxxxxxxxxxxx`)

## 3. Add Price IDs to Database

### Option A: Using Database

Run these migrations:
```bash
php artisan migrate
```

Then update your packages in the database with the Stripe price IDs:

```sql
UPDATE packages 
SET stripe_monthly_price_id = 'price_xxxxxxxxxxxxx',
    stripe_yearly_price_id = 'price_xxxxxxxxxxxxx',
    trial_days = 7
WHERE id = 1;  -- Basic package

UPDATE packages 
SET stripe_monthly_price_id = 'price_xxxxxxxxxxxxx',
    stripe_yearly_price_id = 'price_xxxxxxxxxxxxx',
    trial_days = 7
WHERE id = 2;  -- Pro package

UPDATE packages 
SET stripe_monthly_price_id = 'price_xxxxxxxxxxxxx',
    stripe_yearly_price_id = 'price_xxxxxxxxxxxxx',
    trial_days = 7
WHERE id = 3;  -- Max package
```

### Option B: Using Admin Panel

Go to your admin panel `/superadmin/packages` and add:
- Stripe Monthly Price ID
- Stripe Yearly Price ID
- Trial Days (e.g., 7 for 7-day trial)

## 4. Setup Stripe Webhooks

1. Go to https://dashboard.stripe.com/webhooks
2. Click "Add endpoint"
3. Enter your webhook URL: `https://yourdomain.com/stripe/webhook`
4. Select these events to listen to:
   - `customer.subscription.created`
   - `customer.subscription.updated`
   - `customer.subscription.deleted`
   - `invoice.payment_succeeded`
   - `invoice.payment_failed`
5. Copy the **Webhook Signing Secret** and add it to your `.env` as `STRIPE_WEBHOOK_SECRET`

## 5. Update Frontend

The frontend has been updated to use Stripe Subscriptions API instead of Payment Intents. 

### Key Changes:
- Uses `/stripe/create-subscription` endpoint
- Handles trial periods automatically
- Creates recurring subscriptions
- Stripe handles billing automatically

## 6. Testing

### Test Mode:
- Use test API keys (starting with `pk_test_` and `sk_test_`)
- Use test cards: https://stripe.com/docs/testing#cards
  - Success: `4242 4242 4242 4242`
  - Decline: `4000 0000 0000 0002`

### Production Mode:
- Replace test keys with live keys (starting with `pk_live_` and `sk_live_`)
- Update webhook endpoint to production URL
- Test with real payment methods

## 7. How It Works

### Trial Period:
- If `is_free_trial = 1` and `trial_days > 0`, Stripe creates subscription with trial
- No payment required during trial
- After trial ends, Stripe automatically charges the card

### Recurring Billing:
- Stripe automatically charges customer monthly/yearly
- Webhooks update tenant expiry dates
- Failed payments trigger `invoice.payment_failed` webhook

### Subscription Management:
- Customers can manage subscriptions via Stripe Customer Portal
- Webhooks keep your system in sync

## 8. Important Notes

- Always test in Stripe Test Mode first
- Monitor webhooks in Stripe Dashboard
- Set up email notifications for failed payments
- Consider implementing subscription upgrade/downgrade logic
- Handle subscription cancellations gracefully

## Support Resources

- Stripe Documentation: https://stripe.com/docs
- Stripe Subscriptions: https://stripe.com/docs/billing/subscriptions/overview
- Stripe Testing: https://stripe.com/docs/testing

