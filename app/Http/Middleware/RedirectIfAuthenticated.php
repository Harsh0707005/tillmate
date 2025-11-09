<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (Auth::guard($guard)->check()) {
            // Redirect cashiers (role_id = 4) with sales-add permission to POS
            if (Auth::user()->role_id == 4) {
                $role = \Spatie\Permission\Models\Role::find(Auth::user()->role_id);
                if($role && $role->hasPermissionTo('sales-add')) {
                    return redirect('/pos');
                }
            }
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
