@extends('layouts.owner')

@section('title', 'Laporan Pemesanan — Owner Portal')
@section('owner_menu', 'pemesanan')
@section('breadcrumb', 'Laporan Pemesanan')

@section('owner_content')
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">O02 • LAPORAN RESERVASI</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Laporan Pemesanan Armada</h1>
    </div>

    <a href="{{ route('owner.laporan.pemesanan', array_filter(['status' => $activeStatus !== 'all' ? $activeStatus : null, 'dari' => $dari, 'sampai' => $sampai, 'export' => 'csv'])) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
      <span>Export CSV</span>
    </a>
  </div>

  <!-- Filter Card -->
  <form method="GET" action="{{ route('owner.laporan.pemesanan') }}" class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-5 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-charcoal-text">Status</span>
      <select name="status" class="rounded-xl border border-light-outline-variant bg-soft-gray px-3.5 py-2.5 font-body text-body-md">
        <option value="all" @selected($activeStatus === 'all')>Semua Status</option>
        @foreach ([\App\Models\Booking::STATUS_MENUNGGU_PEMBAYARAN, \App\Models\Booking::STATUS_DIPROSES, \App\Models\Booking::STATUS_BERJALAN, \App\Models\Booking::STATUS_SELESAI, \App\Models\Booking::STATUS_DIBATALKAN] as $st)
          <option value="{{ $st }}" @selected($activeStatus === $st)>{{ $st }}</option>
        @endforeach
      </select>
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-charcoal-text">Berangkat Dari</span>
      <input type="date" name="dari" value="{{ $dari }}" class="rounded-xl border border-light-outline-variant bg-soft-gray px-3.5 py-2.5 font-mono text-body-md">
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-sm text-charcoal-text">Berangkat Sampai</span>
      <input type="date" name="sampai" value="{{ $sampai }}" class="rounded-xl border border-light-outline-variant bg-soft-gray px-3.5 py-2.5 font-mono text-body-md">
    </label>
    <button type="submit" class="py-2.5 px-5 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-sm cursor-pointer">Terapkan Filter</button>
  </form>

  <!-- Summary Strip -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Jumlah Pemesanan</span>
      <p class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $bookings->count() }} Pesanan</p>
    </div>
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Akumulasi Nilai Pemesanan</span>
      <p class="font-headline text-headline-md text-ocean-navy tabular-nums">Rp {{ number_format($totalNominal, 0, ',', '.') }}</p>
    </div>
  </div>

  <!-- Table -->
  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant font-label text-label-sm text-muted-slate uppercase">
            <th class="py-3.5 px-5">Kode</th>
            <th class="py-3.5 px-5">Pelanggan</th>
            <th class="py-3.5 px-5">Armada &amp; Tujuan</th>
            <th class="py-3.5 px-5">Jadwal</th>
            <th class="py-3.5 px-5 text-right">Total</th>
            <th class="py-3.5 px-5">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
          @forelse ($bookings as $booking)
            <tr>
              <td class="py-3.5 px-5 font-mono text-mono-md text-charcoal-text whitespace-nowrap">{{ $booking->kode_booking }}</td>
              <td class="py-3.5 px-5">{{ $booking->user?->name }}</td>
              <td class="py-3.5 px-5">
                <span class="font-title text-charcoal-text block">{{ $booking->bus?->nama_bus }} ({{ $booking->bus?->plat_nomor }})</span>
                <span class="text-label-sm text-muted-slate">{{ $booking->tujuan }}</span>
              </td>
              <td class="py-3.5 px-5 tabular-nums whitespace-nowrap">{{ $booking->rentangTanggal() }}</td>
              <td class="py-3.5 px-5 text-right font-title text-ocean-navy tabular-nums whitespace-nowrap">{{ $booking->formattedTotal() }}</td>
              <td class="py-3.5 px-5"><span class="px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-[11px] whitespace-nowrap">{{ $booking->status }}</span></td>
            </tr>
          @empty
            <tr><td colspan="6" class="py-8 text-center text-muted-slate">Belum ada data pemesanan pada periode ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
