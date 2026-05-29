<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use DB;
use Cache;
use App\Models\User;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class OnboardingController extends Controller
{
    public function welcome()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();

        if (\App\Support\CashierAccess::isPosOnlyCashier($user)) {
            return redirect(\App\Support\CashierAccess::posUrl());
        }

        if ($user->onboarding_completed == true) {
            return redirect('/dashboard');
        }
        
        $general_setting = Cache::remember('general_setting', 60*60*24*365, function () {
            return DB::table('general_settings')->latest()->first();
        });
        
        $theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
        
        return view('backend.onboarding.welcome', compact('general_setting', 'theme'));
    }
    
    public function step($step)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();

        if (\App\Support\CashierAccess::isPosOnlyCashier($user)) {
            return redirect(\App\Support\CashierAccess::posUrl());
        }

        if ($user->onboarding_completed == true) {
            return redirect('/dashboard');
        }
        
        $general_setting = Cache::remember('general_setting', 60*60*24*365, function () {
            return DB::table('general_settings')->latest()->first();
        });
        
        $theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
        
        $validSteps = [1, 2, 3, 4];
        if (!in_array($step, $validSteps)) {
            return redirect()->route('onboarding.welcome');
        }
        
        // For steps 3 and 4, use placeholder views for now
        if ($step == 3 || $step == 4) {
            return view('backend.onboarding.step' . $step, compact('general_setting', 'theme', 'step', 'user'));
        }
        
        return view('backend.onboarding.step' . $step, compact('general_setting', 'theme', 'step', 'user'));
    }
    
    public function updateStep(Request $request, $step)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $user = Auth::user();
        
        switch ($step) {
            case 1: // Profile Setup
                $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'phone' => 'required|string|max:20',
                    'password' => 'nullable|min:8|confirmed',
                ]);
                
                // Update user name (combine first and last)
                $user->name = $request->first_name . ' ' . $request->last_name;
                // Combine country code with phone number
                $phone = $request->phone;
                if ($request->filled('country_code')) {
                    $phone = $request->country_code . ' ' . $phone;
                }
                $user->phone = $phone;
                
                if ($request->filled('password')) {
                    $user->password = bcrypt($request->password);
                }
                
                // Handle profile photo upload
                if ($request->hasFile('profile_photo')) {
                    $file = $request->file('profile_photo');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('images'), $filename);
                    // Only set image if the column exists in the database
                    if (Schema::hasColumn('users', 'image')) {
                        $user->image = $filename;
                    }
                }
                
                $user->save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully',
                    'next_step' => 2
                ]);
                
            case 2: // Business Information
                $request->validate([
                    'company_name' => 'required|string|max:255',
                    'currency' => 'nullable|string|max:10',
                    'business_logo' => 'nullable|image|mimes:png,jpg,jpeg|max:10240',
                ]);
                
                $user->company_name = $request->company_name;
                $user->save();
                
                // Update general settings if needed
                $general_setting = GeneralSetting::latest()->first();
                if ($general_setting) {
                    $general_setting->site_title = $request->company_name;
                    if ($request->filled('currency')) {
                        $general_setting->currency = $request->currency;
                    }
                    
                    // Handle logo upload
                    if ($request->hasFile('business_logo')) {
                        $file = $request->file('business_logo');
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path('logo'), $filename);
                        $general_setting->site_logo = $filename;
                    }
                    
                    $general_setting->save();
                    Cache::forget('general_setting');
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Business information updated successfully',
                    'next_step' => 3
                ]);
                
            case 3: // POS Settings
                // Store POS settings in general_settings or user preferences
                $general_setting = GeneralSetting::latest()->first();
                if ($general_setting) {
                    // Update currency if provided
                    if ($request->filled('currency')) {
                        $general_setting->currency = $request->currency;
                    }
                    $general_setting->save();
                    Cache::forget('general_setting');
                }

                return response()->json([
                    'success' => true,
                    'message' => 'POS settings updated successfully',
                    'next_step' => 4
                ]);
                
            case 4: // Payment Setup
                // Mark onboarding as completed
                $user->onboarding_completed = true;
                $user->save();
                
                $request->session()->put('onboarding_completed', true);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Onboarding completed successfully',
                    'redirect' => '/dashboard'
                ]);
                
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid step'
                ], 400);
        }
    }
    
    public function skip()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();
        // Mark onboarding as completed (which also means skipped) - never show again
        $user->onboarding_completed = true;
        $user->save();
        
        session(['onboarding_completed' => true]);
        
        if (\App\Support\CashierAccess::isPosOnlyCashier($user)) {
            return redirect(\App\Support\CashierAccess::posUrl());
        }

        return redirect('/dashboard');
    }
}

