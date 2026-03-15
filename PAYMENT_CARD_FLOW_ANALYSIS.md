# Payment Card Flow Analysis & Implementation

## Overview
This document analyzes the complete payment card addition and auto-renewal flow for subscriptions.

## Current Implementation Status

### ✅ Completed Features

#### 1. **Add Multiple Cards**
- **Frontend**: Users can add cards via Stripe Elements in the "Add Card" modal
- **Backend**: `SettingController@addPaymentMethod` handles card attachment to Stripe customer
- **Flow**:
  1. User enters card details in modal
  2. Stripe Elements creates PaymentMethod client-side
  3. PaymentMethod ID sent to backend
  4. Backend attaches PaymentMethod to Stripe Customer
  5. Optionally sets as default if checkbox is checked

#### 2. **Set Default Card**
- **Frontend**: "Set as Default" button on each non-default card
- **Backend**: `SettingController@setDefaultPaymentMethod` updates:
  - Customer's `invoice_settings.default_payment_method`
  - Subscription's `default_payment_method` (if subscription exists)
- **Flow**:
  1. User clicks "Set as Default" on a card
  2. Backend updates both customer and subscription default payment method
  3. Frontend refreshes card list to show new default

#### 3. **Remove Cards**
- **Frontend**: Remove button (X icon) on non-default cards
- **Backend**: `SettingController@removePaymentMethod` detaches PaymentMethod
- **Protection**: Cannot remove default card (must set another as default first)
- **Flow**:
  1. User clicks remove button
  2. Confirmation dialog appears
  3. Backend checks if card is default (prevents removal)
  4. If not default, detaches PaymentMethod from customer
  5. Frontend refreshes card list

#### 4. **List All Cards**
- **Frontend**: Displays all cards with brand, last4, expiry, and default status
- **Backend**: `SettingController@listPaymentMethods` retrieves all PaymentMethods for customer
- **Flow**:
  1. On subscriptions tab load, AJAX call fetches all cards
  2. Cards rendered with appropriate UI (default badge vs "Set as Default" button)
  3. Loading and error states handled

### ✅ Auto-Renewal Flow (Fixed)

#### **Subscription Renewal Process**

1. **Stripe Automatic Invoice Creation**
   - When subscription period ends, Stripe automatically creates an invoice
   - Stripe attempts to charge the subscription's `default_payment_method`
   - If subscription has no default, uses customer's `invoice_settings.default_payment_method`

2. **Webhook: `invoice.created`** (NEW)
   - Triggered when Stripe creates an invoice for renewal
   - **Action**: Ensures default payment method is set on subscription before payment attempt
   - If no default exists, sets customer's default or first available payment method
   - **Purpose**: Prevents payment failures due to missing default payment method

3. **Webhook: `invoice.payment_succeeded`** (ENHANCED)
   - Triggered when payment is successfully charged
   - **Actions**:
     - Updates tenant's `expiry_date` to subscription's `current_period_end`
     - Updates tenant's `stripe_status` to subscription status
     - Updates `general_settings.expiry_date` in tenant database
     - Logs successful renewal
   - **Result**: Tenant subscription is automatically renewed and expiry extended

4. **Webhook: `invoice.payment_failed`** (ENHANCED)
   - Triggered when payment attempt fails
   - **Actions**:
     - Updates tenant's `stripe_status` to `past_due` or `unpaid`
     - If 3+ failed attempts, tries alternative payment methods
     - If alternative payment method found, updates subscription and retries payment
     - Logs failure for monitoring
   - **Future Enhancement**: Email notification to tenant

5. **Webhook: `customer.subscription.updated`**
   - Triggered when subscription status changes
   - **Actions**:
     - Ensures default payment method is set
     - Updates tenant expiry date
     - Updates tenant package if changed

