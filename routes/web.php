<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticationController;

Route::middleware('guest')->group( function(){
    Route::get('/', [AuthenticationController::class, 'loginForm'])->name('login-form');
    Route::get('/register', [AuthenticationController::class, 'registerForm'])->name('register-form');
    Route::post('/login', [AuthenticationController::class, 'login'])->name('login');
    Route::post('/register', [AuthenticationController::class, 'register'])->name('register');
});



Route::middleware('auth')->group( function(){
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');
});

// Email Verification Route

Route::get('/email/verify', [AuthenticationController::class, 'emailform'])->middleware(['auth'])->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [AuthenticationController::class, 'verify'])->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/verification-notification', [AuthenticationController::class, 'resend'])->middleware(['auth', 'throttle:6,1'])->name('verification.send');

//Password Reset

Route::get('/forgot-password', [AuthenticationController::class, 'submitform'])->name('password.request');
Route::post('/forgot', [AuthenticationController::class, 'sendResetLinkEmail'])->name('password.email');
Route::post('/reset-password', [AuthenticationController::class, 'reset'])->name('password.update');
Route::get('/reset-password/{token}', [AuthenticationController::class, 'resetform'])->name('password.reset');  