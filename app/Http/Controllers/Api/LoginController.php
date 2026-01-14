<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use App\Models\MobileToken;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;

class LoginController extends Controller
{
    /**
     * Check license and generate mobile token
     */
    public function checkLicense(Request $request)
    {
        Log::info('[API] checkLicense called', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'install_url' => $request->input('install_url'),
            'app_key_provided' => $request->input('app_key') ? 'yes' : 'no',
            'device_name' => $request->input('device_name'),
        ]);

        $validator = Validator::make($request->all(), [
            'install_url' => 'required|url',
            'app_key' => 'required|string',
        ]);

        if ($validator->fails()) {
            Log::warning('[API] checkLicense validation failed', [
                'errors' => $validator->errors()->toArray()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data',
                'errors' => $validator->errors()
            ], 400);
        }

        $general_setting = GeneralSetting::latest()->first();
        
        // Use default app key "000000" if not configured
        $app_key = '000000';
        if ($general_setting && $general_setting->app_key) {
            $app_key = $general_setting->app_key;
        } elseif ($general_setting) {
            // Set default app key if general_setting exists but app_key is empty
            $general_setting->app_key = $app_key;
            $general_setting->save();
            Log::info('[API] checkLicense: Set default app_key to 000000');
        }

        Log::info('[API] checkLicense: App key validation', [
            'expected_key' => $app_key,
            'provided_key' => $request->app_key,
            'match' => $app_key === $request->app_key
        ]);

        // Validate app key
        if ($app_key !== $request->app_key) {
            Log::warning('[API] checkLicense: Invalid app key', [
                'expected' => $app_key,
                'provided' => $request->app_key
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Invalid app key'
            ], 401);
        }

        // Generate a new mobile token
        $token = Str::random(60);
        $hashedToken = Hash::make($token);

        // Store the token
        $mobileToken = MobileToken::create([
            'name' => $request->input('device_name', 'Mobile Device'),
            'ip' => $request->ip(),
            'location' => $request->input('location', ''),
            'token' => $hashedToken,
            'is_active' => true,
            'last_active' => now(),
        ]);

        Log::info('[API] checkLicense: Success - Mobile token created', [
            'token_id' => $mobileToken->id,
            'token_preview' => substr($token, 0, 10) . '...',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'License verified successfully',
            'data' => [
                'token' => $token
            ]
        ]);
    }

    /**
     * Login user via API
     */
    public function login(Request $request)
    {
        Log::info('[API] login called', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'name' => $request->input('name'),
            'has_password' => $request->input('password') ? 'yes' : 'no',
            'mobile_token_present' => $request->query('token') ? 'yes' : 'no',
        ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            Log::warning('[API] login validation failed', [
                'errors' => $validator->errors()->toArray()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $fieldType = filter_var($request->name, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        
        Log::info('[API] login: Searching user', [
            'field_type' => $fieldType,
            'field_value' => $request->name,
        ]);

        $user = User::where($fieldType, $request->name)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->first();

        if (!$user) {
            Log::warning('[API] login: User not found or inactive', [
                'field_type' => $fieldType,
                'field_value' => $request->name,
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        $passwordValid = Hash::check($request->password, $user->password);
        Log::info('[API] login: Password check', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'password_valid' => $passwordValid,
        ]);

        if (!$passwordValid) {
            Log::warning('[API] login: Invalid password', [
                'user_id' => $user->id,
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Create Sanctum token
        $token = $user->createToken('mobile-app')->plainTextToken;

        // Verify token was created and stored
        $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
        Log::info('[API] login: Success - Token created', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'token_preview' => substr($token, 0, 20) . '...',
            'token_stored' => $accessToken ? 'yes' : 'no',
            'token_id' => $accessToken ? $accessToken->id : null,
            'tokenable_id' => $accessToken ? $accessToken->tokenable_id : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role_id' => $user->role_id,
                ]
            ]
        ]);
    }
}

