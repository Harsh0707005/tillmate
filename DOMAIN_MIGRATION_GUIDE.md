# Domain Migration Guide: tillmatepos.com → usetillmatepos.com

## 📋 Overview

This guide will help you migrate your main domain from `tillmatepos.com` to `usetillmatepos.com` in your multi-tenant SaaS application.

## 🔍 Pre-Migration Analysis

### Current Domain Configuration

The application uses:
- **CENTRAL_DOMAIN** environment variable for the main domain
- **Multi-tenant architecture** with subdomains (e.g., `test.tillmatepos.com`)
- **Database-driven domain management** via `domains` table
- **cPanel/Plesk integration** for subdomain management
- **SSL certificate management** for subdomains

### Key Files & Locations

1. **Environment Configuration**: `.env` file
2. **Tenancy Config**: `config/tenancy.php`
3. **Route Service Provider**: `app/Providers/RouteServiceProvider.php`
4. **Database**: `domains` table in landlord database
5. **Views**: Hardcoded domain references in Blade templates
6. **Traits**: `app/Traits/TenantInfo.php` (subdomain management)

---

## 🚀 Migration Steps

### Step 1: Backup Everything

```bash
# 1. Backup database
mysqldump -u [username] -p [landlord_database] > landlord_backup_$(date +%Y%m%d).sql
mysqldump -u [username] -p [all_tenant_databases] > tenants_backup_$(date +%Y%m%d).sql

# 2. Backup .env file
cp .env .env.backup_$(date +%Y%m%d)

# 3. Backup application files
tar -czf app_backup_$(date +%Y%m%d).tar.gz /home/tillmatepos/public_html
```

### Step 2: Update Environment Variables

Edit your `.env` file:

```bash
# OLD
APP_URL=https://tillmatepos.com
CENTRAL_DOMAIN=tillmatepos.com

# NEW
APP_URL=https://usetillmatepos.com
CENTRAL_DOMAIN=usetillmatepos.com
```

**Important**: The `CENTRAL_DOMAIN` variable is used throughout the application for:
- Subdomain creation
- cPanel/Plesk API calls
- SSL certificate requests
- Route registration
- Renewal redirects

### Step 3: Update Database - Domains Table

You need to update all domain entries in the `domains` table:

```sql
-- Connect to your landlord database
USE [your_landlord_database_name];

-- View current domains
SELECT * FROM domains;

-- Update all subdomains from old to new domain
UPDATE domains 
SET domain = REPLACE(domain, 'tillmatepos.com', 'usetillmatepos.com')
WHERE domain LIKE '%tillmatepos.com';

-- Verify the update
SELECT * FROM domains;
```

**Example transformation:**
- `test.tillmatepos.com` → `test.usetillmatepos.com`
- `client1.tillmatepos.com` → `client1.usetillmatepos.com`

### Step 4: Update Hardcoded Domain References

#### 4.1 Update Views

Search and replace in these files:

```bash
# Files with hardcoded domain references:
- resources/views/backend/sale/pos.blade.php
- resources/views/landlord/index.blade.php
- resources/views/payment/powertranz.blade.php
- resources/views/landlord/blog-list.blade.php
- resources/views/landlord/page-details.blade.php
- resources/views/landlord/blog-details.blade.php
- public/qr-cash.php
- test-powertranz.php
```

**Manual Search & Replace:**
```bash
# Find all occurrences
grep -r "tillmatepos.com" /home/tillmatepos/public_html

# Replace in each file (use your preferred editor)
# tillmatepos.com → usetillmatepos.com
```

#### 4.2 Update Code References

The following files use `env('CENTRAL_DOMAIN')` and will automatically use the new domain after updating `.env`:

✅ **Already Dynamic** (no changes needed):
- `app/Traits/TenantInfo.php` - Uses `env('CENTRAL_DOMAIN')`
- `app/Http/Middleware/Common.php` - Uses `env('CENTRAL_DOMAIN')`
- `app/Http/Controllers/SettingController.php` - Uses `env('CENTRAL_DOMAIN')`
- `app/CustomMySQLDatabaseManager/CustomMySQLDatabaseManager.php` - Uses `env('CENTRAL_DOMAIN')`
- `app/Console/Commands/RequestSubdomainSSL.php` - Uses `env('CENTRAL_DOMAIN')`

### Step 5: DNS Configuration

#### 5.1 Main Domain DNS

Point `usetillmatepos.com` to your server:

