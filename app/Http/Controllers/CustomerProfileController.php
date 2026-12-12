<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerProfileController extends Controller
{
    /**
     * Display the customer profile & security page (C04).
     */
    public function edit(): View
    {
        return view('pelanggan.profil', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update the authenticated customer's profile information.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $normalizedPhone = preg_replace('/[\s\-]+/', '', (string) $request->input('no_hp'));
        $request->merge(['no_hp' => $normalizedPhone]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['required', 'string', 'regex:/^(08|628)[0-9]{8,11}$/'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'no_hp.regex' => 'Nomor HP harus diawali 08 atau 628 dan terdiri dari 10–13 digit angka.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => mb_strtolower($validated['email']),
            'no_hp' => $validated['no_hp'],
        ]);

        return back()->with('status', 'Perubahan profil berhasil disimpan.');
    }

    /**
     * Update the authenticated customer's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi lama yang Anda masukkan tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => $validated['password'],
        ]);

        return back()->with('status', 'Kata sandi akun berhasil diperbarui.');
    }
}