## Complete Flow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                    USER ADDS CARD                            │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  Frontend: Stripe Elements creates PaymentMethod            │
│  - Card details entered in modal                            │
│  - PaymentMethod ID generated client-side                   │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  Backend: SettingController@addPaymentMethod                │
│  - Creates Stripe Customer if doesn't exist                 │
│  - Attaches PaymentMethod to Customer                        │
│  - Sets as default if checkbox checked                       │
│  - Updates subscription default if exists                    │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  Frontend: Card list refreshed, new card displayed          │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│              SUBSCRIPTION AUTO-RENEWAL                       │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  Stripe: Subscription period ends                            │
│  - Automatically creates invoice                             │
│  - Attempts to charge default_payment_method                │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  Webhook: invoice.created                                    │
│  - Ensures default payment method is set                     │
│  - Sets customer default or first available if missing      │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  Stripe: Attempts payment with default payment method      │
└─────────────────────────────────────────────────────────────┘
                            │
                    ┌───────┴───────┐
                    │               │
                    ▼               ▼
        ┌──────────────────┐  ┌──────────────────┐
        │  Payment Success │  │  Payment Failed  │
        └──────────────────┘  └──────────────────┘
                    │               │
                    ▼               ▼
        ┌──────────────────┐  ┌──────────────────┐
        │ invoice.payment_ │  │ invoice.payment_ │
        │   succeeded      │  │     failed       │
        └──────────────────┘  └──────────────────┘
                    │               │
                    ▼               ▼
        ┌──────────────────┐  ┌──────────────────┐
        │ Update tenant    │  │ Update status   │
        │ expiry_date      │  │ to past_due     │
        │ Update general_  │  │ Try alternative │
        │ settings         │  │ payment method  │
        └──────────────────┘  └──────────────────┘
```

## Key Files

### Backend Controllers
1. **`app/Http/Controllers/SettingController.php`**
   - `listPaymentMethods()` - Lists all cards
   - `addPaymentMethod()` - Adds new card
   - `setDefaultPaymentMethod()` - Sets default card
   - `removePaymentMethod()` - Removes card

2. **`app/Http/Controllers/StripeSubscriptionController.php`**
   - `webhookHandler()` - Handles all Stripe webhooks
   - `handleInvoiceCreated()` - Ensures default PM before payment
   - `handlePaymentSucceeded()` - Updates tenant on successful renewal
   - `handlePaymentFailed()` - Handles failed payments and retries
   - `handleSubscriptionUpdate()` - Updates subscription and tenant

### Frontend
- **`resources/views/backend/setting/account_setting.blade.php`**
  - Stripe Elements integration
  - Card management UI
  - AJAX calls for all card operations

### Routes
- `GET /setting/payment-methods` - List cards
- `POST /setting/payment-methods/add` - Add card
- `POST /setting/payment-methods/set-default` - Set default
- `POST /setting/payment-methods/remove` - Remove card
- `POST /stripe/webhook` - Stripe webhook handler

## Important Notes

### Default Payment Method Priority
1. **Subscription Level**: `subscription.default_payment_method` (highest priority)
2. **Customer Level**: `customer.invoice_settings.default_payment_method` (fallback)
3. **First Available**: If neither set, uses first available payment method

### Auto-Renewal Requirements
- ✅ Subscription must have `default_payment_method` set
- ✅ Customer must have `invoice_settings.default_payment_method` set
- ✅ Payment method must be valid and chargeable
- ✅ Webhook endpoint must be configured in Stripe Dashboard

### Error Handling
- Payment failures are logged with full context
- Failed payments trigger alternative payment method retry (after 3 attempts)
- Tenant status updated to reflect subscription state
- Frontend shows appropriate error messages

## Testing Checklist

- [ ] Add multiple cards
- [ ] Set different card as default
- [ ] Remove non-default card
- [ ] Attempt to remove default card (should fail)
- [ ] Verify subscription auto-renews when period ends
- [ ] Verify tenant expiry_date updates on successful payment
- [ ] Verify alternative payment method retry on failure
- [ ] Verify webhook events are properly logged

## Future Enhancements

1. **Email Notifications**
   - Send email when payment fails
   - Send email when subscription renews
   - Send email when alternative payment method is used

2. **Payment Retry Logic**
   - Implement exponential backoff for retries
   - Notify user after each failed attempt
   - Grace period before subscription cancellation

3. **Card Validation**
   - Check card expiry before setting as default
   - Warn user if card expires soon
   - Auto-update default if card expires

4. **Analytics**
   - Track payment success/failure rates
   - Monitor subscription renewal patterns
   - Alert on unusual payment patterns

