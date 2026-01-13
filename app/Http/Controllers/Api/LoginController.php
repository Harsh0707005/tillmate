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
use Laravel\Sanctum\PersonalAccessToken;

class LoginController extends Controller
{
    /**
     * Check license and generate mobile token
     */
    public function checkLicense(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'install_url' => 'required|url',
            'app_key' => 'required|string',
        ]);

        if ($validator->fails()) {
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
        }

        // Validate app key
        if ($app_key !== $request->app_key) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid app key'
            ], 401);
        }

        // Generate a new mobile token
        $token = Str::random(60);
        $hashedToken = Hash::make($token);

        // Store the token
        MobileToken::create([
            'name' => $request->input('device_name', 'Mobile Device'),
            'ip' => $request->ip(),
            'location' => $request->input('location', ''),
            'token' => $hashedToken,
            'is_active' => true,
            'last_active' => now(),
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
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $fieldType = filter_var($request->name, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        
        $user = User::where($fieldType, $request->name)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Create Sanctum token
        $token = $user->createToken('mobile-app')->plainTextToken;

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

