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
        $errors = [];
        $warnings = [];
        $tenantId = null;
        $tenantDbName = null;
        $stripeCancelled = false;
        $tenantDeleted = false;
        $databaseDropped = false;

        try {
            // Get current tenant from subdomain
            $subdomain = request()->getHost();
            $subdomain = explode('.', $subdomain)[0];
            
            // Find tenant - we need this before anything else
            $tenant = Tenant::where('id', $subdomain)->first();
            
            if (!$tenant) {
                Log::warning('Tenant not found during cancellation', ['subdomain' => $subdomain]);
                return response()->json([
                    'success' => false,
                    'message' => 'Tenant not found'
                ], 404);
            }

            $tenantId = $tenant->id;
            $tenantDbName = 'tillmatepos_' . $tenantId;
            $stripeSubscriptionId = $tenant->stripe_subscription_id;
            $stripeCustomerId = $tenant->stripe_customer_id;

            Log::info('Starting tenant cancellation process', [
                'tenant_id' => $tenantId,
                'database' => $tenantDbName,
                'stripe_subscription_id' => $stripeSubscriptionId,
                'stripe_customer_id' => $stripeCustomerId
            ]);

            // Step 1: Cancel Stripe subscription FIRST
            if (!empty($stripeSubscriptionId)) {
                try {
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
                    
                    // Retrieve and cancel the subscription
                    $subscription = \Stripe\Subscription::retrieve($stripeSubscriptionId);
                    
                    // Only cancel if not already cancelled
                    if ($subscription->status !== 'canceled' && $subscription->status !== 'incomplete_expired') {
                        $subscription->cancel();
                        $stripeCancelled = true;
                        
                        Log::info('Stripe subscription cancelled successfully', [
                            'tenant_id' => $tenantId,
                            'subscription_id' => $stripeSubscriptionId,
                            'previous_status' => $subscription->status
                        ]);
                    } else {
                        Log::info('Stripe subscription already cancelled', [
                            'tenant_id' => $tenantId,
                            'subscription_id' => $stripeSubscriptionId,
                            'status' => $subscription->status
                        ]);
                        $stripeCancelled = true; // Consider it done
                    }
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    // Subscription might not exist in Stripe
                    $warnings[] = 'Stripe subscription not found or already deleted: ' . $e->getMessage();
                    Log::warning('Stripe subscription cancellation failed (non-critical)', [
                        'tenant_id' => $tenantId,
                        'subscription_id' => $stripeSubscriptionId,
                        'error' => $e->getMessage()
                    ]);
                } catch (\Exception $e) {
                    $errors[] = 'Failed to cancel Stripe subscription: ' . $e->getMessage();
                    Log::error('Failed to cancel Stripe subscription', [
                        'error' => $e->getMessage(),
                        'tenant_id' => $tenantId,
                        'subscription_id' => $stripeSubscriptionId,
                        'trace' => $e->getTraceAsString()
                    ]);
                    // Continue with deletion even if Stripe cancellation fails
                }
            } else {
                Log::info('No Stripe subscription ID found, skipping cancellation', ['tenant_id' => $tenantId]);
            }

            // Step 2: Delete tenant record from landlord database SECOND
            // We disable events to prevent automatic database deletion (we'll do it manually)
            try {
                // Delete tenant domains first (if any)
                try {
                    $centralConnection = config('tenancy.database.central_connection', env('DB_CONNECTION', 'mysql'));
                    $domainsDeleted = DB::connection($centralConnection)->table('domains')->where('tenant_id', $tenantId)->delete();
                    if ($domainsDeleted > 0) {
                        Log::info('Tenant domains deleted', [
                            'tenant_id' => $tenantId,
                            'count' => $domainsDeleted
                        ]);
                    }
                } catch (\Exception $e) {
                    $warnings[] = 'Failed to delete tenant domains: ' . $e->getMessage();
                    Log::warning('Failed to delete tenant domains (non-critical)', [
                        'error' => $e->getMessage(),
                        'tenant_id' => $tenantId
                    ]);
                }

                // Disable automatic database deletion event - we'll drop the database manually in next step
                // Delete the tenant record without triggering automatic database deletion
                $tenant->withoutEvents(function() use ($tenant) {
                    $tenant->delete();
                });
                
                $tenantDeleted = true;
                
                Log::info('Tenant record deleted from landlord database', [
                    'tenant_id' => $tenantId
                ]);
            } catch (\Exception $e) {
                $errors[] = 'Failed to delete tenant record: ' . $e->getMessage();
                Log::error('Failed to delete tenant record', [
                    'error' => $e->getMessage(),
                    'tenant_id' => $tenantId,
                    'trace' => $e->getTraceAsString()
                ]);
                // Continue with database drop even if tenant deletion fails
            }

            // Step 3: Drop the tenant database THIRD
            if (!empty($tenantDbName)) {
                try {
                    // Use the central/landlord database connection to drop tenant database
                    $centralConnection = config('tenancy.database.central_connection', env('DB_CONNECTION', 'mysql'));
                    DB::connection($centralConnection)->statement("DROP DATABASE IF EXISTS `{$tenantDbName}`");
                    $databaseDropped = true;
                    
                    Log::info('Tenant database dropped successfully', [
                        'tenant_id' => $tenantId,
                        'database' => $tenantDbName
                    ]);
                } catch (\Exception $e) {
                    $errors[] = 'Failed to drop tenant database: ' . $e->getMessage();
                    Log::error('Failed to drop tenant database', [
                        'error' => $e->getMessage(),
                        'tenant_id' => $tenantId,
                        'database' => $tenantDbName,
                        'trace' => $e->getTraceAsString()
                    ]);
                    // Continue even if database drop fails
                }
            }

            // Step 4: Clear any cached data (non-critical)
            try {
                Artisan::call('cache:clear');
                Artisan::call('config:clear');
                Log::info('Cache cleared after tenant deletion');
            } catch (\Exception $e) {
                $warnings[] = 'Failed to clear cache: ' . $e->getMessage();
                Log::warning('Failed to clear cache (non-critical)', ['error' => $e->getMessage()]);
            }
            
            // Get the main domain for redirect dynamically
            $centralDomain = env('CENTRAL_DOMAIN');
            if (empty($centralDomain)) {
                // Fallback: extract from current request
                $host = request()->getHost();
                $parts = explode('.', $host);
                if (count($parts) > 2) {
                    // Remove subdomain to get main domain
                    $centralDomain = $parts[count($parts) - 2] . '.' . $parts[count($parts) - 1];
                } else {
                    $centralDomain = $host;
                }
            }
            
            $redirectUrl = (request()->getScheme() === 'https' ? 'https://' : 'http://') . $centralDomain;
            
            // Prepare summary
            $summary = [
                'tenant_id' => $tenantId,
                'stripe_cancelled' => $stripeCancelled,
                'tenant_deleted' => $tenantDeleted,
                'database_dropped' => $databaseDropped,
            ];
            
            if (!empty($warnings)) {
                $summary['warnings'] = $warnings;
            }
            
            if (!empty($errors)) {
                $summary['errors'] = $errors;
            }
            
            Log::info('Tenant cancellation process completed', $summary);
            
            // Return success even if there were some errors, as long as critical steps completed
            $success = $tenantDeleted || $databaseDropped; // At least one critical step succeeded
            
            return response()->json([
                'success' => $success,
                'message' => $success 
                    ? 'Account deletion process completed. ' . (empty($errors) ? 'All steps completed successfully.' : 'Some steps had issues but deletion proceeded.')
                    : 'Account deletion failed. Please contact support.',
                'redirect_url' => $redirectUrl,
                'summary' => $summary
            ]);
            
        } catch (\Exception $e) {
            Log::error('Critical error during tenant cancellation', [
                'error' => $e->getMessage(),
                'tenant_id' => $tenantId,
                'database' => $tenantDbName,
                'trace' => $e->getTraceAsString()
            ]);
            
            // Get redirect URL even on error
            $centralDomain = env('CENTRAL_DOMAIN');
            if (empty($centralDomain)) {
                $host = request()->getHost();
                $parts = explode('.', $host);
                if (count($parts) > 2) {
                    $centralDomain = $parts[count($parts) - 2] . '.' . $parts[count($parts) - 1];
                } else {
                    $centralDomain = $host;
                }
            }
            $redirectUrl = (request()->getScheme() === 'https' ? 'https://' : 'http://') . $centralDomain;
            
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred during account deletion. Please contact support.',
                'redirect_url' => $redirectUrl,
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}

