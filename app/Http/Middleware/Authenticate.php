<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Log;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login');
        }
    }

    /**
     * Handle an unauthenticated user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  array  $guards
     * @return void
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    protected function unauthenticated($request, array $guards)
    {
        // Log authentication failure for API requests
        if ($request->is('api/*') || $request->expectsJson()) {
            $bearerToken = $request->bearerToken();
            Log::error('[MIDDLEWARE] Authenticate: Unauthenticated API request', [
                'path' => $request->path(),
                'url' => $request->fullUrl(),
                'bearer_token_present' => $bearerToken ? 'yes' : 'no',
                'bearer_token_preview' => $bearerToken ? substr($bearerToken, 0, 20) . '...' : 'none',
                'guards' => $guards,
                'headers' => $request->headers->all(),
            ]);

            // Try to find the token for debugging
            if ($bearerToken) {
                try {
                    $token = \Laravel\Sanctum\PersonalAccessToken::findToken($bearerToken);
                    Log::info('[MIDDLEWARE] Authenticate: Token lookup result', [
                        'token_found' => $token ? 'yes' : 'no',
                        'token_id' => $token ? $token->id : null,
                        'tokenable_type' => $token ? $token->tokenable_type : null,
                        'tokenable_id' => $token ? $token->tokenable_id : null,
                        'last_used_at' => $token ? $token->last_used_at : null,
                    ]);
                } catch (\Exception $e) {
                    Log::error('[MIDDLEWARE] Authenticate: Token lookup exception', [
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        parent::unauthenticated($request, $guards);
    }
}