# Domain Management System - Technical Overview

## 🏗️ Architecture Overview

Your application is a **multi-tenant SaaS system** using Laravel Tenancy package. Here's how domain management works:

### Core Concepts

1. **Central Domain**: The main domain (e.g., `tillmatepos.com`)
2. **Tenant Subdomains**: Each tenant gets a subdomain (e.g., `test.tillmatepos.com`)
3. **Custom Domains**: Tenants can add their own custom domains
4. **Database Isolation**: Each tenant has its own database

---

## 📁 Key Components

### 1. Environment Configuration (`.env`)

```bash
APP_URL=https://tillmatepos.com
CENTRAL_DOMAIN=tillmatepos.com
```

**Purpose**: 
- `APP_URL`: Base URL for the application
- `CENTRAL_DOMAIN`: Used for subdomain creation and routing

**Used By**:
- Route service provider
- Subdomain creation logic
- cPanel/Plesk API calls
- SSL certificate requests

### 2. Tenancy Configuration (`config/tenancy.php`)

```php
'central_domains' => [
    '127.0.0.1',
    'localhost',
    env('CENTRAL_DOMAIN')  // tillmatepos.com
]
```

**Purpose**: Defines which domains are considered "central" (landlord) vs tenant domains.

**How It Works**:
- Requests to `tillmatepos.com` → Landlord routes (`routes/web.php`)
- Requests to `test.tillmatepos.com` → Tenant routes (`routes/tenant.php`)

### 3. Database Structure

#### Landlord Database

