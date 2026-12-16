<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDriverController;
use App\Http\Controllers\Admin\AdminFleetController;
use App\Http\Controllers\Admin\AdminIncidentController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminScheduleController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BusCatalogController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\MidtransWebhookController;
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

    // Pembayaran Midtrans & E-Invoice (C06a, C06b, C07)
    Route::get('/pemesanan/{booking}/bayar', [CustomerPaymentController::class, 'show'])->name('pembayaran.show');
    Route::post('/pemesanan/{booking}/bayar/simulasi', [CustomerPaymentController::class, 'simulate'])->name('pembayaran.simulasi');
    Route::get('/pemesanan/{booking}/berhasil', [CustomerPaymentController::class, 'success'])->name('pembayaran.sukses');
    Route::get('/pemesanan/{booking}/invoice', [CustomerPaymentController::class, 'invoice'])->name('pemesanan.invoice');
    Route::get('/pemesanan/{booking}/invoice/pdf', [CustomerPaymentController::class, 'downloadPdf'])->name('pemesanan.invoice.pdf');
});

// Webhook notifikasi Midtrans (tanpa auth, diverifikasi signature SHA-512)
Route::post('/api/midtrans/webhook', [MidtransWebhookController::class, 'handle'])->name('midtrans.webhook');

// Portal Internal RBAC (Admin, Owner, Karyawan)
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('armada', AdminFleetController::class)->parameters(['armada' => 'armada']);
    Route::resource('pengemudi', AdminDriverController::class)->parameters(['pengemudi' => 'pengemudi']);
    Route::resource('jadwal', AdminScheduleController::class)->parameters(['jadwal' => 'jadwal']);

    Route::get('/pemesanan', [AdminBookingController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{pemesanan}', [AdminBookingController::class, 'show'])->name('pemesanan.show');
    Route::patch('/pemesanan/{pemesanan}/status', [AdminBookingController::class, 'updateStatus'])->name('pemesanan.status');
    Route::post('/pemesanan/{pemesanan}/verifikasi', [AdminBookingController::class, 'verifyPayment'])->name('pemesanan.verifikasi');
    Route::get('/pemesanan/{pemesanan}/invoice', [AdminBookingController::class, 'invoice'])->name('pemesanan.invoice');
    Route::get('/pemesanan/{pemesanan}/invoice/pdf', [AdminBookingController::class, 'downloadInvoicePdf'])->name('pemesanan.invoice.pdf');

    Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('pembayaran.index');

    Route::resource('pengguna', AdminUserController::class)->only(['index', 'create', 'store', 'edit', 'update'])->parameters(['pengguna' => 'pengguna']);
    Route::patch('/pengguna/{pengguna}/toggle', [AdminUserController::class, 'toggleActive'])->name('pengguna.toggle');

    Route::get('/kejadian', [AdminIncidentController::class, 'index'])->name('kejadian.index');
    Route::get('/kejadian/{kejadian}', [AdminIncidentController::class, 'show'])->name('kejadian.show');
    Route::patch('/kejadian/{kejadian}/status', [AdminIncidentController::class, 'updateStatus'])->name('kejadian.status');
});

Route::middleware(['auth', 'role:Owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [InternalPortalController::class, 'owner'])->name('dashboard');
});

Route::middleware(['auth', 'role:Karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [InternalPortalController::class, 'karyawan'])->name('dashboard');
});
