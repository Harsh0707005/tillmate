<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Roles;
use App\Models\CustomerGroup;
use App\Models\Biller;
use App\Models\Warehouse;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Sanctum\PersonalAccessToken;

class RegisterController extends Controller
{
    /**
     * Get registration form data
     */
    public function getRegistrationFormData(Request $request)
    {
        $roles = Roles::where('is_active', true)->get(['id', 'name']);
        $customer_groups = CustomerGroup::where('is_active', true)->get(['id', 'name']);
        $billers = Biller::where('is_active', true)->get(['id', 'name']);
        $warehouses = Warehouse::where('is_active', true)->get(['id', 'name']);
        $general_setting = GeneralSetting::latest()->first();

        return response()->json([
            'success' => true,
            'roles' => $roles,
            'customer_groups' => $customer_groups,
            'billers' => $billers,
            'warehouses' => $warehouses,
            'general_settings' => $general_setting ? [
                'site_title' => $general_setting->site_title,
                'company_name' => $general_setting->company_name,
            ] : null
        ]);
    }

    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:users',
            'email' => [
                'email',
                'max:255',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('is_deleted', false);
                }),
            ],
            'password' => 'required|string|confirmed|min:6',
            'phone_number' => 'nullable|string',
            'company_name' => 'nullable|string',
            'role_id' => 'required|exists:roles,id',
            'biller_id' => 'nullable|exists:billers,id',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'customer_name' => 'required_if:role_id,5|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $data = $request->all();
        $data['is_active'] = false; // New registrations need approval

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone_number'] ?? null,
            'company_name' => $data['company_name'] ?? null,
            'role_id' => $data['role_id'],
            'biller_id' => $data['biller_id'] ?? null,
            'warehouse_id' => $data['warehouse_id'] ?? null,
            'is_active' => $data['is_active'],
            'is_deleted' => false,
            'password' => bcrypt($data['password']),
        ]);

        // If customer role, create customer record
        if ($data['role_id'] == 5) {
            Customer::create([
                'name' => $data['customer_name'],
                'email' => $data['email'] ?? null,
                'phone_number' => $data['phone_number'] ?? null,
                'user_id' => $user->id,
                'customer_group_id' => $data['customer_group_id'] ?? null,
                'is_active' => true,
            ]);
        }

        // Create Sanctum token for immediate login
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registration successful. Please wait for admin approval.',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role_id' => $user->role_id,
                    'is_active' => $user->is_active,
                ]
            ]
        ]);
    }
}