**`domains` Table**:
```sql
CREATE TABLE domains (
    id INT PRIMARY KEY,
    domain VARCHAR(255) UNIQUE,  -- e.g., 'test.tillmatepos.com'
    tenant_id VARCHAR(255),      -- References tenants table
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**`tenants` Table**:
```sql
CREATE TABLE tenants (
    id VARCHAR(255) PRIMARY KEY,  -- e.g., 'test'
    data JSON,                    -- Tenant configuration
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Relationship**: One tenant can have multiple domains (subdomain + custom domains)

### 4. Route Service Provider (`app/Providers/RouteServiceProvider.php`)

**How It Works**:

```php
protected function mapWebRoutes()
{
    foreach ($this->centralDomains() as $domain) {
        Route::middleware('web')
            ->domain($domain)  // Only for tillmatepos.com
            ->group(base_path('routes/web.php'));
    }
}
```

**Flow**:
1. Request comes in: `https://tillmatepos.com/login`
2. Route service provider checks if domain is in `central_domains`
3. If yes → Load `routes/web.php` (landlord routes)
4. If no → Tenancy middleware handles it → Load `routes/tenant.php`

### 5. Tenancy Middleware

**Middleware Stack** (in order):
1. `PreventAccessFromCentralDomains` - Blocks tenant routes on central domain
2. `InitializeTenancyByDomain` - Identifies tenant by domain
3. Routes to tenant application

**How Tenant is Identified**:

```php
// Request: https://test.tillmatepos.com/login
// 1. Extract domain: test.tillmatepos.com
// 2. Query domains table: SELECT * FROM domains WHERE domain = 'test.tillmatepos.com'
// 3. Get tenant_id: 'test'
// 4. Load tenant database: [prefix]test[suffix]
// 5. Switch to tenant context
```

### 6. Subdomain Creation (`app/Traits/TenantInfo.php`)

**When a new tenant is created**:

```php
// 1. Create tenant record
$tenant = Tenant::create(['id' => 'test']);

// 2. Create domain record
$tenant->domains()->create([
    'domain' => 'test.' . env('CENTRAL_DOMAIN')
    // Results in: 'test.tillmatepos.com'
]);

// 3. Create subdomain in cPanel/Plesk (if enabled)
$this->addSubdomain($tenant);
```

**cPanel API Call**:
```php
$url = "https://" . env('CENTRAL_DOMAIN') . ":2083/json-api/cpanel?cpanel_jsonapi_func=addsubdomain&domain=test&rootdomain=" . env('CENTRAL_DOMAIN');
```

### 7. Domain Usage Throughout Application

#### A. Renewal Redirects (`app/Http/Middleware/Common.php`)

```php
if($todayDate > $expiry_date) {
    return redirect('https://'.env('CENTRAL_DOMAIN').'/contact-for-renewal?id='.$subdomain);
}
```

#### B. Installation URLs (`app/Http/Controllers/SettingController.php`)

```php
$installUrl = "https://" . $this->getTenantId() . '.' . env('CENTRAL_DOMAIN');
```

#### C. SSL Certificate Requests (`app/Console/Commands/RequestSubdomainSSL.php`)

```php
$domain = $subdomain . '.' . env('CENTRAL_DOMAIN');
```

#### D. Database Creation (`app/CustomMySQLDatabaseManager/CustomMySQLDatabaseManager.php`)

```php
$url = "https://" . env('CENTRAL_DOMAIN') . ":2083/execute/Mysql/create_database?name=" . $database;
```

---

## 🔄 Request Flow

### Landlord Request (Central Domain)

```
User Request: https://tillmatepos.com/login
    ↓
Route Service Provider
    ↓
Check: Is tillmatepos.com in central_domains? YES
    ↓
Load: routes/web.php
    ↓
Landlord Application (Admin Panel)
```

### Tenant Request (Subdomain)

```
User Request: https://test.tillmatepos.com/login
    ↓
Route Service Provider
    ↓
Check: Is test.tillmatepos.com in central_domains? NO
    ↓
Tenancy Middleware
    ↓
Query domains table: WHERE domain = 'test.tillmatepos.com'
    ↓
Get tenant_id: 'test'
    ↓
Switch to tenant database: [prefix]test[suffix]
    ↓
Load: routes/tenant.php
    ↓
Tenant Application (POS System)
```

---

## 🔐 Security & Isolation

### Database Isolation

Each tenant has a separate database:
- Database name: `[DB_PREFIX]test[DB_SUFFIX]`
- Example: `pos_test` or `tenant_test`

### File System Isolation

Tenant-specific storage:
- Storage path: `storage/app/tenant_[tenant_id]/`
- Each tenant's files are isolated

### Cache Isolation

Cache keys are prefixed with tenant ID:
- Key: `tenant_[tenant_id]:cache_key`
- Prevents cache collision between tenants

---

## 📊 Domain Management Operations

### Creating a New Tenant

1. **Create Tenant Record**
   ```php
   $tenant = Tenant::create(['id' => 'newclient']);
   ```

2. **Create Domain Record**
   ```php
   $tenant->domains()->create([
       'domain' => 'newclient.tillmatepos.com'
   ]);
   ```

3. **Create Subdomain in cPanel** (if enabled)
   ```php
   $this->addSubdomain($tenant);
   ```

4. **Create Tenant Database**
   ```php
   // Automatically handled by tenancy package
   ```

5. **Run Migrations**
   ```bash
   php artisan tenants:migrate --tenants=newclient
   ```

### Adding Custom Domain

```php
// In landlord admin panel
DB::table('domains')->insert([
    'domain' => 'customdomain.com',
    'tenant_id' => 'test',
    'created_at' => now(),
    'updated_at' => now()
]);
```

**Result**: Tenant can access via both:
- `test.tillmatepos.com`
- `customdomain.com`

### Deleting a Tenant

1. Delete domain records
2. Delete subdomain in cPanel
3. Delete tenant database
4. Delete tenant record

---

## 🌐 DNS Configuration

### Main Domain

```
A Record:
tillmatepos.com → [Server IP]

CNAME:
www.tillmatepos.com → tillmatepos.com
```

### Wildcard Subdomain (Required)

```
A Record:
*.tillmatepos.com → [Server IP]
```

**Why**: Allows automatic subdomain creation without manual DNS configuration for each tenant.

---

## 🔧 Configuration Files Summary

| File | Purpose | Key Settings |
|------|---------|--------------|
| `.env` | Environment variables | `CENTRAL_DOMAIN`, `APP_URL` |
| `config/tenancy.php` | Tenancy configuration | `central_domains` array |
| `app/Providers/RouteServiceProvider.php` | Route registration | Domain-based routing |
| `app/Traits/TenantInfo.php` | Tenant operations | Subdomain creation, deletion |
| `database/migrations/landlord/*_create_domains_table.php` | Database schema | Domains table structure |

---

## 🚨 Important Notes

1. **CENTRAL_DOMAIN is Critical**: Used in 10+ places throughout the codebase
2. **Database Updates Required**: When changing domain, update `domains` table
3. **DNS Propagation**: Can take 24-48 hours
4. **SSL Certificates**: Need to be reinstalled for new domain
5. **cPanel/Plesk**: Subdomains need to be recreated
6. **Cache**: Must be cleared after domain changes

---

## 🔍 Troubleshooting

### Issue: Tenant subdomain not working

**Check**:
1. DNS: `dig test.tillmatepos.com`
2. Database: `SELECT * FROM domains WHERE domain = 'test.tillmatepos.com'`
3. Web server: Virtual host configuration
4. cPanel: Subdomain exists

### Issue: Routes not loading

**Check**:
1. `CENTRAL_DOMAIN` in `.env`
2. `config('tenancy.central_domains')` includes domain
3. Cache cleared: `php artisan config:clear`

### Issue: Database connection errors

**Check**:
1. Tenant database exists
2. Database credentials correct
3. Tenant ID matches database name pattern

---

This system provides complete multi-tenancy with domain-based tenant identification, ensuring each tenant's data and configuration are completely isolated.

