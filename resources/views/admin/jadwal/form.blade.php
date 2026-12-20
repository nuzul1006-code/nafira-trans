@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Jadwal' : 'Tambah Jadwal Pengemudi') . ' — Admin Nafira Trans')
@section('admin_menu', 'jadwal')
@section('breadcrumb', $isEdit ? 'Edit Jadwal' : 'Tambah Jadwal')

@section('admin_content')
  @php
    $defaultStart = $schedule->waktu_berangkat
      ? $schedule->waktu_berangkat->format('Y-m-d\TH:i')
      : ($selectedBooking ? $selectedBooking->tgl_mulai->format('Y-m-d') . 'T06:00' : now()->addDay()->format('Y-m-d') . 'T06:00');
    $defaultEnd = $schedule->waktu_kembali
      ? $schedule->waktu_kembali->format('Y-m-d\TH:i')
      : ($selectedBooking ? $selectedBooking->tgl_selesai->format('Y-m-d') . 'T21:00' : now()->addDays(2)->format('Y-m-d') . 'T21:00');
  @endphp

  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Penugasan Trip &amp; Kru</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">{{ $isEdit ? 'Edit Jadwal Penugasan' : 'Tambah Jadwal Pengemudi' }}</h1>
    </div>
    <a href="{{ route('admin.jadwal.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
      <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
      </span>
      <span class="font-label text-label-sm">Kembali</span>
    </a>
  </div>

  <form method="POST" action="{{ $isEdit ? route('admin.jadwal.update', $schedule) : route('admin.jadwal.store') }}" class="w-full bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <label class="flex flex-col gap-gutter-xs sm:col-span-2">
        <span class="font-label text-label-sm text-charcoal-text">Pilih Kode Pemesanan Pelanggan (Lunas / Aktif)</span>
        <select name="booking_id" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
          @foreach ($bookings as $bk)
            <option value="{{ $bk->id }}" @selected((int) old('booking_id', $schedule->booking_id ?: $selectedBooking?->id) === $bk->id)>
              {{ $bk->kode_booking }} — {{ $bk->user?->name }} ({{ $bk->bus?->nama_bus }} {{ $bk->bus?->plat_nomor }}, {{ $bk->tujuan }}, {{ $bk->rentangTanggal() }})
            </option>
          @endforeach
        </select>
      </label>

      <label class="flex flex-col gap-gutter-xs sm:col-span-2">
        <span class="font-label text-label-sm text-charcoal-text">Pengemudi Ditugaskan</span>
        <select name="driver_id" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
          @foreach ($drivers as $drv)
            <option value="{{ $drv->id }}" @selected((int) old('driver_id', $schedule->driver_id) === $drv->id)>
              {{ $drv->nama }} ({{ $drv->no_sim }} • {{ $drv->status }})
            </option>
          @endforeach
        </select>
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Waktu Keberangkatan</span>
        <input type="datetime-local" name="waktu_berangkat" required value="{{ old('waktu_berangkat', $defaultStart) }}" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Estimasi Waktu Kembali</span>
        <input type="datetime-local" name="waktu_kembali" required value="{{ old('waktu_kembali', $defaultEnd) }}" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md">
      </label>

      <label class="flex flex-col gap-gutter-xs sm:col-span-2">
        <span class="font-label text-label-sm text-charcoal-text">Catatan Tugas / SPJ untuk Pengemudi</span>
        <textarea name="catatan" rows="3" maxlength="255" placeholder="Contoh: Standby 30 menit sebelum keberangkatan, pastikan BBM penuh dari garasi Indramayu." class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">{{ old('catatan', $schedule->catatan) }}</textarea>
      </label>
    </div>

    <div class="flex items-center justify-end gap-gutter-sm pt-4 border-t border-light-outline-variant">
      <a href="{{ route('admin.jadwal.index') }}" class="px-6 py-2.5 rounded-full border border-light-outline-variant font-label text-label-sm text-charcoal-text">Batal</a>
      <button type="submit" class="px-7 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
        Simpan Penugasan
      </button>
    </div>
  </form>
@endsection
