<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use DB;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the reset password form (same UI as login page).
     */
    public function showResetForm(Request $request)
    {
        $token = $request->route()->parameter('token');
        $email = $request->email;
        $general_setting = DB::table('general_settings')->latest()->first();
        return view('backend.auth.passwords.reset', [
            'token' => $token,
            'email' => $email,
            'general_setting' => $general_setting,
        ]);
    }
}
