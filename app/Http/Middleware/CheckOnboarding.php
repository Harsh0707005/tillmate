<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;

class CheckOnboarding
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Check if user needs onboarding
            // We'll check if phone is empty or if onboarding_completed flag is false
            $needsOnboarding = empty($user->phone) || 
                              $user->onboarding_completed == false ||
                              $request->session()->get('onboarding_completed') !== true;
            
            // Skip onboarding check for onboarding routes
            $onboardingRoutes = ['onboarding', 'onboarding.step', 'onboarding.complete'];
            $isOnboardingRoute = false;
            foreach ($onboardingRoutes as $route) {
                if ($request->routeIs($route) || strpos($request->path(), 'onboarding') !== false) {
                    $isOnboardingRoute = true;
                    break;
                }
            }
            
            if ($needsOnboarding && !$isOnboardingRoute) {
                return redirect()->route('onboarding.welcome');
            }
        }
        
        return $next($request);
    }
}

