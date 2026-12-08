<?php

use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');

    Route::get('/auth/google', [CustomerAuthController::class, 'showGooglePicker'])->name('auth.google');
    Route::post('/auth/google/select', [CustomerAuthController::class, 'handleGoogleSelect'])->name('auth.google.select');

    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetInstruction'])->name('password.email');
});

Route::middleware('auth')->group(function () {
    Route::get('/pelanggan/beranda', [CustomerDashboardController::class, 'index'])->name('pelanggan.dashboard');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
});
