# SSL Configuration Guide for Subdomain Creation

## 🔧 Environment Configuration

Add these variables to your `.env` file:

```bash
# SSL Configuration
AUTOSSL_ENABLED=true           # Enable automatic SSL provisioning
APP_ENV=production             # Set to production for SSL verification

# Optional: Admin notifications
ADMIN_EMAIL=admin@yourdomain.com
```

## 🛠️ SSL Solutions

### Option 1: AutoSSL (Recommended)

**Prerequisites:**
1. Your cPanel hosting must support AutoSSL (Let's Encrypt)
2. AutoSSL must be enabled at the account level
3. Your domain must have proper DNS resolution

**How it works:**
- When a subdomain is created, the system automatically requests an SSL certificate
- AutoSSL provisions Let's Encrypt certificates automatically
- SSL verification job checks if certificate was issued successfully

### Option 2: Wildcard SSL Certificate

If you have a wildcard SSL certificate for `*.yourdomain.com`, you can:

1. **Install the wildcard certificate** in your cPanel SSL/TLS section
2. **Set WILDCARD_SUBDOMAIN=true** in your `.env` file
3. **Configure DNS wildcard** pointing `*.yourdomain.com` to your server

```bash
# Use wildcard DNS instead of physical subdomains
WILDCARD_SUBDOMAIN=true
```

### Option 3: Manual SSL Management

For hosting providers without AutoSSL support, you can create a manual SSL management system:

```php
// Add to TenantInfo.php for manual SSL providers
public function requestManualSSL($subdomain)
{
    $domain = $subdomain . '.' . env('CENTRAL_DOMAIN');
    
    // Example: CloudFlare API integration
    if (env('SSL_PROVIDER') === 'cloudflare') {
        $this->requestCloudflareSSL($domain);
    }
    
    // Example: Custom Let's Encrypt via Certbot
    if (env('SSL_PROVIDER') === 'certbot') {
        $this->requestCertbotSSL($domain);
    }
}
```

## 🔍 Troubleshooting SSL Issues

### Check SSL Status

Create an artisan command to check SSL status:

```php
// php artisan ssl:check subdomain
public function checkSubdomainSSL($subdomain)
{
    $domain = $subdomain . '.' . env('CENTRAL_DOMAIN');
    
    // Test HTTPS connection
    $context = stream_context_create([
        "ssl" => ["verify_peer" => true],
        "http" => ["timeout" => 10]
    ]);
    
    $response = @file_get_contents("https://{$domain}", false, $context);
    
    if ($response !== false) {
        echo "✅ SSL is working for {$domain}\n";
    } else {
        echo "❌ SSL is not working for {$domain}\n";
    }
}
```

### Common Issues & Solutions

1. **"SSL not provisioned after subdomain creation"**
   - Wait 5-15 minutes for AutoSSL to complete
   - Check DNS resolution: `nslookup subdomain.yourdomain.com`
   - Verify AutoSSL is enabled in cPanel

2. **"Certificate mismatch errors"**
   - Ensure wildcard certificate covers all subdomains
   - Check certificate SAN (Subject Alternative Names)

3. **"AutoSSL failed"**
   - Check domain validation requirements
   - Ensure port 80 is accessible for HTTP validation
   - Review AutoSSL logs in cPanel

## 🚀 Advanced Configuration

### CloudFlare Integration

For CloudFlare users, you can automate SSL via their API:

```php
public function requestCloudflareSSL($domain)
{
    $url = "https://api.cloudflare.com/client/v4/zones/{zone_id}/ssl/certificate_packs";
    
    $data = [
        'type' => 'advanced',
        'hosts' => [$domain],
        'validation_method' => 'http',
        'validity_days' => 90,
        'certificate_authority' => 'lets_encrypt'
    ];
    
    // Send API request to CloudFlare
    // Implementation details...
}
```

### Let's Encrypt via Certbot

For VPS/Dedicated servers with Certbot:

```bash
# Install certificate for new subdomain
certbot certonly --webroot -w /path/to/webroot -d subdomain.yourdomain.com
```

## 📊 Monitoring & Alerts

Set up monitoring to alert when SSL certificates are about to expire:

```php
// Scheduled job to check SSL expiry
public function checkSSLExpiry()
{
    $tenants = Tenant::all();
    
    foreach ($tenants as $tenant) {
        $domain = $tenant->id . '.' . env('CENTRAL_DOMAIN');
        $expiryDate = $this->getSSLExpiryDate($domain);
        
        if ($expiryDate && $expiryDate < now()->addDays(30)) {
            // Send expiry warning
            Mail::to($tenant->email)->send(new SSLExpiryWarning($domain, $expiryDate));
        }
    }
}
```

## ✅ Testing Your SSL Setup

1. **Create a test subdomain:**
   ```bash
   php artisan tinker
   >>> $tenant = \App\Models\landlord\Tenant::create(['id' => 'test123']);
   >>> $tenant->domains()->create(['domain' => 'test123.' . env('CENTRAL_DOMAIN')]);
   ```

2. **Check if SSL is working:**
   ```bash
   curl -I https://test123.yourdomain.com
   ```

3. **Verify certificate details:**
   ```bash
   openssl s_client -connect test123.yourdomain.com:443 -servername test123.yourdomain.com
   ```

## 🎯 Best Practices

1. **Use AutoSSL when available** - Most reliable for cPanel hosting
2. **Monitor SSL status** - Set up automated checks
3. **Plan for certificate renewal** - Implement renewal automation
4. **Use HTTPS redirects** - Ensure all traffic uses SSL
5. **Test thoroughly** - Verify SSL works before going live

---

**Note:** SSL certificate provisioning can take 5-15 minutes. The system includes automatic verification and retry mechanisms to handle this delay.