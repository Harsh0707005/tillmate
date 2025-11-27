# How to Check if a User is on Trial

## Overview
This document explains how to check if a tenant/user is currently on a trial subscription.

## Database Fields
The tenant record in the `tenants` table (landlord database) has these Stripe-related fields:
- `stripe_customer_id` - Stripe customer ID
- `stripe_subscription_id` - Stripe subscription ID  
- `stripe_status` - Current subscription status (e.g., "trialing", "active", "canceled")

## How to Check Trial Status

### Method 1: Check Database Status
```php
use App\Models\landlord\Tenant as LandlordTenant;

// Get current tenant
$tenant = tenant(); // or LandlordTenant::find($tenantId);

if ($tenant && $tenant->stripe_status === 'trialing') {
    // User is on trial
}
```

### Method 2: Check Stripe Directly (More Accurate)
```php
use App\Models\landlord\Tenant as LandlordTenant;
use Carbon\Carbon;

$tenant = tenant();

if ($tenant && !empty($tenant->stripe_subscription_id)) {
    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
    $subscription = \Stripe\Subscription::retrieve($tenant->stripe_subscription_id);
    
    if ($subscription->status === 'trialing' && isset($subscription->trial_end)) {
        $trialEndDate = Carbon::createFromTimestamp($subscription->trial_end);
        $now = Carbon::now();
        
        if ($trialEndDate->isFuture()) {
            $daysRemaining = $now->diffInDays($trialEndDate, false);
            // User is on trial with $daysRemaining days left
        }
    }
}
```

## Debugging

### Check Laravel Logs
The code logs trial check information. Check `storage/logs/laravel.log` for:
- "Trial check" - Shows tenant ID, stripe_status, and subscription_id
- "Trial found" - Shows when a trial is detected with days remaining
- "Failed to fetch trial information from Stripe" - Shows errors

### View Debug Info on Dashboard
When `APP_DEBUG=true` in your `.env` file, a debug box appears on the dashboard showing:
- `isOnTrial` - Whether trial was detected
- `trialDaysRemaining` - Days left in trial
- `Tenant ID` - Current tenant ID
- `Stripe Status` - Current status from database
- `Stripe Subscription ID` - Subscription ID

## Common Issues

### 1. Banner Not Showing
**Possible causes:**
- Tenant doesn't have `stripe_subscription_id` set
- `stripe_status` is not "trialing"
- Trial has already ended
- Stripe API key not configured

**Solution:**
- Check Laravel logs for errors
- Verify tenant has Stripe subscription
- Check Stripe dashboard for subscription status
- Ensure `STRIPE_SECRET_KEY` is set in `.env`

### 2. Wrong Tenant Data
**Possible causes:**
- `tenant()` helper not working in tenant context
- Tenant ID mismatch

**Solution:**
- The code now tries multiple methods to get tenant:
  1. Uses `tenant()` helper
  2. Falls back to extracting from subdomain
  3. Fetches from landlord database using connection

### 3. Stripe API Errors
**Possible causes:**
- Invalid API key
- Subscription ID doesn't exist
- Network issues

**Solution:**
- Check `storage/logs/laravel.log` for specific error messages
- Verify Stripe API keys in `.env`
- Check Stripe dashboard to confirm subscription exists

## SQL Queries to Check Trial Status

### Check tenant Stripe status:
```sql
SELECT id, stripe_status, stripe_subscription_id, stripe_customer_id 
FROM tenants 
WHERE id = 'your-tenant-id';
```

### Find all tenants on trial:
```sql
SELECT id, stripe_status, stripe_subscription_id 
FROM tenants 
WHERE stripe_status = 'trialing';
```

## Testing

To test if a user is on trial:

1. **Check database:**
   ```sql
   UPDATE tenants 
   SET stripe_status = 'trialing', 
       stripe_subscription_id = 'sub_test123' 
   WHERE id = 'your-tenant-id';
   ```

2. **Or create a test subscription in Stripe:**
   - Go to Stripe Dashboard
   - Create a subscription with trial period
   - Update tenant record with subscription ID

3. **Refresh dashboard** - The banner should appear if trial is active

## Notes

- The trial banner only shows when:
  - `isOnTrial` is `true`
  - `trialDaysRemaining` is not null and > 0
  - Trial end date is in the future

- The code automatically syncs Stripe status with database when checking

- Debug mode must be enabled (`APP_DEBUG=true`) to see debug info on dashboard

