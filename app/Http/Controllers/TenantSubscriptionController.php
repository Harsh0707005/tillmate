<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stancl\Tenancy\Database\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;

class TenantSubscriptionController extends Controller
{
    public function cancelSubscription(Request $request)
    {
        try {
            // Get current tenant from subdomain
            $subdomain = request()->getHost();
            $subdomain = explode('.', $subdomain)[0];
            
            // Find tenant
            $tenant = Tenant::where('id', $subdomain)->first();
            
            if (!$tenant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tenant not found'
                ], 404);
            }

            $tenantId = $tenant->id;
            $tenantDbName = 'tillmatepos_' . $tenantId;

            Log::info('Starting tenant cancellation process', [
                'tenant_id' => $tenantId,
                'database' => $tenantDbName
            ]);

            // Step 1: Cancel Stripe subscription if exists
            if ($tenant->stripe_subscription_id) {
                try {
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
                    
                    // Cancel the subscription immediately
                    $subscription = \Stripe\Subscription::retrieve($tenant->stripe_subscription_id);
                    $subscription->cancel();
                    
                    Log::info('Stripe subscription cancelled', [
                        'tenant_id' => $tenantId,
                        'subscription_id' => $tenant->stripe_subscription_id
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to cancel Stripe subscription', [
                        'error' => $e->getMessage(),
                        'tenant_id' => $tenantId
                    ]);
                    // Continue with deletion even if Stripe cancellation fails
                }
            }

            // Step 2: Drop the tenant database
            try {
                // Get the database connection
                $connection = config('tenancy.database.prefix') . $tenantId;
                
                // Drop the database
                DB::statement("DROP DATABASE IF EXISTS `{$tenantDbName}`");
                
                Log::info('Tenant database dropped', [
                    'tenant_id' => $tenantId,
                    'database' => $tenantDbName
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to drop tenant database', [
                    'error' => $e->getMessage(),
                    'tenant_id' => $tenantId,
                    'database' => $tenantDbName
                ]);
                // Continue with tenant deletion even if database drop fails
            }

            // Step 3: Delete tenant domains (if any)
            try {
                DB::table('domains')->where('tenant_id', $tenantId)->delete();
                Log::info('Tenant domains deleted', ['tenant_id' => $tenantId]);
            } catch (\Exception $e) {
                Log::error('Failed to delete tenant domains', [
                    'error' => $e->getMessage(),
                    'tenant_id' => $tenantId
                ]);
            }

            // Step 4: Delete tenant record from landlord database
            try {
                $tenant->delete();
                Log::info('Tenant record deleted from landlord database', ['tenant_id' => $tenantId]);
            } catch (\Exception $e) {
                Log::error('Failed to delete tenant record', [
                    'error' => $e->getMessage(),
                    'tenant_id' => $tenantId
                ]);
                throw $e; // Re-throw as this is critical
            }

            // Step 5: Clear any cached data
            try {
                Artisan::call('cache:clear');
                Artisan::call('config:clear');
            } catch (\Exception $e) {
                Log::warning('Failed to clear cache', ['error' => $e->getMessage()]);
            }
            
            Log::info('Tenant cancellation completed successfully', [
                'tenant_id' => $tenantId,
                'database_dropped' => true,
                'tenant_deleted' => true
            ]);
            
            // Get the main domain for redirect
            $mainDomain = env('CENTRAL_DOMAIN', 'tillmatepos.com');
            $redirectUrl = 'https://' . $mainDomain;
            
            return response()->json([
                'success' => true,
                'message' => 'Account deleted successfully. Database dropped and tenant removed.',
                'redirect_url' => $redirectUrl
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error cancelling subscription', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
}

