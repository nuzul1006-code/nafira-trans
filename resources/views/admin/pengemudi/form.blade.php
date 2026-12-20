@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Pengemudi' : 'Tambah Pengemudi') . ' — Admin Nafira Trans')
@section('admin_menu', 'pengemudi')
@section('breadcrumb', $isEdit ? 'Edit Pengemudi' : 'Tambah Pengemudi')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">{{ $isEdit ? 'Pembaruan Kru' : 'Registrasi Kru Baru' }}</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">{{ $isEdit ? 'Edit Pengemudi: ' . $driver->nama : 'Tambah Data Pengemudi' }}</h1>
    </div>
    <a href="{{ route('admin.pengemudi.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
      <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
      </span>
      <span class="font-label text-label-sm">Kembali</span>
    </a>
  </div>

  <form method="POST" action="{{ $isEdit ? route('admin.pengemudi.update', $driver) : route('admin.pengemudi.store') }}" class="w-full bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Nama Lengkap Pengemudi</span>
        <input type="text" name="nama" required value="{{ old('nama', $driver->nama) }}" placeholder="Contoh: Hendro Saputra" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Nomor WhatsApp Aktif</span>
        <input type="tel" name="no_hp" required value="{{ old('no_hp', $driver->no_hp) }}" placeholder="081234567890" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Nomor SIM B1 / B2 Umum</span>
        <input type="text" name="no_sim" required value="{{ old('no_sim', $driver->no_sim) }}" placeholder="SIM-B2-00192" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Status Keaktifan</span>
        <select name="status" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
          @foreach ([\App\Models\Driver::STATUS_AKTIF, \App\Models\Driver::STATUS_NONAKTIF] as $st)
            <option value="{{ $st }}" @selected(old('status', $driver->status) === $st)>{{ $st }}</option>
          @endforeach
        </select>
      </label>
    </div>

    <div class="flex items-center justify-end gap-gutter-sm pt-4 border-t border-light-outline-variant">
      <a href="{{ route('admin.pengemudi.index') }}" class="px-6 py-2.5 rounded-full border border-light-outline-variant font-label text-label-sm text-charcoal-text">Batal</a>
      <button type="submit" class="px-7 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengemudi' }}
      </button>
    </div>
  </form>
@endsection
