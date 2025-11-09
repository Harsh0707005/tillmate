# Existing Domains Migration Analysis & Guide

## 📊 Current Database Analysis

### Database Status

**Landlord Database**: `tillmatepos_landlord`

**Current Domain Status:**
- ✅ **2 domains** already using new domain `usetillmate.com`:
  - `frnekjf1975.usetillmate.com` (tenant: frnekjf1975)
  - `vnrjk4114.usetillmate.com` (tenant: vnrjk4114)

- ⚠️ **4 domains** still using old domain `tillmatepos.com` (need migration):
  - `freshvalu.tillmatepos.com` → should become `freshvalu.usetillmate.com` (tenant: freshvalu)
  - `test.tillmatepos.com` → should become `test.usetillmate.com` (tenant: test)
  - `msdautoparts.tillmatepos.com` → should become `msdautoparts.usetillmate.com` (tenant: msdautoparts)
  - `needlez.tillmatepos.com` → should become `needlez.usetillmate.com` (tenant: needlez)

---

## 🎯 What Needs to Be Migrated

### 1. **Landlord Database - `domains` Table** (PRIMARY MIGRATION)

**Location**: `tillmatepos_landlord.domains`

**What to Update:**
- The `domain` column in the `domains` table contains the old domain references
- This is the **CRITICAL** table that controls tenant routing

**SQL Query to Update:**
```sql
USE tillmatepos_landlord;

-- Preview what will be changed (run this first!)
SELECT 
    id, 
    domain AS old_domain,
    CONCAT(SUBSTRING_INDEX(domain, '.', 1), '.usetillmate.com') AS new_domain,
    tenant_id
FROM domains 
WHERE domain LIKE '%tillmatepos.com';

-- Actual update (run after verifying preview)
UPDATE domains 
SET domain = REPLACE(domain, 'tillmatepos.com', 'usetillmate.com'),
    updated_at = NOW()
WHERE domain LIKE '%tillmatepos.com';

-- Verify the update
SELECT id, domain, tenant_id FROM domains WHERE domain LIKE '%usetillmate.com';
```

**Expected Results:**
- `freshvalu.tillmatepos.com` → `freshvalu.usetillmate.com`
- `test.tillmatepos.com` → `test.usetillmate.com`
- `msdautoparts.tillmatepos.com` → `msdautoparts.usetillmate.com`
- `needlez.tillmatepos.com` → `needlez.usetillmate.com`

---

### 2. **Tenant Databases** (NO ACTION NEEDED)

**Analysis Result**: ✅ Tenant databases do NOT store domain URLs directly.

**Why**: 
- Tenant databases use the `domains` table from the landlord database for routing
- The tenancy package looks up domains in the landlord database to determine which tenant database to use
- No URL fields found in tenant database tables that contain domain references

**Tenant Databases Found:**
- `tillmatepos_freshvalu` (for tenant: freshvalu)
- `tillmatepos_test` (for tenant: test)
- `tillmatepos_msdautoparts` (for tenant: msdautoparts)
- `tillmatepos_needlez` (for tenant: needlez)
- `tillmatepos_frnekjf1975` (already migrated)
- `tillmatepos_vnrjk4114` (already migrated)

**Conclusion**: No changes needed in tenant databases.

---

### 3. **Code Files** (PARTIALLY DONE)

**Status**: Some files already updated to `usetillmate.com`, but check for any remaining `tillmatepos.com` references.

**Files Already Using New Domain:**
- ✅ `resources/views/payment/powertranz.blade.php` - uses `usetillmate.com`
- ✅ `resources/views/landlord/page-details.blade.php` - uses `usetillmate.com`
- ✅ `resources/views/landlord/index.blade.php` - uses `usetillmate.com`
- ✅ `resources/views/landlord/blog-list.blade.php` - uses `usetillmate.com`
- ✅ `resources/views/landlord/blog-details.blade.php` - uses `usetillmate.com`
- ✅ `resources/views/backend/sale/pos.blade.php` - uses `usetillmate.com`
- ✅ `public/qr-cash.php` - uses `usetillmate.com`
- ✅ `test-powertranz.php` - uses `usetillmate.com`

