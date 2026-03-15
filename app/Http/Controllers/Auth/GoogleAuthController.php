<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Traits\TenantInfo;

class GoogleAuthController extends Controller
{
    use TenantInfo;
    
    /**
     * Store Google login token in landlord database
     */
    protected function storeGoogleLoginToken($token, $data)
    {
        // Use landlord database connection directly
        DB::connection('saleprosaas_landlord')->table('google_login_tokens')->insert([
            'token' => $token,
            'email' => $data['email'],
            'tenant' => $data['tenant'],
            'google_id' => $data['google_id'],
            'expires_at' => now()->addMinutes(5),
            'created_at' => now(),
        ]);
    }
    
    /**
     * Retrieve and delete Google login token from landlord database
     * Token includes tenant field to ensure tenant-specific validation
     */
    public static function getAndDeleteGoogleLoginToken($token)
    {
        // Use landlord database connection directly
        $tokenData = DB::connection('saleprosaas_landlord')->table('google_login_tokens')
            ->where('token', $token)
            ->where('expires_at', '>', now())
            ->first();
        
        if ($tokenData) {
            // Delete the token (one-time use)
            DB::connection('saleprosaas_landlord')->table('google_login_tokens')
                ->where('token', $token)
                ->delete();
            
            return [
                'email' => $tokenData->email,
                'tenant' => $tokenData->tenant,
                'google_id' => $tokenData->google_id,
            ];
        }
        
        return null;
    }
    
    /**
     * Clean up expired tokens (can be called via cron/scheduler)
     */
    public static function cleanupExpiredTokens()
    {
        DB::connection('saleprosaas_landlord')->table('google_login_tokens')
            ->where('expires_at', '<', now())
            ->delete();
    }

    /**
     * Redirect user to Google OAuth page for SIGNUP
     * Stores the username in session before redirecting
     */
    public function redirectToGoogle(Request $request)
    {
        // Validate that username was provided and is available
        if (!$request->has('username') || empty($request->username)) {
            return redirect()->route('onboarding')->with('error', 'Please choose a username first');
        }

        $username = $request->username;
        
        // Validate username format (only alphanumeric)
        if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
            return redirect()->route('onboarding')->with('error', 'Username must contain only letters and numbers');
        }

        // Check if username is available
        $tenant = \App\Models\landlord\Tenant::find($username);
        if ($tenant) {
            return redirect()->route('onboarding')->with('error', 'This username is already taken');
        }

        // Store username in session for use after Google callback
        Session::put('google_signup_username', $username);
        Session::put('google_signup_package_id', $request->package_id ?? 1);
        Session::put('google_auth_type', 'signup');

