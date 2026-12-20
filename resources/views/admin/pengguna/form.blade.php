@extends('layouts.admin')

@section('title', ($isEdit ? 'Ubah Akun' : 'Tambah Akun Staf') . ' — Admin Nafira Trans')
@section('admin_menu', 'pengguna')
@section('breadcrumb', $isEdit ? 'Ubah Akun' : 'Tambah Akun Staf')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Hak Akses RBAC</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">{{ $isEdit ? 'Ubah Akun: ' . $account->name : 'Tambah Akun Staf Internal' }}</h1>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
      <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
      </span>
      <span class="font-label text-label-sm">Kembali</span>
    </a>
  </div>

  <form method="POST" action="{{ $isEdit ? route('admin.pengguna.update', $account) : route('admin.pengguna.store') }}" class="w-full bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Nama Lengkap</span>
        <input type="text" name="name" required value="{{ old('name', $account->name) }}" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Email Login Resmi</span>
        <input type="email" name="email" required value="{{ old('email', $account->email) }}" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Nomor HP / WhatsApp</span>
        <input type="text" name="no_hp" value="{{ old('no_hp', $account->no_hp) }}" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Peran RBAC (Role)</span>
        <select name="role" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
          @foreach ($roles as $role)
            <option value="{{ $role }}" @selected(old('role', $account->role) === $role)>{{ $role }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Status Akun</span>
        <select name="is_active" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
          <option value="1" @selected((string) old('is_active', $account->is_active ? '1' : '0') === '1')>Aktif</option>
          <option value="0" @selected((string) old('is_active', $account->is_active ? '1' : '0') === '0')>Nonaktif</option>
        </select>
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">{{ $isEdit ? 'Kata Sandi Baru (kosongkan bila tidak diubah)' : 'Kata Sandi Sementara' }}</span>
        <input type="password" name="password" {{ $isEdit ? '' : 'required' }} minlength="8" autocomplete="new-password" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md">
      </label>
    </div>

    <div class="flex items-center justify-end gap-gutter-sm pt-4 border-t border-light-outline-variant">
      <a href="{{ route('admin.pengguna.index') }}" class="px-6 py-2.5 rounded-full border border-light-outline-variant font-label text-label-sm text-charcoal-text">Batal</a>
      <button type="submit" class="px-7 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Akun' }}</button>
    </div>
  </form>
@endsection
