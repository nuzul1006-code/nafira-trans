<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    private const ALL_ROLES = [
        User::ROLE_ADMIN,
        User::ROLE_KARYAWAN,
        User::ROLE_OWNER,
        User::ROLE_PELANGGAN,
    ];

    public function index(Request $request): View
    {
        $roleFilter = (string) $request->query('role', 'all');

        $users = User::withCount('bookings')
            ->when(in_array($roleFilter, self::ALL_ROLES, true), fn ($q) => $q->where('role', $roleFilter))
            ->orderByRaw("CASE role WHEN 'Owner' THEN 1 WHEN 'Admin' THEN 2 WHEN 'Karyawan' THEN 3 ELSE 4 END")
            ->orderBy('id')
            ->get();

        return view('admin.pengguna.index', [
            'users' => $users,
            'roleFilter' => $roleFilter,
            'roles' => self::ALL_ROLES,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengguna.form', [
            'account' => new User(['role' => User::ROLE_KARYAWAN, 'is_active' => true]),
            'isEdit' => false,
            'roles' => self::ALL_ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->has('email')) {
            $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'role' => ['required', 'string', Rule::in(self::ALL_ROLES)],
            'is_active' => ['required', 'boolean'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $validated['email'] = mb_strtolower($validated['email']);
        $user = User::create($validated);

        return redirect()->route('admin.pengguna.index')
            ->with('status', "Akun {$user->name} ({$user->role}) berhasil ditambahkan.");
    }

    public function edit(User $pengguna): View
    {
        return view('admin.pengguna.form', [
            'account' => $pengguna,
            'isEdit' => true,
            'roles' => self::ALL_ROLES,
        ]);
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        if ($request->has('email')) {
            $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'role' => ['required', 'string', Rule::in(self::ALL_ROLES)],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($pengguna->id === $request->user()->id && (! $validated['is_active'] || $validated['role'] !== User::ROLE_ADMIN)) {
            return back()->withInput()->withErrors([
                'role' => 'Anda tidak dapat menonaktifkan atau menurunkan hak akses Admin milik sesi Anda sendiri.',
            ]);
        }

        $payload = [
            'name' => $validated['name'],
            'email' => mb_strtolower($validated['email']),
            'no_hp' => $validated['no_hp'] ?? null,
            'role' => $validated['role'],
            'is_active' => (bool) $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $pengguna->update($payload);

        return redirect()->route('admin.pengguna.index')
            ->with('status', "Akun {$pengguna->name} ({$pengguna->role}) berhasil diperbarui.");
    }

    public function toggleActive(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->withErrors([
                'akun' => 'Anda tidak dapat menonaktifkan akun Admin Anda sendiri.',
            ]);
        }

        $pengguna->update(['is_active' => ! $pengguna->is_active]);
        $state = $pengguna->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('status', "Akun {$pengguna->name} berhasil {$state}.");
    }
}
