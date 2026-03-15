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
            
            // Only show onboarding to new users who haven't completed or skipped it
            // If onboarding_completed is true, they've either completed it or skipped it - never show again
            $needsOnboarding = $user->onboarding_completed == false || $user->onboarding_completed === null;
            
            // Skip onboarding check for onboarding routes
            $onboardingRoutes = ['onboarding', 'onboarding.step', 'onboarding.complete', 'onboarding.skip'];
            $isOnboardingRoute = false;
            foreach ($onboardingRoutes as $route) {
                if ($request->routeIs($route) || strpos($request->path(), 'onboarding') !== false) {
                    $isOnboardingRoute = true;
                    break;
                }
            }
            
            // Only redirect to onboarding if user needs it and is not already on an onboarding route
            if ($needsOnboarding && !$isOnboardingRoute) {
                return redirect()->route('onboarding.welcome');
            }
            
            // If user has completed/skipped onboarding but is trying to access onboarding routes, redirect to dashboard
            if (!$needsOnboarding && $isOnboardingRoute) {
                return redirect('/dashboard');
            }
        }
        
        return $next($request);
    }
}

