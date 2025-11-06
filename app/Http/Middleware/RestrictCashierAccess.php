<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class RestrictCashierAccess
{
    /**
     * Handle an incoming request.
     * Restrict cashiers (role_id = 4) to only access POS page
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role_id == 4) {
            // Allow access to POS, logout, and related API endpoints
            $allowedRoutes = [
                'sale.pos',
                'logout',
                'sale.getproduct',
                'sale.getproducts',
                'sale.getcustomergroup',
                'product_sale.search',
                'customer.search',
                'biller.search',
                'sale.search',
                'session'
            ];
            
            $allowedPaths = [
                'pos',
                'pos/*',
                'logout',
                'sales/getproduct/*',
                'sales/getproducts/*',
                'sales/getcustomergroup/*',
                'sales/lims_product_search',
                'sales/lims_sale_search',
                'customer/lims_customer_search',
                'biller/lims_biller_search',
                'session-renew'
            ];
            
            $currentPath = $request->path();
            $routeName = $request->route() ? $request->route()->getName() : '';
            
            // Check if current route/path is allowed
            $isAllowed = in_array($routeName, $allowedRoutes);
            
            if (!$isAllowed) {
                foreach ($allowedPaths as $pattern) {
                    if ($currentPath === $pattern || fnmatch($pattern, $currentPath)) {
                        $isAllowed = true;
                        break;
                    }
                }
            }
            
            // If not allowed, redirect to POS
            if (!$isAllowed) {
                return redirect('/pos');
            }
        }
        
        return $next($request);
    }
}

