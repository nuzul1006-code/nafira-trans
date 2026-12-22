@extends('layouts.karyawan')

@section('title', 'Daftar Pemesanan — Portal Karyawan')
@section('karyawan_menu', 'pemesanan')
@section('breadcrumb', 'Daftar Pemesanan')

@section('karyawan_content')
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">K02 • MONITORING PEMESANAN</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Daftar Pemesanan Operasional</h1>
    </div>
    <form method="GET" action="{{ route('karyawan.pemesanan.index') }}" class="flex flex-wrap items-center gap-2">
      <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode, tujuan, pelanggan..." class="rounded-xl border border-light-outline-variant bg-pure-white px-4 py-2.5 font-body text-body-md text-charcoal-text focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
      <select name="status" class="rounded-xl border border-light-outline-variant bg-pure-white px-3.5 py-2.5 font-label text-label-sm text-charcoal-text">
        <option value="all" @selected($activeStatus === 'all')>Semua Status</option>
        @foreach ([\App\Models\Booking::STATUS_MENUNGGU_PEMBAYARAN, \App\Models\Booking::STATUS_DIPROSES, \App\Models\Booking::STATUS_BERJALAN, \App\Models\Booking::STATUS_SELESAI, \App\Models\Booking::STATUS_DIBATALKAN] as $st)
          <option value="{{ $st }}" @selected($activeStatus === $st)>{{ $st }}</option>
        @endforeach
      </select>
      <button type="submit" class="px-5 py-2.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm cursor-pointer">Filter</button>
    </form>
  </div>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
    @if ($bookings->isEmpty())
      <div class="p-10 text-center font-body text-body-md text-muted-slate">Tidak ada data pemesanan yang cocok dengan filter.</div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-soft-gray border-b border-light-outline-variant font-label text-label-sm text-muted-slate uppercase">
              <th class="py-3.5 px-5">Kode</th>
              <th class="py-3.5 px-5">Pelanggan</th>
              <th class="py-3.5 px-5">Armada &amp; Tujuan</th>
              <th class="py-3.5 px-5">Jadwal</th>
              <th class="py-3.5 px-5">Penumpang</th>
              <th class="py-3.5 px-5">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
            @foreach ($bookings as $booking)
              <tr>
                <td class="py-3.5 px-5 font-mono text-mono-md text-charcoal-text whitespace-nowrap">{{ $booking->kode_booking }}</td>
                <td class="py-3.5 px-5">
                  <span class="font-title text-charcoal-text block">{{ $booking->user?->name }}</span>
                  <span class="text-label-sm text-muted-slate font-mono">{{ $booking->user?->no_hp ?: '-' }}</span>
                </td>
                <td class="py-3.5 px-5">
                  <span class="font-title text-charcoal-text block">{{ $booking->bus?->nama_bus }} ({{ $booking->bus?->plat_nomor }})</span>
                  <span class="text-label-sm text-muted-slate">{{ $booking->tujuan }} • Jemput: {{ $booking->titik_jemput }}</span>
                </td>
                <td class="py-3.5 px-5 tabular-nums whitespace-nowrap">{{ $booking->rentangTanggal() }}</td>
                <td class="py-3.5 px-5 tabular-nums">{{ $booking->jumlah_penumpang }} org</td>
                <td class="py-3.5 px-5">
                  <span class="px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-[11px] whitespace-nowrap">{{ $booking->status }}</span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>
@endsection
