<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminProfileController extends Controller
{
    public function editProfile()
    {
        $user = Auth::user();
        return view('admin.editprofile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Basic validation
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255'],
            'new_password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
                'regex:/[a-z]/',      // at least one lowercase
                'regex:/[A-Z]/',      // at least one uppercase
                'regex:/[0-9]/',      // at least one digit
                'regex:/[@$!%*#?&]/', // at least one special char
                function ($attribute, $value, $fail) use ($user) {
                    if ($value && Hash::check($value, $user->password)) {
                        $fail('The new password must be different from the current password.');
                    }
                },
            ],
        ];

        $emailChanged = $request->email !== $user->email;
        $passwordChanged = $request->filled('new_password');

        // If email is changing, require current password for email confirmation
        if ($emailChanged) {
            $rules['current_password_for_email'] = ['required', 'string'];
        }

        $request->validate($rules);

        // If email changed, verify the current password is correct
        if ($emailChanged) {
            if (!Hash::check($request->input('current_password_for_email'), $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password_for_email' => 'The current password is incorrect.'])
                    ->withInput();
            }
        }

        // Prevent using the old email again (this condition seems redundant, but keeping for safety)
        if ($emailChanged && $request->email === $user->email) {
            return redirect()->back()->withErrors(['email' => 'You are already using this email.']);
        }

        if (!$emailChanged && !$passwordChanged) {
            return redirect()->back()->with('status', 'Nothing changed to update.');
        }

        $user->name = $request->name;

        if ($emailChanged || $passwordChanged) {
            $code = random_int(100000, 999999);
            $user->verification_code = (string) $code;
            $user->verification_code_expires_at = now()->addMinutes(3);  // 3 minutes expiry
            $user->last_verification_sent_at = now();
            $user->resend_count = 1;

            if ($emailChanged) {
                $user->new_email = $request->email;
                session(['email' => $request->email]);  // Store new email in session
            } else {
                session(['email' => $user->email]);  // Store current email if password changed
            }

            if ($passwordChanged) {
                session(['pending_password_change' => $request->new_password]);
            }

            $user->save();

            $emailMessage = <<<EOT
Dear {$user->name},

You requested to update your profile information. To proceed, please use the verification code below:

Verification Code: {$code}

This code is valid for 3 minutes. If you didn’t request this change, please contact support immediately.

Thank you,  
Your Admin Team
EOT;

            Mail::raw(
                $emailMessage,
                fn($message) => $message->to($emailChanged ? $request->email : $user->email)
                                       ->subject('Your Verification Code')
            );

            return redirect()->route('admin.verify-code.form')->with('status', 'Verification code sent.');
        }

        $user->save();
        return redirect()->back()->with('status', 'Profile updated successfully.');
    }

    public function showVerificationForm()
    {
        // Pass email from session to view for resend form hidden input
        $email = session('email', Auth::user()->email);
        return view('admin.verifycode', compact('email')); 
    }

    public function verifyCode(Request $request)
    {
        $request->validate(['verification_code' => 'required|digits:6']);
        $user = Auth::user();

        // Check if code expired or invalid
        if (
            !$user->verification_code ||
            !$user->verification_code_expires_at ||
            now()->gt($user->verification_code_expires_at) ||
            $user->verification_code !== $request->verification_code
        ) {
            // Clear expired or invalid code data
            if ($user->verification_code_expires_at && now()->gt($user->verification_code_expires_at)) {
                $this->clearVerificationData($user);
            }

            return back()->withErrors(['verification_code' => 'Invalid or expired verification code.']);
        }

        // Code valid - update email and/or password
        if ($user->new_email) {
            $user->email = $user->new_email;
            $user->new_email = null;
        }

        if (session()->has('pending_password_change')) {
            $user->password = Hash::make(session('pending_password_change'));
            session()->forget('pending_password_change');
        }

        $this->clearVerificationData($user);

        // Clear email session after success
        session()->forget('email');

        return redirect()->route('admin.editprofile')->with('status', 'Update successful.');
    }

    public function resendVerificationCode(Request $request)
    {
        $user = Auth::user();

        if (!$user->verification_code) {
            return back()->withErrors(['resend' => 'No verification in progress.']);
        }

        // Limit resends to 6 per day
        if ($user->resend_count >= 6 && $user->last_verification_sent_at && $user->last_verification_sent_at->isToday()) {
            return back()->withErrors(['resend' => 'You have reached the 6 resend limit today.']);
        }

        $code = random_int(100000, 999999);
        $user->verification_code = (string) $code;
        $user->verification_code_expires_at = now()->addMinutes(3); // 3 minutes expiry
        $user->last_verification_sent_at = now();

        // Reset count if new day
        if (!$user->last_verification_sent_at->isToday()) {
            $user->resend_count = 1;
        } else {
            $user->resend_count = ($user->resend_count ?? 0) + 1;
        }

        $user->save();

        session(['email' => $user->new_email ?: $user->email]); // keep email in session for resend form

        $emailMessage = <<<EOT
Hello {$user->name},

As requested, here is your new verification code:

Verification Code: {$code}

This code will expire in 3 minutes. If you did not request this, please ignore this email.

Best regards,  
Your Admin Team
EOT;

        Mail::raw(
            $emailMessage,
            fn($message) => $message->to($user->new_email ?: $user->email)
                                    ->subject('Your New Verification Code')
        );

        return back()->with('status', 'Verification code resent.');
    }

    protected function clearVerificationData($user)
    {
        $user->verification_code = null;
        $user->verification_code_expires_at = null;
        $user->new_email = null;
        $user->resend_count = 0;
        $user->last_verification_sent_at = null;
        $user->save();
    }
}
