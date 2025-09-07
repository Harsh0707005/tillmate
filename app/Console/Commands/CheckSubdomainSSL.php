<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\landlord\Tenant;

class CheckSubdomainSSL extends Command
{
    protected $signature = 'ssl:check {subdomain?}';
    protected $description = 'Check SSL status for subdomain(s)';

    public function handle()
    {
        $subdomain = $this->argument('subdomain');
        
        if ($subdomain) {
            $this->checkSingleSubdomain($subdomain);
        } else {
            $this->checkAllSubdomains();
        }
    }

    private function checkSingleSubdomain($subdomain)
    {
        $domain = $subdomain . '.' . env('CENTRAL_DOMAIN');
        $this->info("Checking SSL for: {$domain}");
        
        $hasSSL = $this->testSSL($domain);
        
        if ($hasSSL) {
            $this->info("✅ SSL is working for {$domain}");
        } else {
            $this->error("❌ SSL is not working for {$domain}");
        }
    }

    private function checkAllSubdomains()
    {
        $tenants = Tenant::all();
        $this->info("Checking SSL for all " . $tenants->count() . " subdomains...\n");
        
        $sslWorking = 0;
        $sslFailed = 0;
        
        foreach ($tenants as $tenant) {
            $domain = $tenant->id . '.' . env('CENTRAL_DOMAIN');
            $hasSSL = $this->testSSL($domain);
            
            if ($hasSSL) {
                $this->line("✅ {$domain}");
                $sslWorking++;
            } else {
                $this->line("❌ {$domain}");
                $sslFailed++;
            }
        }
        
        $this->info("\n📊 Summary:");
        $this->info("✅ SSL Working: {$sslWorking}");
        $this->info("❌ SSL Failed: {$sslFailed}");
    }

    private function testSSL($domain)
    {
        try {
            $context = stream_context_create([
                "ssl" => [
                    "verify_peer" => true,
                    "verify_peer_name" => true,
                ],
                "http" => [
                    "timeout" => 10,
                    "method" => "HEAD",
                ]
            ]);
            
            $url = "https://{$domain}";
            $response = @file_get_contents($url, false, $context);
            
            return $response !== false;
            
        } catch (\Exception $e) {
            return false;
        }
    }
}