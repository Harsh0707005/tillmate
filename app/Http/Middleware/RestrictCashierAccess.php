<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
use Spatie\Permission\Models\Role;

class RestrictCashierAccess
{
    /**
     * Handle an incoming request.
     * Restrict cashiers (role_id = 4) with sales-add permission to only access POS page
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role_id == 4) {
            // Check if cashier has sales-add permission
            $role = Role::find(Auth::user()->role_id);
            if ($role && $role->hasPermissionTo('sales-add')) {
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
                    'session',
                    'sale.add-payment',
                    'sale.get-payment',
                    'sale.update-payment',
                    'sale.delete-payment',
                    'sale.sendmail',
                    'sale.sendsms',
                    'sale.wappnotification',
                    'sale.invoice',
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
                    'session-renew',
                    'sales/add_payment',
                    'sales/getpayment/*',
                    'sales/updatepayment',
                    'sales/deletepayment',
                    'sales/sendmail',
                    'sales/sendsms',
                    'sales/whatsapp-notification',
                    'sales/gen_invoice/*',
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
        }
        
        return $next($request);
    }
}

