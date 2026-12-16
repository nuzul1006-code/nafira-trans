@extends('layouts.admin')

@section('title', 'Pelanggan & Akun Staf — Admin Nafira Trans')
@section('admin_menu', 'pengguna')
@section('breadcrumb', 'Pelanggan & Akun Staf')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Manajemen Akses RBAC</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Kelola Pelanggan &amp; Akun Staf</h1>
    </div>
    <a href="{{ route('admin.pengguna.create') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
      <span>+ Tambah Akun Staf</span>
    </a>
  </div>

  <div class="flex flex-wrap items-center gap-gutter-sm">
    <a href="{{ route('admin.pengguna.index') }}" class="px-4 py-2 rounded-full font-label text-label-sm {{ $roleFilter === 'all' ? 'bg-charcoal text-pure-white' : 'bg-pure-white border border-light-outline-variant text-charcoal-text hover:border-brand-orange' }}">Semua</a>
    @foreach ($roles as $role)
      <a href="{{ route('admin.pengguna.index', ['role' => $role]) }}" class="px-4 py-2 rounded-full font-label text-label-sm {{ $roleFilter === $role ? 'bg-charcoal text-pure-white' : 'bg-pure-white border border-light-outline-variant text-charcoal-text hover:border-brand-orange' }}">{{ $role }}</a>
    @endforeach
  </div>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
            <th class="py-4 px-6">Nama Lengkap</th>
            <th class="py-4 px-6">Nomor HP</th>
            <th class="py-4 px-6">Email</th>
            <th class="py-4 px-6">Peran (Role)</th>
            <th class="py-4 px-6">Status</th>
            <th class="py-4 px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
          @foreach ($users as $user)
            <tr>
              <td class="py-4 px-6 font-title">{{ $user->name }}</td>
              <td class="py-4 px-6 font-mono text-mono-md">{{ $user->no_hp ?: '-' }}</td>
              <td class="py-4 px-6">{{ $user->email }}</td>
              <td class="py-4 px-6">
                @php
                  $roleClass = match ($user->role) {
                    'Owner' => 'bg-charcoal text-pure-white',
                    'Admin' => 'bg-light-primary text-pure-white',
                    'Karyawan' => 'bg-status-blue-bg text-status-blue-text',
                    default => 'bg-soft-gray text-charcoal-text',
                  };
                @endphp
                <span class="px-3 py-1 rounded-full {{ $roleClass }} font-label text-label-sm">{{ $user->role }}</span>
              </td>
              <td class="py-4 px-6">
                <span class="px-3 py-1 rounded-full {{ $user->is_active ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
              </td>
              <td class="py-4 px-6 text-right">
                <div class="inline-flex items-center gap-gutter-xs">
                  <a href="{{ route('admin.pengguna.edit', $user) }}" class="px-3 py-1.5 rounded-full bg-light-secondary-container text-light-primary hover:bg-brand-orange hover:text-charcoal font-label text-label-sm transition-colors duration-state-change">Ubah</a>
                  @if ($user->id !== Auth::id())
                    <form method="POST" action="{{ route('admin.pengguna.toggle', $user) }}">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="px-3 py-1.5 rounded-full border border-light-outline-variant hover:bg-soft-gray font-label text-label-sm text-charcoal-text">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
