<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\TenantInfo;
use App\Models\landlord\Tenant;
use Illuminate\Http\Request;

/**
 * Tenant signup API for mobile app - mirrors web onboarding flow.
 * These endpoints run on central domain (no tenancy) for creating new stores.
 */
class TenantSignupController extends Controller
{
    use TenantInfo;

    /**
     * Check if username is available (Step 1 of signup)
     */
    public function checkUsername(Request $request)
    {
        $username = $request->input('username');

        if (empty($username)) {
            return response()->json([
                'available' => false,
                'message' => 'Username cannot be empty',
            ]);
        }

        if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
            return response()->json([
                'available' => false,
                'message' => 'Username must contain only letters and numbers',
            ]);
        }

        $tenant = Tenant::find($username);

        if ($tenant) {
            return response()->json([
                'available' => false,
                'message' => 'This username is already taken',
            ]);
        }

        return response()->json([
            'available' => true,
            'message' => 'This username is available',
        ]);
    }

    /**
     * Create tenant (Steps 2+3 - email & password)
     * Mirrors tenant-checkout / createTenant flow from web
     */
    public function register(Request $request)
    {
        $request->validate([
            'tenant' => 'required|string|regex:/^[a-zA-Z0-9]+$/',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
            'company_name' => 'nullable|string',
            'package_id' => 'nullable|integer',
        ]);

        // Double-check username availability
        $tenant = Tenant::find($request->tenant);
        if ($tenant) {
            return response()->json([
                'success' => false,
                'message' => 'This username was taken. Please choose another.',
            ], 422);
        }

        // Password requirements (matching web)
        $password = $request->password;
        if (strlen($password) < 8) {
            return response()->json(['success' => false, 'message' => 'Password must be at least 8 characters'], 422);
        }
        if (!preg_match('/[a-z]/', $password)) {
            return response()->json(['success' => false, 'message' => 'Password must contain a lowercase letter'], 422);
        }
        if (!preg_match('/[A-Z]/', $password)) {
            return response()->json(['success' => false, 'message' => 'Password must contain an uppercase letter'], 422);
        }
        if (!preg_match('/[0-9]/', $password)) {
            return response()->json(['success' => false, 'message' => 'Password must contain a number'], 422);
        }
        if (!preg_match('/[!@#$%]/', $password)) {
            return response()->json(['success' => false, 'message' => 'Password must contain a special character (!@#\$%)'], 422);
        }
        if (preg_match('/\s/', $password)) {
            return response()->json(['success' => false, 'message' => 'Password cannot contain spaces'], 422);
        }

        $signupRequest = new Request([
            'tenant' => $request->tenant,
            'name' => $request->name,
            'email' => $request->email,
            'password' => $password,
            'company_name' => $request->company_name ?? $request->tenant,
            'phone_number' => $request->phone_number ?? '0000000000',
            'package_id' => $request->package_id ?? 1,
            'subscription_type' => 'free trial',
            'price' => 0,
        ]);

        try {
            $this->createTenant($signupRequest);
        } catch (\Exception $e) {
            \Log::error('[API TenantSignup] createTenant failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Failed to create account. Please try again.',
            ], 500);
        }

        $centralDomain = env('CENTRAL_DOMAIN', 'usetillmate.com');
        $redirectUrl = 'https://' . $request->tenant . '.' . $centralDomain;

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully!',
            'redirect_url' => $redirectUrl,
            'tenant_url' => $redirectUrl,
        ]);
    }
}
