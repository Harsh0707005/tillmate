<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use DB;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails;

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the forgot password form (same UI as login page).
     */
    public function showLinkRequestForm()
    {
        $general_setting = DB::table('general_settings')->latest()->first();
        return view('backend.auth.passwords.email', compact('general_setting'));
    }
}
