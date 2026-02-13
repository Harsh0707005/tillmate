<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\MailSetting;
use App\Traits\MailInfo;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use DB;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails, MailInfo;

    public function __construct()
    {
        $this->middleware('guest')->except('sendResetLinkApi');
    }

    /**
     * Show the forgot password form (same UI as login page).
     */
    public function showLinkRequestForm()
    {
        $general_setting = DB::table('general_settings')->latest()->first();
        return view('backend.auth.passwords.email', compact('general_setting'));
    }

    /**
     * Send a reset link to the given user.
     * Uses tenant mail settings if configured, and catches mail failures with a user-friendly message.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $this->validateEmail($request);

        // Use tenant's mail settings if configured (avoids "550 Relaying denied" when app SMTP is not set for relay)
        $mail_setting = MailSetting::latest()->first();
        if ($mail_setting) {
            $this->setMailInfo($mail_setting);
        }

        try {
            $response = $this->broker()->sendResetLink(
                $this->credentials($request)
            );

            if ($response == Password::RESET_LINK_SENT) {
                return $this->sendResetLinkResponse($request, $response);
            }

            return $this->sendResetLinkFailedResponse($request, $response);
        } catch (\Throwable $e) {
            Log::error('Password reset link mail failed', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $message = __('We could not send the password reset link. Please check that your email is correct, or contact your administrator to verify mail settings.');

            if ($request->wantsJson()) {
                return response()->json(['email' => [$message]], 422);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $message]);
        }
    }

    /**
     * API: Send password reset link (for mobile app). Expects JSON { "email": "..." }. Returns JSON.
     */
    public function sendResetLinkApi(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $mail_setting = MailSetting::latest()->first();
        if ($mail_setting) {
            $this->setMailInfo($mail_setting);
        }

        try {
            $response = $this->broker()->sendResetLink(
                $this->credentials($request)
            );

            if ($response == Password::RESET_LINK_SENT) {
                return response()->json([
                    'success' => true,
                    'message' => __('We have e-mailed your password reset link!'),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => trans($response),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Password reset link mail failed (API)', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => __('We could not send the password reset link. Please check your email or contact your administrator.'),
            ], 500);
        }
    }
}
