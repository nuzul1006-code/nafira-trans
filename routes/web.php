<?php

use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BusCatalogController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\InternalPortalController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Publik (G01 - G04)
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/armada', [BusCatalogController::class, 'index'])->name('armada.index');
Route::get('/armada/{bus}', [BusCatalogController::class, 'show'])->name('armada.show');
Route::get('/kalender', [BusCatalogController::class, 'kalender'])->name('kalender.index');
Route::get('/api/kalender/events', [BusCatalogController::class, 'events'])->name('kalender.events');

// Autentikasi Guest (C01, C01b, C02, A01, A02)
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');

    Route::get('/auth/google', [CustomerAuthController::class, 'showGooglePicker'])->name('auth.google');
    Route::post('/auth/google/select', [CustomerAuthController::class, 'handleGoogleSelect'])->name('auth.google.select');

    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetInstruction'])->name('password.email');

    Route::get('/portal/login', [StaffAuthController::class, 'showLogin'])->name('staff.login');
    Route::post('/portal/login', [StaffAuthController::class, 'login'])->name('staff.login.submit');
    Route::get('/portal/forgot-password', [StaffAuthController::class, 'showForgotPassword'])->name('staff.password.request');
    Route::post('/portal/forgot-password', [StaffAuthController::class, 'sendResetInstruction'])->name('staff.password.email');
});

Route::post('/logout', [CustomerAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Pelanggan (C04 + Dashboard)
Route::middleware(['auth', 'role:Pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/beranda', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [CustomerProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [CustomerProfileController::class, 'updateProfile'])->name('profil.update');
    Route::put('/profil/password', [CustomerProfileController::class, 'updatePassword'])->name('profil.password');

    // Pemesanan (C05, C08)
    Route::get('/pemesanan', [BookingController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/baru', [BookingController::class, 'create'])->name('pemesanan.create');
    Route::get('/pemesanan/ketersediaan', [BookingController::class, 'availability'])->name('pemesanan.availability');
    Route::post('/pemesanan', [BookingController::class, 'store'])->name('pemesanan.store');
    Route::get('/pemesanan/{booking}', [BookingController::class, 'show'])->name('pemesanan.show');
    Route::post('/pemesanan/{booking}/batal', [BookingController::class, 'cancel'])->name('pemesanan.cancel');
});

// Portal Internal RBAC (Admin, Owner, Karyawan)
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [InternalPortalController::class, 'admin'])->name('dashboard');
});

Route::middleware(['auth', 'role:Owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [InternalPortalController::class, 'owner'])->name('dashboard');
});

Route::middleware(['auth', 'role:Karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [InternalPortalController::class, 'karyawan'])->name('dashboard');
});
