<?php

namespace App\Http\Middleware;

use App\Support\CashierAccess;
use Closure;
use Auth;

class Active
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->isActive()) {
            return $next($request);
        }

        if (Auth::check() && CashierAccess::isPosOnlyCashier()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with(
                'not_permitted',
                __('db.Sorry! Your account is not active. Please contact your administrator.')
            );
        }

        return redirect('/home');
    }
}
