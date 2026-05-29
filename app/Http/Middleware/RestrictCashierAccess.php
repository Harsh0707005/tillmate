<?php

namespace App\Http\Middleware;

use App\Support\CashierAccess;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RestrictCashierAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !CashierAccess::isPosOnlyCashier()) {
            return $next($request);
        }

        if (CashierAccess::isAllowedRequest($request)) {
            return $next($request);
        }

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'message' => 'Cashiers can only access the POS.',
                'redirect' => CashierAccess::posUrl(),
            ], 403);
        }

        return redirect('/pos');
    }
}
