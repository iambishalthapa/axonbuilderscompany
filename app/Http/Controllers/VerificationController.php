<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class VerificationController extends Controller
{
    // Show the verification code form
    public function showCodeForm()
    {
        if (Auth::user()->email_verified_at) {
            return redirect()->route('dashboard');
        }
        return view('auth.verify-code');
    }

    // Handle code submission
    public function submitCode(Request $request)
    {
        $request->validate([
            'verification_code' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();

        if ($user->verification_code === $request->verification_code) {
            $user->email_verified_at = Carbon::now();
            $user->verification_code = null;
            $user->save();

            return redirect()->route('dashboard')->with('status', 'Email verified successfully!');
        }

        return back()->withErrors(['verification_code' => 'The verification code is incorrect.']);
    }

    // Resend verification code
    public function resendCode()
    {
        $user = Auth::user();

        if ($user->email_verified_at) {
            return redirect()->route('dashboard');
        }

        $user->verification_code = rand(100000, 999999);
        $user->save();

        // Send code via email (basic example)
        Mail::raw("Your verification code is: {$user->verification_code}", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Email Verification Code');
        });

        return back()->with('status', 'A new verification code has been sent to your email.');
    }
}
