<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Mail\ResetCodeMail;

class CustomPasswordResetController extends Controller
{
    /**
     * Show the forgot password form.
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send the 6-digit verification code to the user's email.
     */
    public function sendVerificationCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'We couldn’t find that email address.',
        ]);

        $code = rand(100000, 999999);

        // Delete expired codes (older than 3 minutes)
        DB::table('password_reset_codes')->where('created_at', '<', Carbon::now()->subMinutes(3))->delete();

        DB::table('password_reset_codes')->updateOrInsert(
            ['email' => $request->email],
            ['code' => $code, 'created_at' => now()]
        );

        Mail::to($request->email)->send(new ResetCodeMail($code));

        // Set both email and flag in session to allow access to verify page
        session([
            'email' => $request->email,
            'email_verified_for_reset' => true,
        ]);

        return redirect()->route('password.verify.form')->with('status', 'A verification code has been sent to your email.');
    }

    /**
     * Show the verification code input form.
     * Require that user came from email submit by checking session flag.
     */
    public function showVerifyForm()
    {
        // Require email_verified_for_reset flag to prevent direct URL access
        if (!session('email_verified_for_reset') || !session('email')) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Please enter your email address first.'
            ]);
        }

        return view('auth.verify-reset-code', ['email' => session('email')]);
    }

    /**
     * Resend the 6-digit code.
     */
    public function resendCode(Request $request)
    {
        $email = $request->email ?? session('email');

        if (!$email) {
            return redirect()->route('password.request');
        }

        $code = rand(100000, 999999);

        // Delete expired codes (older than 3 minutes)
        DB::table('password_reset_codes')->where('created_at', '<', Carbon::now()->subMinutes(3))->delete();

        DB::table('password_reset_codes')->updateOrInsert(
            ['email' => $email],
            ['code' => $code, 'created_at' => now()]
        );

        Mail::to($email)->send(new ResetCodeMail($code));

        session(['email' => $email]);

        return redirect()->route('password.verify.form')->with('status', 'A new verification code has been sent.');
    }

    /**
     * Handle the submitted verification code.
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
        ]);

        // Delete expired codes (older than 3 minutes)
        DB::table('password_reset_codes')->where('created_at', '<', Carbon::now()->subMinutes(3))->delete();

        $record = DB::table('password_reset_codes')->where('email', $request->email)->first();

        if (!$record || $record->code !== $request->code) {
            return back()->withErrors(['code' => 'Invalid or expired code']);
        }

        session(['password_reset_email' => $request->email]);

        return redirect()->route('password.reset.form');
    }

    /**
     * Show the reset password form.
     */
    public function showResetForm()
    {
        if (!session('password_reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password');
    }

    /**
     * Final password reset.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
                'confirmed'
            ],
        ], [
            'password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
            'password.confirmed' => 'Passwords do not match.',
        ]);

        $email = session('password_reset_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('password.request')->withErrors(['email' => 'User not found']);
        }

        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'New password must be different from your current password.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_reset_codes')->where('email', $email)->delete();

        session()->forget('password_reset_email');
        session()->forget('email');
        session()->forget('email_verified_for_reset');

        return redirect('/login')->with('status', 'Password reset successful!');
    }
}
