<?php
use App\Models\Service;
use App\Models\Project;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Auth\CustomPasswordResetController;

Route::middleware('guest')->group(function () {


    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

   

Route::get('/', [ProjectController::class, 'index']);
Route::get('forgot-password', [CustomPasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('forgot-password', [CustomPasswordResetController::class, 'sendVerificationCode'])->name('password.email');

Route::get('verify-reset-code', [CustomPasswordResetController::class, 'showVerifyForm'])->name('password.verify.form');
Route::post('verify-reset-code', [CustomPasswordResetController::class, 'verifyCode'])->name('password.verifyCode');

Route::get('reset-password', [CustomPasswordResetController::class, 'showResetForm'])->name('password.reset.form');
Route::post('reset-password', [CustomPasswordResetController::class, 'resetPassword'])->name('password.reset');

Route::post('resend-reset-code', [CustomPasswordResetController::class, 'resendCode'])->name('password.resend');


});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
    
});
