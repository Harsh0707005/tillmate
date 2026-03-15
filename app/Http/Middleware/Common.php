<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Auth;
use App\Models\Language;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class Common
{
    use \App\Traits\TenantInfo;

    public function handle(Request $request, Closure $next)
    {
        // Log API requests to sales/purchases endpoints
        $path = $request->path();
        if (str_contains($path, 'api/sales') || str_contains($path, 'api/purchases')) {
            \Log::info('[MIDDLEWARE] Common: API request detected', [
                'path' => $path,
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'has_auth_header' => $request->hasHeader('Authorization'),
                'auth_header_preview' => $request->hasHeader('Authorization') ? substr($request->header('Authorization'), 0, 30) . '...' : 'no'
            ]);
        }
        // Skip view sharing for API requests
        $isApiRequest = $request->is('api/*') || $request->expectsJson();
        
        // Log sales/purchases API requests specifically
        $path = $request->path();
        if ($isApiRequest && (str_contains($path, 'api/sales') || str_contains($path, 'api/purchases'))) {
            // Safely get query parameters - use all() which includes query params
            $queryParams = $request->all();
            
            Log::info('[MIDDLEWARE] Common: Sales/Purchases API request', [
                'path' => $path,
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'user_authenticated' => Auth::check() ? 'yes' : 'no',
                'user_id' => Auth::check() ? Auth::id() : null,
                'has_auth_header' => $request->hasHeader('Authorization'),
                'auth_header_preview' => $request->hasHeader('Authorization') ? substr($request->header('Authorization'), 0, 30) . '...' : 'no',
                'query_params' => $queryParams
            ]);
        }
        
        if ($isApiRequest) {
            Log::info('[MIDDLEWARE] Common: API request detected', [
                'path' => $request->path(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'user_authenticated' => Auth::check() ? 'yes' : 'no',
                'user_id' => Auth::check() ? Auth::id() : null,
            ]);
        }
        
        if (!env('USER_VERIFIED') && session()->has('database')) {
            \Config::set('database.connections.mysql.database', session('database'));
            DB::purge('mysql');
        }

        //get general setting value
        $general_setting =  Cache::remember('general_setting', 60*60*24*365, function () {
            return DB::table('general_settings')->latest()->first();
        });

        $todayDate = date("Y-m-d");
        $subscriptionExpired = false;

        if(config('database.connections.saleprosaas_landlord')) {
            $subdomain = $this->getTenantId();

            // TEMPORARILY DISABLED: Expiry date checks
            // TODO: Re-enable once expiry_date is properly updated after subscription activation
            /*
            $allowedPaths = [
                'setting/account_setting',
                'setting/subscription-status',
                'setting/stripe-card-details',
                'setting/payment-methods',
                'setting/payment-methods/add',
                'setting/payment-methods/set-default',
                'setting/payment-methods/remove',
                'subscription/create-from-trial',
            ];
            $currentPath = $request->path();
            $isAllowedPath = in_array($currentPath, $allowedPaths);

            // Check tenant expiry date from landlord database
            if (function_exists('tenant') && tenant()) {
                $tenant = tenant();
                if ($tenant && isset($tenant->expiry_date) && $tenant->expiry_date) {
                    $tenantExpiryDate = date("Y-m-d", strtotime($tenant->expiry_date));
                    if ($todayDate > $tenantExpiryDate) {
                        $subscriptionExpired = true;
                    }
                }
            }

            // Also check general_settings expiry_date (legacy fallback)
            if(!$subscriptionExpired && $general_setting && $general_setting->expiry_date) {
                $expiry_date = date("Y-m-d", strtotime($general_setting->expiry_date));
                if($todayDate > $expiry_date) {
                    $subscriptionExpired = true;
                }
            }

            if ($subscriptionExpired && !$isAllowedPath) {
                if ($isApiRequest) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Subscription expired',
                        'invalid_token' => true
                    ], 403);
                }
                return redirect(route('setting.account') . '?tab=subscriptions&expired=1');
            }
            */

            if (!$isApiRequest) {
                View::share('subdomain', $subdomain);
            }
        }
        
        // Only do view sharing for web requests
        if (!$isApiRequest) {
            //setting language
            View::composer(['backend.layout.0main_rtl', 'backend.layout.main'], function ($view) {
                $languages = Cache::rememberForever('languages_list', function () {
                    if (Schema::hasTable('languages')) {
                        return Language::select('id', 'name')->orderBy('name')->get();
                    }
                    else {
                        return collect();
                    }
                });

                $view->with('languages', $languages);
            });

            //setting theme
            if(isset($_COOKIE['theme'])) {
                View::share('theme', $_COOKIE['theme']);
            }
            else {
                View::share('theme', 'light');
            }
            $currency = Cache::remember('currency', 60*60*24*365, function () {
                $settingData = DB::table('general_settings')->select('currency')->latest()->first();
                if ($settingData && $settingData->currency) {
                    $foundCurrency = \App\Models\Currency::find($settingData->currency);
                    if ($foundCurrency) {
                        return $foundCurrency;
                    }
                }
                // Default to JMD if no currency is found
                $jmdCurrency = \App\Models\Currency::where('code', 'JMD')->first();
                if ($jmdCurrency) {
                    return $jmdCurrency;
                }
                // If JMD doesn't exist, create a default JMD currency
                return \App\Models\Currency::create([
                    'name' => 'Jamaican Dollar',
                    'code' => 'JMD',
                    'exchange_rate' => 1.0,
                    'is_active' => 1,
                ]);
            });

            View::share('general_setting', $general_setting);
            View::share('currency', $currency);
            
            // Build config array with null checks
            $configArray = [
                'staff_access' => $general_setting->staff_access ?? null,
                'is_packing_slip' => $general_setting->is_packing_slip ?? null,
                'date_format' => $general_setting->date_format ?? null,
                'currency' => $currency->code ?? ($general_setting->currency ?? 'USD'),
                'currency_position' => $general_setting->currency_position ?? null,
                'decimal' => $general_setting->decimal ?? null,
                'is_zatca' => $general_setting->is_zatca ?? null,
                'company_name' => $general_setting->company_name ?? null,
                'vat_registration_number' => $general_setting->vat_registration_number ?? null,
                'without_stock' => $general_setting->without_stock ?? null,
                'addons' => $general_setting->modules ?? null
            ];
            config($configArray);

            $alert_product = DB::table('products')->where('is_active', true)->whereColumn('alert_quantity', '>', 'qty')->count();
            $dso_alert_product = DB::table('dso_alerts')->select('number_of_products')->whereDate('created_at', date("Y-m-d"))->first();
            if($dso_alert_product)
                $dso_alert_product_no = $dso_alert_product->number_of_products;
            else
                $dso_alert_product_no = 0;
            View::share(['alert_product' => $alert_product, 'dso_alert_product_no' => $dso_alert_product_no]);
            
            // Only access user data if user is authenticated (works for both session and Sanctum)
            if (Auth::check()) {
                $role = Cache::remember('user_role', 60*60*24*365, function () {
                    return DB::table('roles')->find(Auth::user()->role_id);
                });
                View::share('role', $role);
                $permission_list = Cache::remember('permissions', 60*60*24*365, function () {
                    return DB::table('permissions')->get();
                });
                View::share('permission_list', $permission_list);
                $role_has_permissions = Cache::remember('role_has_permissions', 60*60*24*365, function () {
                    return DB::table('role_has_permissions')->where('role_id', Auth::user()->role_id)->get();
                });
                View::share('role_has_permissions', $role_has_permissions);

                $role_has_permissions_list = Cache::remember('role_has_permissions_list'.Auth::user()->role_id, 60*60*24*365, function () {
                    return DB::table('permissions')->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')->where('role_id', Auth::user()->role_id)->select('permissions.name')->get();
                });
                View::share('role_has_permissions_list', $role_has_permissions_list);
            }

            $categories_list = Cache::remember('category_list', 60*60*24*365, function () {
                return DB::table('categories')->where('is_active', true)->get();
            });
            View::share('categories_list', $categories_list);
        } else {
            // For API requests, just set config values
            $currency = Cache::remember('currency', 60*60*24*365, function () {
                $settingData = DB::table('general_settings')->select('currency')->latest()->first();
                if ($settingData && $settingData->currency) {
                    $foundCurrency = \App\Models\Currency::find($settingData->currency);
                    if ($foundCurrency) {
                        return $foundCurrency;
                    }
                }
                // Default to JMD if no currency is found
                $jmdCurrency = \App\Models\Currency::where('code', 'JMD')->first();
                if ($jmdCurrency) {
                    return $jmdCurrency;
                }
                // If JMD doesn't exist, create a default JMD currency
                return \App\Models\Currency::create([
                    'name' => 'Jamaican Dollar',
                    'code' => 'JMD',
                    'exchange_rate' => 1.0,
                    'is_active' => 1,
                ]);
            });
            
            $configArray = [
                'staff_access' => $general_setting->staff_access ?? null,
                'is_packing_slip' => $general_setting->is_packing_slip ?? null,
                'date_format' => $general_setting->date_format ?? null,
                'currency' => $currency->code ?? ($general_setting->currency ?? 'USD'),
                'currency_position' => $general_setting->currency_position ?? null,
                'decimal' => $general_setting->decimal ?? null,
                'is_zatca' => $general_setting->is_zatca ?? null,
                'company_name' => $general_setting->company_name ?? null,
                'vat_registration_number' => $general_setting->vat_registration_number ?? null,
                'without_stock' => $general_setting->without_stock ?? null,
                'addons' => $general_setting->modules ?? null
            ];
            config($configArray);
        }

        // Share trial information for banner display
        // TEMPORARILY DISABLED: Trial/expiry checks
        // TODO: Re-enable once expiry_date is properly updated after subscription activation
        // The issue: when a subscription is activated, the expiry_date is set to today (current_period_end)
        // but the package is still marked is_free_trial=true, so Carbon::isFuture() returns false
        // and $trialExpired gets set to true even with an active subscription.
        $trialDaysRemaining = null;
        $isOnTrial = false;
        $trialExpired = false;
        
        /*
        if (function_exists('tenant') && tenant()) {
            try {
                $tenant = tenant();
                $tenantId = $tenant->id ?? null;
                
                if ($tenant && isset($tenant->expiry_date) && $tenant->expiry_date) {
                    $expiryDate = Carbon::parse($tenant->expiry_date);
                    $now = Carbon::now();
                    
                    // Get package to check if it's a free trial package
                    $packageId = $tenant->package_id ?? null;
                    if (!$packageId) {
                        $packageId = $general_setting->package_id ?? null;
                    }
                    
                    if ($packageId) {
                        $package = \App\Models\landlord\Package::on('saleprosaas_landlord')->find($packageId);
                        
                        if ($package && $package->is_free_trial) {
                            if ($expiryDate->isFuture()) {
                                $trialDaysRemaining = max(0, $now->diffInDays($expiryDate, false));
                                $isOnTrial = true;
                            } else {
                                $trialExpired = true;
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                // Silently fail - don't break the page if trial check fails
            }
        }
        */
        
        View::share('trialDaysRemaining', $trialDaysRemaining);
        View::share('isOnTrial', $isOnTrial);
        View::share('trialExpired', $trialExpired);
        View::share('subscriptionExpired', $subscriptionExpired);

        return $next($request);
    }
}
