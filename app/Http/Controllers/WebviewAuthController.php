<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class WebviewAuthController extends Controller
{
    /**
     * Authenticate mobile app user via Bearer token and redirect to target URL.
     * Establishes web session so the redirected page works with session-based auth.
     */
    public function auth(Request $request)
    {
        $redirect = $request->query('redirect', 'dashboard');
        $redirect = ltrim($redirect, '/');

        $authHeader = $request->header('Authorization');
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return redirect()->route('login');
        }

        $bearerToken = substr($authHeader, 7);
        $accessToken = PersonalAccessToken::findToken($bearerToken);

        if (!$accessToken) {
            return redirect()->route('login');
        }

        $user = $accessToken->tokenable;
        if (!$user || !$user->isActive()) {
            return redirect()->route('login');
        }

        Auth::login($user, $remember = true);

        $separator = str_contains($redirect, '?') ? '&' : '?';
        $redirectUrl = '/' . $redirect . $separator . 'mobile_app=1';

        return redirect($redirectUrl);
    }
}
