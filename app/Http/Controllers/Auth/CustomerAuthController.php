<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    /**
     * Show the customer login page (C01).
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate an existing user using email and password.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = mb_strtolower($credentials['email']);
        $user = User::where('email', $email)->first();

        if ($user && ! $user->is_active) {
            return back()
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan dan tidak dapat digunakan.'])
                ->onlyInput('email');
        }

        if ($user && $user->isStaff()) {
            return back()
                ->withErrors(['email' => 'Akun staf (' . $user->role . ') tidak dapat masuk melalui portal pelanggan. Silakan gunakan halaman Masuk Portal Staf.'])
                ->onlyInput('email');
        }

        if (! Auth::attempt(['email' => $email, 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route(Auth::user()->dashboardRouteName()))
            ->with('status', 'Berhasil masuk sebagai ' . Auth::user()->name . '.');
    }

    /**
     * Show the customer registration page (C02).
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new customer account and sign them in.
     */
    public function register(Request $request): RedirectResponse
    {
        $normalizedPhone = preg_replace('/[\s\-]+/', '', (string) $request->input('no_hp'));
        $request->merge(['no_hp' => $normalizedPhone]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'regex:/^(08|628)[0-9]{8,11}$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk dengan akun Anda.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'no_hp.regex' => 'Nomor HP harus diawali 08 atau 628 dan terdiri dari 10–13 digit angka.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => mb_strtolower($validated['email']),
            'no_hp' => $validated['no_hp'],
            'password' => $validated['password'],
            'role' => User::ROLE_PELANGGAN,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('pelanggan.dashboard'))
            ->with('status', 'Pendaftaran berhasil! Selamat datang di Nafira Trans, ' . $user->name . '.');
    }

    /**
     * Show the Google OAuth account picker screen (C01b).
     */
    public function showGooglePicker(Request $request): View
    {
        $googleAccounts = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'initials' => 'BS',
                'badge_class' => 'bg-light-primary',
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'sitirahma@gmail.com',
                'initials' => 'SR',
                'badge_class' => 'bg-status-blue-text',
            ],
        ];

        return view('auth.google-picker', [
            'googleAccounts' => $googleAccounts,
            'source' => $request->query('from', 'login'),
        ]);
    }

    /**
     * Authenticate or register a customer from the Google account picker.
     */
    public function handleGoogleSelect(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:100'],
            'name' => ['nullable', 'string', 'max:100'],
        ], [
            'email.required' => 'Silakan masukkan alamat Gmail Anda.',
            'email.email' => 'Format alamat email Google tidak valid.',
        ]);

        $email = mb_strtolower($validated['email']);
        $fallbackName = Str::headline(Str::before($email, '@'));
        $name = trim((string) ($validated['name'] ?? '')) ?: $fallbackName;

        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'role' => User::ROLE_PELANGGAN,
                'google_id' => 'google-' . Str::slug($email),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
        } else {
            if (! $user->is_active) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun Google ini sedang dinonaktifkan dan tidak dapat digunakan.']);
            }

            if ($user->isStaff()) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun staf (' . $user->role . ') tidak dapat masuk melalui portal pelanggan atau Google. Silakan gunakan halaman Masuk Portal Staf.']);
            }

            if (! $user->google_id) {
                $user->forceFill([
                    'google_id' => 'google-' . Str::slug($email),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route($user->dashboardRouteName()))
            ->with('status', 'Berhasil masuk dengan akun Google (' . $user->email . ').');
    }

    /**
     * Show the forgot password form.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle a forgot password request.
     */
    public function sendResetInstruction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $exists = User::where('email', mb_strtolower($validated['email']))->exists();

        $message = $exists
            ? 'Instruksi reset kata sandi telah dicatat untuk ' . $validated['email'] . '. (Mode pengembangan lokal: silakan hubungi Admin Nafira Trans atau daftar ulang jika diperlukan.)'
            : 'Jika email tersebut terdaftar di Nafira Trans, instruksi reset kata sandi akan dikirimkan ke kotak masuk Anda.';

        return back()->with('status', $message);
    }

    /**
     * Log the authenticated user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('status', 'Anda telah keluar dari akun Nafira Trans.');
    }
}