**Files Using Dynamic `env('CENTRAL_DOMAIN')` (Auto-updated):**
- ✅ `app/Traits/TenantInfo.php`
- ✅ `app/Http/Middleware/Common.php`
- ✅ `app/Http/Controllers/SettingController.php`
- ✅ `app/CustomMySQLDatabaseManager/CustomMySQLDatabaseManager.php`
- ✅ `app/Console/Commands/RequestSubdomainSSL.php`
- ✅ `app/Http/Controllers/Payment/PaymentController.php`
- ✅ `app/Http/Controllers/TenantSubscriptionController.php`

**Action Required:**
```bash
# Search for any remaining old domain references
grep -r "tillmatepos.com" /home/tillmatepos/public_html --exclude-dir=vendor --exclude-dir=node_modules

# If found, manually replace them
# tillmatepos.com → usetillmate.com
```

---

## 🔄 Migration Steps

### Step 1: Backup (CRITICAL!)

```bash
# Backup landlord database
mysqldump -u [username] -p tillmatepos_landlord > landlord_backup_$(date +%Y%m%d_%H%M%S).sql

# Backup all tenant databases
mysqldump -u [username] -p tillmatepos_freshvalu > tenant_freshvalu_backup_$(date +%Y%m%d_%H%M%S).sql
mysqldump -u [username] -p tillmatepos_test > tenant_test_backup_$(date +%Y%m%d_%H%M%S).sql
mysqldump -u [username] -p tillmatepos_msdautoparts > tenant_msdautoparts_backup_$(date +%Y%m%d_%H%M%S).sql
mysqldump -u [username] -p tillmatepos_needlez > tenant_needlez_backup_$(date +%Y%m%d_%H%M%S).sql
```

### Step 2: Verify Environment Configuration

```bash
# Check .env file
grep CENTRAL_DOMAIN /home/tillmatepos/public_html/.env

# Should show:
# CENTRAL_DOMAIN=usetillmate.com
# APP_URL=https://usetillmate.com
```

### Step 3: Update Domains Table

```sql
-- Connect to landlord database
USE tillmatepos_landlord;

-- STEP 3a: Preview changes (SAFE - read-only)
SELECT 
    id, 
    domain AS current_domain,
    REPLACE(domain, 'tillmatepos.com', 'usetillmate.com') AS new_domain,
    tenant_id,
    created_at
FROM domains 
WHERE domain LIKE '%tillmatepos.com';

-- STEP 3b: Verify you see exactly 4 rows:
-- - freshvalu.tillmatepos.com
-- - test.tillmatepos.com
-- - msdautoparts.tillmatepos.com
-- - needlez.tillmatepos.com

-- STEP 3c: Perform the update
UPDATE domains 
SET domain = REPLACE(domain, 'tillmatepos.com', 'usetillmate.com'),
    updated_at = NOW()
WHERE domain LIKE '%tillmatepos.com';

-- STEP 3d: Verify the update
SELECT id, domain, tenant_id, updated_at 
FROM domains 
WHERE domain LIKE '%usetillmate.com'
ORDER BY id;

-- Should now show 6 rows total (2 existing + 4 migrated)
```

### Step 4: Clear Application Cache

```bash
cd /home/tillmatepos/public_html

php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Rebuild cache
php artisan config:cache
php artisan route:cache
```

### Step 5: Verify DNS & Subdomains

**Check DNS Records:**
```bash
# Main domain
dig usetillmate.com

# Wildcard subdomain
dig *.usetillmate.com

# Test specific subdomains
dig freshvalu.usetillmate.com
dig test.usetillmate.com
dig msdautoparts.usetillmate.com
dig needlez.usetillmate.com
```

**cPanel/Plesk Subdomains:**
- The application should automatically create subdomains when tenants access their accounts
- OR manually create in cPanel/Plesk:
  - `freshvalu.usetillmate.com`
  - `test.usetillmate.com`
  - `msdautoparts.usetillmate.com`
  - `needlez.usetillmate.com`

### Step 6: Test Each Tenant

