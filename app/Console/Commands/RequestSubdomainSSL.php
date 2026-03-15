<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Traits\TenantInfo;
use App\Models\landlord\Tenant;

class RequestSubdomainSSL extends Command
{
    use TenantInfo;
    
    protected $signature = 'ssl:request {subdomain?}';
    protected $description = 'Request SSL certificate for subdomain(s)';

    public function handle()
    {
        $subdomain = $this->argument('subdomain');
        
        if ($subdomain) {
            $this->requestSSLForSubdomain($subdomain);
        } else {
            $this->requestSSLForAllSubdomains();
        }
    }

    private function requestSSLForSubdomain($subdomain)
    {
        $domain = $subdomain . '.' . env('CENTRAL_DOMAIN');
        $this->info("Requesting SSL for: {$domain}");
        
        try {
            $this->requestAutoSSL($subdomain);
            $this->info("✅ SSL request sent for {$domain}");
            $this->info("⏳ SSL certificate may take 5-15 minutes to provision");
            $this->info("💡 Check status with: php artisan ssl:check {$subdomain}");
        } catch (\Exception $e) {
            $this->error("❌ Failed to request SSL for {$domain}: " . $e->getMessage());
        }
    }

    private function requestSSLForAllSubdomains()
    {
        $tenants = Tenant::all();
        
        if ($tenants->isEmpty()) {
            $this->warn("No subdomains found.");
            return;
        }
        
        if (!$this->confirm("Request SSL for all {$tenants->count()} subdomains?")) {
            return;
        }
        
        $this->info("Requesting SSL for all subdomains...\n");
        
        $success = 0;
        $failed = 0;
        
        foreach ($tenants as $tenant) {
            $domain = $tenant->id . '.' . env('CENTRAL_DOMAIN');
            
            try {
                $this->requestAutoSSL($tenant->id);
                $this->line("✅ {$domain}");
                $success++;
            } catch (\Exception $e) {
                $this->line("❌ {$domain} - " . $e->getMessage());
                $failed++;
            }
        }
        
        $this->info("\n📊 Summary:");
        $this->info("✅ SSL Requests Sent: {$success}");
        $this->info("❌ SSL Requests Failed: {$failed}");
        $this->info("⏳ Certificates may take 5-15 minutes to provision");
    }
}