<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StaffAuthController extends Controller
{
    /**
     * Show the internal RBAC portal login page (A01).
     */
    public function showLogin(): View
    {
        return view('auth.staff-login');
    }

    /**
     * Authenticate an internal staff member (Admin, Owner, or Karyawan).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'role' => ['required', 'string', 'in:Admin,Owner,Karyawan'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'Silakan pilih peran akses.',
            'role.in' => 'Peran akses tidak valid.',
            'email.required' => 'Email resmi wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email', mb_strtolower($credentials['email']))->first();

        if ($user && ! $user->is_active) {
            return back()
                ->withErrors(['email' => 'Akun staf Anda sedang dinonaktifkan.'])
                ->onlyInput('email', 'role');
        }

        if ($user && ! $user->isStaff()) {
            return back()
                ->withErrors(['email' => 'Akun pelanggan tidak dapat masuk melalui portal internal. Gunakan halaman masuk pelanggan.'])
                ->onlyInput('email', 'role');
        }

        if ($user && $user->role !== $credentials['role']) {
            return back()
                ->withErrors(['role' => 'Peran yang dipilih tidak sesuai dengan hak akses akun ini (' . $user->role . ').'])
                ->onlyInput('email', 'role');
        }

        if (! Auth::attempt([
            'email' => mb_strtolower($credentials['email']),
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi staf salah.'])
                ->onlyInput('email', 'role');
        }

        $request->session()->regenerate();

        return redirect()->route(Auth::user()->dashboardRouteName())
            ->with('status', 'Selamat datang di Portal ' . Auth::user()->role . ', ' . Auth::user()->name . '.');
    }

    /**
     * Show the internal staff password recovery page (A02).
     */
    public function showForgotPassword(): View
    {
        return view('auth.staff-forgot-password');
    }

    /**
     * Handle an internal password recovery request.
     */
    public function sendResetInstruction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'Email akun terdaftar wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        return back()->with(
            'status',
            'Permintaan pemulihan kata sandi untuk ' . $validated['email'] . ' telah dicatat. Silakan periksa Gmail atau hubungi Super Admin.'
        );
    }
}