```
A Record:
usetillmatepos.com → [Your Server IP]

CNAME (if using www):
www.usetillmatepos.com → usetillmatepos.com
```

#### 5.2 Wildcard Subdomain DNS

For automatic subdomain creation, add:

```
A Record:
*.usetillmatepos.com → [Your Server IP]
```

**Important**: Wait for DNS propagation (can take 24-48 hours). Verify with:
```bash
dig usetillmatepos.com
dig test.usetillmatepos.com
```

### Step 6: Server Configuration (cPanel/Plesk)

#### 6.1 cPanel Configuration

1. **Add the new domain in cPanel:**
   - Go to cPanel → Domains → Addon Domains
   - Add `usetillmatepos.com`
   - Point to the same document root as `tillmatepos.com`

2. **Update Subdomains:**
   - The application will automatically create subdomains via API
   - Existing subdomains need to be recreated or migrated

3. **SSL Certificates:**
   - Install SSL for `usetillmatepos.com` (Let's Encrypt recommended)
   - Wildcard SSL for `*.usetillmatepos.com` (if available)

#### 6.2 Plesk Configuration

1. **Add Domain:**
   - Go to Plesk → Domains → Add Domain
   - Add `usetillmatepos.com`

2. **SSL:**
   - Install SSL certificate for the new domain
   - Configure wildcard SSL if needed

### Step 7: Web Server Configuration

#### 7.1 Apache Virtual Host

If using Apache, update your virtual host:

```apache
<VirtualHost *:80>
    ServerName usetillmatepos.com
    ServerAlias *.usetillmatepos.com
    DocumentRoot /home/tillmatepos/public_html/public
    
    <Directory /home/tillmatepos/public_html/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>

<VirtualHost *:443>
    ServerName usetillmatepos.com
    ServerAlias *.usetillmatepos.com
    DocumentRoot /home/tillmatepos/public_html/public
    
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    
    <Directory /home/tillmatepos/public_html/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### 7.2 Nginx Configuration

If using Nginx:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name usetillmatepos.com *.usetillmatepos.com;
    
    root /home/tillmatepos/public_html/public;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name usetillmatepos.com *.usetillmatepos.com;
    
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    
    root /home/tillmatepos/public_html/public;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Step 8: Clear Application Cache

```bash
cd /home/tillmatepos/public_html

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Rebuild config cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 9: Update Tenant Subdomains

For existing tenants, you have two options:

#### Option A: Automatic Migration (Recommended)

Create a migration script to update all tenant subdomains:

```php
<?php
// Create: database/migrations/landlord/update_domains_migration.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateDomainsMigration extends Migration
{
    public function up()
    {
        DB::table('domains')
            ->where('domain', 'LIKE', '%.tillmatepos.com')
            ->update([
                'domain' => DB::raw("REPLACE(domain, 'tillmatepos.com', 'usetillmatepos.com')")
            ]);
    }
    
    public function down()
    {
        DB::table('domains')
            ->where('domain', 'LIKE', '%.usetillmatepos.com')
            ->update([
                'domain' => DB::raw("REPLACE(domain, 'usetillmatepos.com', 'tillmatepos.com')")
            ]);
    }
}
```

#### Option B: Manual Update via Database

```sql
UPDATE domains 
SET domain = REPLACE(domain, 'tillmatepos.com', 'usetillmatepos.com')
WHERE domain LIKE '%tillmatepos.com';
```

### Step 10: Recreate Subdomains in cPanel/Plesk

**Important**: Existing subdomains need to be recreated for the new domain.

#### For cPanel:

The application will automatically create subdomains when tenants access their accounts, OR you can manually recreate them:

1. Go to cPanel → Subdomains
2. For each tenant, create: `[tenant_id].usetillmatepos.com`
3. Point to the same document root

#### For Plesk:

Similar process - recreate subdomains via Plesk interface or API.

### Step 11: SSL Certificates

#### 11.1 Main Domain SSL

Install SSL for `usetillmatepos.com`:
- Use Let's Encrypt (free)
- Or your existing SSL provider

#### 11.2 Wildcard SSL (Recommended)

For automatic SSL for subdomains:
- Install wildcard SSL: `*.usetillmatepos.com`
- Update SSL configuration in cPanel/Plesk

#### 11.3 AutoSSL Configuration

If using AutoSSL:
- Ensure AutoSSL is enabled in cPanel
- The system will automatically provision SSL for new subdomains
- Existing subdomains may need manual SSL installation

### Step 12: Testing

#### 12.1 Test Main Domain

```bash
# Test main domain
curl -I https://usetillmatepos.com
curl -I https://usetillmatepos.com/login

# Check SSL
openssl s_client -connect usetillmatepos.com:443
```

#### 12.2 Test Tenant Subdomains

```bash
# Test a tenant subdomain
curl -I https://test.usetillmatepos.com
curl -I https://test.usetillmatepos.com/login

# Verify database connection
# Login to tenant and verify functionality
```

#### 12.3 Test Application Features

1. ✅ Main domain login
2. ✅ Tenant subdomain access
3. ✅ New tenant creation (creates subdomain with new domain)
4. ✅ SSL certificates working
5. ✅ cPanel/Plesk API calls working
6. ✅ Email notifications (if using domain in emails)

### Step 13: Update External Services

If you use external services that reference your domain:

1. **Email Services**: Update SPF, DKIM, DMARC records
2. **CDN**: Update CDN configuration (CloudFlare, etc.)
3. **Analytics**: Update Google Analytics, etc.
4. **Payment Gateways**: Update callback URLs if needed
5. **Third-party APIs**: Update webhook URLs

### Step 14: Monitor & Verify

#### 14.1 Check Logs

```bash
# Application logs
tail -f storage/logs/laravel.log

# Web server logs
tail -f /var/log/apache2/error.log  # Apache
tail -f /var/log/nginx/error.log    # Nginx
```

#### 14.2 Database Verification

```sql
-- Check all domains are updated
SELECT * FROM domains WHERE domain LIKE '%tillmatepos.com';
-- Should return 0 rows

-- Verify new domains
SELECT * FROM domains WHERE domain LIKE '%usetillmatepos.com';
```

### Step 15: Rollback Plan (If Needed)

If something goes wrong:

```bash
# 1. Restore .env
cp .env.backup_[date] .env

# 2. Restore database
mysql -u [username] -p [database] < landlord_backup_[date].sql

# 3. Clear cache
php artisan config:clear
php artisan cache:clear

# 4. Revert DNS (if needed)
```

---

## 📝 Checklist

- [ ] Backup database and files
- [ ] Update `.env` file (APP_URL, CENTRAL_DOMAIN)
- [ ] Update `domains` table in database
- [ ] Update hardcoded domain references in views
- [ ] Configure DNS (A record, wildcard)
- [ ] Update web server configuration
- [ ] Install SSL certificates
- [ ] Recreate subdomains in cPanel/Plesk
- [ ] Clear application cache
- [ ] Test main domain
- [ ] Test tenant subdomains
- [ ] Test new tenant creation
- [ ] Update external services
- [ ] Monitor logs and errors
- [ ] Verify all functionality

---

## 🔧 Quick Reference Commands

```bash
# Find all domain references
grep -r "tillmatepos.com" /home/tillmatepos/public_html

# Update database domains
mysql -u [user] -p [database] -e "UPDATE domains SET domain = REPLACE(domain, 'tillmatepos.com', 'usetillmatepos.com') WHERE domain LIKE '%tillmatepos.com';"

# Clear all caches
php artisan config:clear && php artisan cache:clear && php artisan route:clear && php artisan view:clear

# Test DNS
dig usetillmatepos.com
dig test.usetillmatepos.com

# Test SSL
openssl s_client -connect usetillmatepos.com:443 -servername usetillmatepos.com
```

---

## ⚠️ Important Notes

1. **DNS Propagation**: Can take 24-48 hours globally
2. **SSL Certificates**: May need time to propagate
3. **Existing Tenants**: May need to update their bookmarks/links
4. **Email Deliverability**: Update SPF/DKIM records for new domain
5. **Search Engines**: Submit new domain to Google Search Console
6. **Old Domain**: Consider 301 redirects from old to new domain

---

## 🆘 Troubleshooting

### Issue: Subdomains not working
**Solution**: Verify DNS wildcard record and web server configuration

### Issue: SSL certificate errors
**Solution**: Reinstall SSL certificates for new domain

### Issue: Database connection errors
**Solution**: Verify database credentials and connection strings

### Issue: cPanel API errors
**Solution**: Verify CPANEL_USER_NAME and CPANEL_API_KEY in .env

---

## 📞 Support

If you encounter issues during migration:
1. Check application logs: `storage/logs/laravel.log`
2. Check web server logs
3. Verify DNS propagation: https://dnschecker.org
4. Test SSL: https://www.ssllabs.com/ssltest/

---

**Migration Date**: _______________
**Completed By**: _______________
**Verified By**: _______________

