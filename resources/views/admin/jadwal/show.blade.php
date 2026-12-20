@extends('layouts.admin')

@section('title', 'Detail Jadwal — Admin Nafira Trans')
@section('admin_menu', 'jadwal')
@section('breadcrumb', 'Detail Jadwal')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Surat Perintah Jalan (SPJ)</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Detail Jadwal: {{ $schedule->booking?->kode_booking }}</h1>
    </div>
    <div class="flex items-center gap-gutter-sm">
      <a href="{{ route('admin.jadwal.edit', $schedule) }}" class="px-5 py-2 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm">Edit Jadwal</a>
      <a href="{{ route('admin.jadwal.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
        <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
        </span>
        <span class="font-label text-label-sm">Kembali</span>
      </a>
    </div>
  </div>

  <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-lg">
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8 text-body-md">
      <div><dt class="text-muted-slate">Kode Pemesanan</dt><dd class="font-mono text-mono-md font-semibold">{{ $schedule->booking?->kode_booking }}</dd></div>
      <div><dt class="text-muted-slate">Pemesan</dt><dd class="font-title">{{ $schedule->booking?->user?->name }} ({{ $schedule->booking?->user?->no_hp ?: '-' }})</dd></div>
      <div><dt class="text-muted-slate">Armada Bus</dt><dd class="font-title">{{ $schedule->booking?->bus?->nama_bus }} • {{ $schedule->booking?->bus?->plat_nomor }}</dd></div>
      <div><dt class="text-muted-slate">Pengemudi Ditugaskan</dt><dd class="font-title">{{ $schedule->driver?->nama }} ({{ $schedule->driver?->no_sim }})</dd></div>
      <div><dt class="text-muted-slate">Waktu Berangkat</dt><dd class="font-title tabular-nums">{{ $schedule->waktu_berangkat?->translatedFormat('d F Y, H:i') }} WIB</dd></div>
      <div><dt class="text-muted-slate">Estimasi Kembali</dt><dd class="font-title tabular-nums">{{ $schedule->waktu_kembali?->translatedFormat('d F Y, H:i') }} WIB</dd></div>
      <div><dt class="text-muted-slate">Kota Tujuan</dt><dd class="font-title">{{ $schedule->booking?->tujuan }}</dd></div>
      <div><dt class="text-muted-slate">Titik Penjemputan</dt><dd class="font-title">{{ $schedule->booking?->titik_jemput }}</dd></div>
      <div class="sm:col-span-2"><dt class="text-muted-slate">Catatan Penugasan</dt><dd class="font-body">{{ $schedule->catatan ?: '-' }}</dd></div>
    </dl>

    <div class="pt-4 border-t border-light-outline-variant flex items-center justify-between">
      @if ($schedule->booking)
        <a href="{{ route('admin.pemesanan.show', $schedule->booking) }}" class="font-label text-label-sm text-light-primary hover:underline">Lihat Detail Pemesanan →</a>
      @endif
      <form method="POST" action="{{ route('admin.jadwal.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal penugasan ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-5 py-2 rounded-full border border-light-error text-light-error hover:bg-light-error hover:text-pure-white font-label text-label-sm transition-colors duration-state-change">
          Hapus Jadwal
        </button>
      </form>
    </div>
  </article>
@endsection