```bash
# Test each migrated tenant
curl -I https://freshvalu.usetillmate.com
curl -I https://test.usetillmate.com
curl -I https://msdautoparts.usetillmate.com
curl -I https://needlez.usetillmate.com

# Check SSL certificates
openssl s_client -connect freshvalu.usetillmate.com:443 -servername freshvalu.usetillmate.com
```

---

## 📋 Migration Checklist

- [ ] **Backup landlord database**
- [ ] **Backup all tenant databases**
- [ ] **Verify `.env` has `CENTRAL_DOMAIN=usetillmate.com`**
- [ ] **Preview domain changes in SQL (Step 3a)**
- [ ] **Update `domains` table (Step 3c)**
- [ ] **Verify all 6 domains now use `usetillmate.com`**
- [ ] **Clear application cache**
- [ ] **Verify DNS records are correct**
- [ ] **Create/recreate subdomains in cPanel/Plesk**
- [ ] **Install SSL certificates for migrated subdomains**
- [ ] **Test each tenant subdomain**
- [ ] **Test tenant login and functionality**
- [ ] **Check application logs for errors**

---

## 🔍 Verification Queries

### Check Domain Migration Status

```sql
USE tillmatepos_landlord;

-- Count old vs new domains
SELECT 
    'Old Domain (tillmatepos.com)' AS status,
    COUNT(*) AS count
FROM domains 
WHERE domain LIKE '%tillmatepos.com'
UNION ALL
SELECT 
    'New Domain (usetillmate.com)' AS status,
    COUNT(*) AS count
FROM domains 
WHERE domain LIKE '%usetillmate.com';

-- List all domains
SELECT id, domain, tenant_id, created_at, updated_at 
FROM domains 
ORDER BY domain;
```

### Expected Final Result

After migration, you should have **6 domains** total, all using `usetillmate.com`:
1. `freshvalu.usetillmate.com`
2. `frnekjf1975.usetillmate.com` (already migrated)
3. `msdautoparts.usetillmate.com`
4. `needlez.usetillmate.com`
5. `test.usetillmate.com`
6. `vnrjk4114.usetillmate.com` (already migrated)

---

## ⚠️ Important Notes

1. **No Tenant Database Changes Needed**: Tenant databases don't store domain URLs, so no changes required there.

2. **Subdomain Recreation**: After updating the `domains` table, you may need to recreate subdomains in cPanel/Plesk, OR the application will auto-create them when tenants access their accounts.

3. **SSL Certificates**: Each migrated subdomain will need SSL certificates. Consider using:
   - Wildcard SSL: `*.usetillmate.com` (covers all subdomains)
   - OR AutoSSL in cPanel (auto-provisions SSL)

4. **DNS Propagation**: DNS changes can take 24-48 hours to propagate globally.

5. **Testing**: Test each tenant thoroughly after migration to ensure:
   - Login works
   - POS system functions
   - Payment processing works
   - All features accessible

---

## 🆘 Rollback Plan

If something goes wrong:

```sql
-- Rollback domains table
USE tillmatepos_landlord;

UPDATE domains 
SET domain = REPLACE(domain, 'usetillmate.com', 'tillmatepos.com'),
    updated_at = NOW()
WHERE domain LIKE '%usetillmate.com' 
  AND domain NOT IN ('frnekjf1975.usetillmate.com', 'vnrjk4114.usetillmate.com');

-- Restore from backup if needed
mysql -u [username] -p tillmatepos_landlord < landlord_backup_[timestamp].sql
```

---

## 📝 Summary

**What to Migrate:**
- ✅ **1 table**: `tillmatepos_landlord.domains` (4 rows to update)
- ❌ **0 tenant databases**: No URL storage in tenant databases
- ⚠️ **Code files**: Check for any remaining `tillmatepos.com` hardcoded references

**Migration Complexity**: **LOW** - Only one table needs updating!

**Estimated Time**: 15-30 minutes (excluding DNS propagation and SSL setup)

---

**Last Updated**: Based on database analysis on $(date)
**Database Analyzed**: tillmatepos_landlord
**Domains to Migrate**: 4
**Domains Already Migrated**: 2

