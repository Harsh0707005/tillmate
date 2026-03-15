# Trial & Subscription System - Verification Checklist

## Quick Verification Steps

### ✅ Step 1: Check Controller Changes
```bash
grep -A 5 "isOnTrial = false" app/Http/Controllers/SettingController.php
```
**Expected:** Should see trial detection logic around line 845

---

### ✅ Step 2: Check View Has Trial Banner
```bash
grep -n "You are on a free trial" resources/views/backend/setting/account_setting.blade.php
```
**Expected:** Should find the trial warning banner

---

### ✅ Step 3: Check Plan Selection UI
```bash
grep -n "Upgrade to a Paid Plan" resources/views/backend/setting/account_setting.blade.php
```
**Expected:** Should find the upgrade section

---

### ✅ Step 4: Check JavaScript Functions
```bash
grep -n "function selectPlan" resources/views/backend/setting/account_setting.blade.php
```
**Expected:** Should find the selectPlan function

---

### ✅ Step 5: Verify Middleware Still Works
```bash
grep -A 10 "Check tenant expiry date" app/Http/Middleware/Common.php
```
**Expected:** Should see trial expiry blocking logic

---

## Visual Verification (In Browser)

### As Trial User:

1. **Navigate to:** Settings → Subscriptions tab

2. **Should See:**
   - [ ] Yellow/orange warning banner at top
   - [ ] "You're on a free trial (X days remaining)" text
   - [ ] Trial expiry date shown
   - [ ] Subscription Type shows "Free Trial" in orange
   - [ ] Monthly Fee shows "Free" in green
   - [ ] Yearly Fee shows "Free" in green
   - [ ] Label says "Trial Ends" not "Subscription Ends"
   - [ ] "Upgrade to a Paid Plan" section visible
   - [ ] List of available packages displayed
   - [ ] Each package has "Select Plan" button
   - [ ] Plan features shown (locations, products, users)
   - [ ] Pricing shown (monthly and yearly)

3. **Click "Select Plan" Button:**
   - [ ] If no payment method: Should prompt to add card
   - [ ] If card exists: Should prompt for billing cycle
   - [ ] After selecting cycle: Should show confirmation
   - [ ] Should see alert with package details

### As Subscribed User:

1. **Navigate to:** Settings → Subscriptions tab

2. **Should See:**
   - [ ] NO yellow trial banner
   - [ ] Subscription Type shows "Monthly" or "Yearly"
   - [ ] Monthly Fee shows actual amount (e.g., "$49.00")
   - [ ] Yearly Fee shows actual amount (e.g., "$490.00")
   - [ ] Label says "Subscription Ends"
   - [ ] NO "Upgrade to a Paid Plan" section
   - [ ] Payment Methods section visible
   - [ ] Can add/remove cards
   - [ ] Danger Zone section visible

### As Expired Trial User:

1. **Set expiry to past date:**
   ```sql
   UPDATE saleprosaas_landlord.tenants
   SET expiry_date = '2025-01-01'
   WHERE id = 'your-tenant-id';
   ```

2. **Try to access platform:**
   - [ ] Should be logged out immediately
   - [ ] Should redirect to renewal page
   - [ ] Cannot access any platform pages
   - [ ] Login redirects to renewal page

---

## File Integrity Check

Run these commands to verify all files are correctly modified:

```bash
# 1. Check backup was created
ls -la resources/views/backend/setting/account_setting.blade.php.backup_*

# 2. Count lines in view file (should be ~2600+)
wc -l resources/views/backend/setting/account_setting.blade.php

# 3. Verify no syntax errors in view
php artisan view:clear
php artisan view:cache

# 4. Check controller syntax
php -l app/Http/Controllers/SettingController.php

# 5. Check middleware syntax
php -l app/Http/Middleware/Common.php
```

All commands should complete without errors.

---

## Database Verification

```sql
-- 1. Check tenants have expiry dates
SELECT id, expiry_date, stripe_subscription_id, stripe_status, package_id
FROM saleprosaas_landlord.tenants
LIMIT 5;

-- 2. Check packages configured
SELECT id, name, is_free_trial, trial_days, monthly_fee, yearly_fee
FROM saleprosaas_landlord.packages
WHERE is_active = 1;

-- 3. Find trial users
SELECT t.id, t.expiry_date, p.name as package_name, p.is_free_trial
FROM saleprosaas_landlord.tenants t
JOIN saleprosaas_landlord.packages p ON t.package_id = p.id
WHERE p.is_free_trial = 1;

-- 4. Find subscribed users
SELECT id, expiry_date, stripe_subscription_id, stripe_status
FROM saleprosaas_landlord.tenants
WHERE stripe_subscription_id IS NOT NULL
AND stripe_status IN ('active', 'trialing');
```

---

## Error Checking

Check Laravel logs for any errors:

```bash
# Check for recent errors
tail -n 100 storage/logs/laravel.log | grep -i error

# Check for trial-related logs
tail -n 100 storage/logs/laravel.log | grep -i "trial\|subscription"
```

Should see no errors related to trial or subscription functionality.

---

## Browser Console Check

1. Open browser DevTools (F12)
2. Go to Settings → Subscriptions tab
3. Check Console tab for errors
4. **Should see:**
   - No JavaScript errors
   - `loadSubscriptionData()` function executed
   - Package data loaded successfully

---

## Final Checklist

Before marking as complete, verify:

- [ ] SettingController passes `$isOnTrial`, `$trialDaysRemaining`, `$availablePackages`
- [ ] View displays trial banner when `$isOnTrial = true`
- [ ] View shows "Free Trial" in Subscription Type card
- [ ] View shows "Free" for fees when on trial
- [ ] View shows upgrade section only for trial users
- [ ] JavaScript `selectPlan()` function exists and works
- [ ] Middleware blocks access when trial expired
- [ ] No JavaScript errors in browser console
- [ ] No PHP errors in Laravel log
- [ ] Backup file exists
- [ ] All changes applied successfully

---

## Rollback Instructions (If Needed)

If something goes wrong, restore the backup:

```bash
# Restore view file
cp resources/views/backend/setting/account_setting.blade.php.backup_20251229_145521 resources/views/backend/setting/account_setting.blade.php

# Restore controller (if needed)
git checkout app/Http/Controllers/SettingController.php

# Clear caches
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

---

## Success Criteria

✅ **System is working correctly if:**

1. Trial users see warning banner with days remaining
2. Trial users see "Free Trial" status and "Free" fees
3. Trial users see upgrade section with available plans
4. Clicking "Select Plan" triggers proper flow
5. Expired trial users are blocked from platform
6. Subscribed users see correct subscription info
7. Subscribed users DON'T see upgrade section
8. No errors in logs or browser console

---

**Status:** Ready for Testing
**Next Step:** Test in browser following "Visual Verification" section above
