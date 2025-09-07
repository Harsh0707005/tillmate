<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\SSLProvisioningStatus;

class VerifySubdomainSSL implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $subdomain;
    public $tries = 3;
    public $backoff = [300, 600, 1200]; // 5 min, 10 min, 20 min

    /**
     * Create a new job instance.
     */
    public function __construct($subdomain)
    {
        $this->subdomain = $subdomain;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $domain = $this->subdomain . '.' . env('CENTRAL_DOMAIN');
        $hasSSL = $this->checkSSLStatus($domain);
        
        if ($hasSSL) {
            Log::info("SSL successfully provisioned for {$domain}");
            
            // Optionally notify admin/tenant
            $this->notifySSLSuccess($domain);
        } else {
            Log::warning("SSL not yet provisioned for {$domain}. Attempt {$this->attempts()}/{$this->tries}");
            
            if ($this->attempts() >= $this->tries) {
                Log::error("SSL provisioning failed for {$domain} after {$this->tries} attempts");
                $this->notifySSLFailure($domain);
            } else {
                // Retry the job
                throw new \Exception("SSL not ready yet for {$domain}");
            }
        }
    }

    /**
     * Check if SSL certificate is active for domain
     */
    private function checkSSLStatus($domain): bool
    {
        try {
            // Method 1: Check via cPanel API
            if (env('SERVER_TYPE') == 'cpanel') {
                $url = "https://" . env('CENTRAL_DOMAIN') . ":2083/execute/SSL/list_certs";
                
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_URL, $url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER, [
                    "Authorization: cpanel " . env('CPANEL_USER_NAME') . ":" . env('CPANEL_API_KEY'),
                    "Content-Type: application/json"
                ]);
                
                if (env('APP_ENV') === 'production') {
                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                } else {
                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                }
                
                $response = curl_exec($curl);
                curl_close($curl);
                
                if ($response) {
                    $data = json_decode($response, true);
                    if (isset($data['data'])) {
                        foreach ($data['data'] as $cert) {
                            if (isset($cert['domains']) && in_array($domain, $cert['domains'])) {
                                return true;
                            }
                        }
                    }
                }
            }
            
            // Method 2: Direct HTTPS test
            return $this->testHTTPSConnection($domain);
            
        } catch (\Exception $e) {
            Log::error("Error checking SSL status for {$domain}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Test HTTPS connection to domain
     */
    private function testHTTPSConnection($domain): bool
    {
        try {
            $context = stream_context_create([
                "ssl" => [
                    "verify_peer" => true,
                    "verify_peer_name" => true,
                    "capture_peer_cert" => true,
                ],
                "http" => [
                    "timeout" => 10,
                ]
            ]);
            
            $url = "https://{$domain}";
            $response = @file_get_contents($url, false, $context);
            
            // If we get here without exception, SSL is working
            return $response !== false;
            
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Notify about SSL success
     */
    private function notifySSLSuccess($domain)
    {
        try {
            // You can implement email notification here
            // Mail::to(env('ADMIN_EMAIL'))->send(new SSLProvisioningStatus($domain, true));
        } catch (\Exception $e) {
            Log::error("Failed to send SSL success notification for {$domain}: " . $e->getMessage());
        }
    }

    /**
     * Notify about SSL failure
     */
    private function notifySSLFailure($domain)
    {
        try {
            // You can implement email notification here
            // Mail::to(env('ADMIN_EMAIL'))->send(new SSLProvisioningStatus($domain, false));
        } catch (\Exception $e) {
            Log::error("Failed to send SSL failure notification for {$domain}: " . $e->getMessage());
        }
    }
}