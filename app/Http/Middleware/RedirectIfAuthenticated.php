<?php

namespace App\Http\Middleware;

use App\Support\CashierAccess;
use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next, $guard = null)
    {
        if (Auth::guard($guard)->check()) {
            if (CashierAccess::isPosOnlyCashier()) {
                return redirect('/pos');
            }

            return redirect('/dashboard');
        }

        return $next($request);
    }
}
