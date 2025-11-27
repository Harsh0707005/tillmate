# Trial Days Configuration

## Environment Variable Setup

Add the following to your `.env` file:

```env
TRIAL_DAYS=7
```

This sets the default number of trial days for new users. If not set, it will fall back to `general_settings.free_trial_limit` or default to 7 days.

## How It Works

1. **New Tenant Creation**: When a new tenant is created with a package that has `is_free_trial = true`:
   - The system uses `TRIAL_DAYS` from `.env` (or falls back to `general_settings.free_trial_limit`)
   - Sets `expiry_date` on the tenant record in the landlord database
   - Calculates: `expiry_date = created_at + TRIAL_DAYS`

2. **Trial Display**: The dashboard shows remaining trial days based on:
   - Tenant's `expiry_date` from landlord database
   - Current date vs expiry date

3. **Trial Expiry**: When trial expires:
   - Middleware blocks access
   - Dashboard shows "Trial Expired" message

## Configuration Priority

1. `TRIAL_DAYS` from `.env` (highest priority)
2. `general_settings.free_trial_limit` from database
3. Default: 7 days (if neither is set)

## Example

```env
# Set trial to 14 days
TRIAL_DAYS=14
```

After updating `.env`, clear config cache:
```bash
php artisan config:clear
```

