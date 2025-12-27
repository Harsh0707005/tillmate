<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\Auth\GoogleAuthController;

class TenantGoogleAuthController extends Controller
{
    /**
     * Redirect user to main domain for Google OAuth
     * This proxies the request through the main domain since Google doesn't support wildcard subdomains
     */
    public function redirectToGoogle()
    {
        // Get current subdomain
        $currentDomain = request()->getHost();
        $centralDomain = env('CENTRAL_DOMAIN');
        
        // Extract tenant subdomain
        $tenant = str_replace('.' . $centralDomain, '', $currentDomain);
        
        // Redirect to main domain with tenant parameter
        $redirectUrl = 'https://' . $centralDomain . '/auth/google/tenant-login?tenant=' . urlencode($tenant);
        
        return redirect()->away($redirectUrl);
    }

    /**
     * Complete Google login after redirect from main domain
     * Validates the token and logs the user in
     */
    public function completeGoogleLogin(Request $request)
    {
        try {
            $token = $request->query('token');
            
            if (!$token) {
                return redirect()->route('login')->with('error', 'Invalid request. Please try again.');
            }

            // Retrieve token data from landlord database
            $tokenData = GoogleAuthController::getAndDeleteGoogleLoginToken($token);
            
            if (!$tokenData) {
                return redirect()->route('login')->with('error', 'Login link expired. Please try again.');
            }

            // Verify the token is for this tenant
            $currentDomain = request()->getHost();
            $centralDomain = env('CENTRAL_DOMAIN');
            $currentTenant = str_replace('.' . $centralDomain, '', $currentDomain);
            
            if ($tokenData['tenant'] !== $currentTenant) {
                return redirect()->route('login')->with('error', 'Invalid request. Please try again.');
            }

            $email = $tokenData['email'];
            
            // Find user by email in the tenant's database
            $user = User::where('email', $email)
                        ->where('is_active', true)
                        ->where('is_deleted', false)
                        ->first();
            
            if (!$user) {
                return redirect()->route('login')->with('error', 'No account found with this email (' . $email . '). Please contact your administrator or use email/password login.');
            }
            
            // Log the user in
            Auth::login($user, true);
            
            // Redirect to dashboard
            return redirect()->intended('/dashboard');

        } catch (\Exception $e) {
            \Log::error('Google login complete error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'An error occurred during login. Please try again.');
        }
    }
}