        // Redirect to Google OAuth
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * Redirect user to Google OAuth page for TENANT LOGIN
     * Called from subdomain, proxied through main domain
     */
    public function redirectToGoogleTenantLogin(Request $request)
    {
        // Get the tenant subdomain from the request
        $tenant = $request->query('tenant');
        
        if (!$tenant) {
            return redirect('/')->with('error', 'Invalid request');
        }

        // Verify tenant exists
        $existingTenant = \App\Models\landlord\Tenant::find($tenant);
        if (!$existingTenant) {
            return redirect('/')->with('error', 'Invalid tenant');
        }

        // Store tenant in session for use after Google callback
        Session::put('google_login_tenant', $tenant);
        Session::put('google_auth_type', 'tenant_login');

        // Redirect to Google OAuth
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * Handle Google OAuth callback
     * Routes to signup or login based on session data
     */
    public function handleGoogleCallback(Request $request)
    {
        $authType = Session::get('google_auth_type');

        if ($authType === 'tenant_login') {
            return $this->handleTenantLoginCallback($request);
        }

        return $this->handleSignupCallback($request);
    }

    /**
     * Handle Google callback for new tenant SIGNUP
     */
    protected function handleSignupCallback(Request $request)
    {
        try {
            // Get Google user info
            $googleUser = Socialite::driver('google')->user();
            
            // Retrieve username from session
            $username = Session::get('google_signup_username');
            $packageId = Session::get('google_signup_package_id', 1);

            if (!$username) {
                return redirect()->route('onboarding')->with('error', 'Session expired. Please start again.');
            }

            // Double-check username availability (in case someone took it during OAuth flow)
            $existingTenant = \App\Models\landlord\Tenant::find($username);
            if ($existingTenant) {
                Session::forget('google_signup_username');
                Session::forget('google_signup_package_id');
                Session::forget('google_auth_type');
                return redirect()->route('onboarding')->with('error', 'This username was taken while you were signing up. Please choose another.');
            }

            // Generate a secure random password (user signed in via Google, so they won't need it)
            $randomPassword = Str::random(16) . '!A1'; // Ensures it meets password requirements

            // Create the request object with all required data (mimicking the normal signup flow)
            $signupRequest = new Request([
                'tenant' => $username,
                'name' => $googleUser->getName() ?: $username,
                'email' => $googleUser->getEmail(),
                'password' => $randomPassword,
                'company_name' => $username,
                'phone_number' => '',
                'package_id' => $packageId,
                'subscription_type' => 'free trial',
                'price' => 0,
                'google_id' => $googleUser->getId(),
            ]);

            // Skip welcome email inside createTenant; we send it explicitly after so it always runs for Google signup
            $signupRequest->merge(['skip_welcome_email' => true]);

            // Create tenant using the existing createTenant method (same as regular signup)
            $this->createTenant($signupRequest);

            // Always send tenant registration email for Google signup (uses superadmin email template when configured)
            $this->sendTenantWelcomeEmail($signupRequest);

            // Clear session data
            Session::forget('google_signup_username');
            Session::forget('google_signup_package_id');
            Session::forget('google_auth_type');

            // Redirect to the tenant's subdomain (same behavior as regular signup)
            $redirectUrl = 'https://' . $username . '.' . env('CENTRAL_DOMAIN');
            
            return redirect()->away($redirectUrl);

        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            return redirect()->route('onboarding')->with('error', 'Authentication failed. Please try again.');
        } catch (\Exception $e) {
            \Log::error('Google signup error: ' . $e->getMessage());
            return redirect()->route('onboarding')->with('error', 'An error occurred during signup. Please try again.');
        }
    }

    /**
     * Handle Google callback for tenant LOGIN
     * Creates a secure token and redirects to tenant subdomain
     */
    protected function handleTenantLoginCallback(Request $request)
    {
        try {
            // Get Google user info
            $googleUser = Socialite::driver('google')->user();
            
            // Retrieve tenant from session
            $tenant = Session::get('google_login_tenant');

            if (!$tenant) {
                return redirect('/')->with('error', 'Session expired. Please try again.');
            }

            // Generate a secure one-time token
            $token = Str::random(64);
            $email = $googleUser->getEmail();

            // Store token in landlord database (shared between main domain and tenants)
            $this->storeGoogleLoginToken($token, [
                'email' => $email,
                'tenant' => $tenant,
                'google_id' => $googleUser->getId(),
            ]);

            // Clear session data
            Session::forget('google_login_tenant');
            Session::forget('google_auth_type');

            // Redirect to tenant subdomain with the token
            $redirectUrl = 'https://' . $tenant . '.' . env('CENTRAL_DOMAIN') . '/auth/google/complete?token=' . $token;
            
            return redirect()->away($redirectUrl);

        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            $tenant = Session::get('google_login_tenant');
            Session::forget('google_login_tenant');
            Session::forget('google_auth_type');
            
            if ($tenant) {
                return redirect()->away('https://' . $tenant . '.' . env('CENTRAL_DOMAIN') . '/login')->with('error', 'Authentication failed. Please try again.');
            }
            return redirect('/')->with('error', 'Authentication failed. Please try again.');
        } catch (\Exception $e) {
            \Log::error('Google tenant login error: ' . $e->getMessage());
            $tenant = Session::get('google_login_tenant');
            Session::forget('google_login_tenant');
            Session::forget('google_auth_type');
            
            if ($tenant) {
                return redirect()->away('https://' . $tenant . '.' . env('CENTRAL_DOMAIN') . '/login')->with('error', 'An error occurred. Please try again.');
            }
            return redirect('/')->with('error', 'An error occurred during login. Please try again.');
        }
    }
}

