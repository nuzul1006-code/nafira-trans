@extends('layouts.owner')

@section('title', 'Laporan Pembatalan & Refund — Owner Portal')
@section('owner_menu', 'pembatalan')
@section('breadcrumb', 'Pembatalan & Refund')

@section('owner_content')
  <div>
    <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">O04 • ANALISIS PEMBATALAN</span>
    <h1 class="font-headline text-headline-md text-charcoal-text">Laporan Pembatalan &amp; Refund</h1>
  </div>

  <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Total Pesanan Dibatalkan</span>
      <p class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $cancelledBookings->count() }} Pesanan</p>
    </div>
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Nilai Pesanan Dibatalkan</span>
      <p class="font-headline text-headline-md text-status-amber-text tabular-nums">Rp {{ number_format($totalCancelledValue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Total Dana Refund ({{ $refundedCount }} kasus)</span>
      <p class="font-headline text-headline-md text-light-error tabular-nums">Rp {{ number_format($totalRefundedValue, 0, ',', '.') }}</p>
    </div>
  </section>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant font-label text-label-sm text-muted-slate uppercase">
            <th class="py-3.5 px-5">Kode Booking</th>
            <th class="py-3.5 px-5">Pelanggan &amp; Armada</th>
            <th class="py-3.5 px-5">Jadwal</th>
            <th class="py-3.5 px-5 text-right">Nilai Awal</th>
            <th class="py-3.5 px-5 text-right">Nominal Refund</th>
            <th class="py-3.5 px-5">Status Pembayaran</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
          @forelse ($cancelledBookings as $b)
            @php
              $latestPay = $b->latestPayment();
              $refund = $b->payments->sum(fn ($p) => (float) ($p->refund_jumlah ?? 0));
            @endphp
            <tr>
              <td class="py-3.5 px-5 font-mono text-label-sm text-charcoal-text">{{ $b->kode_booking }}</td>
              <td class="py-3.5 px-5">
                <span class="font-title text-charcoal-text block">{{ $b->user?->name }}</span>
                <span class="text-label-sm text-muted-slate">{{ $b->bus?->nama_bus }} ({{ $b->bus?->plat_nomor }})</span>
              </td>
              <td class="py-3.5 px-5 tabular-nums whitespace-nowrap">{{ $b->rentangTanggal() }}</td>
              <td class="py-3.5 px-5 text-right tabular-nums text-muted-slate">{{ $b->formattedTotal() }}</td>
              <td class="py-3.5 px-5 text-right font-title tabular-nums {{ $refund > 0 ? 'text-light-error' : 'text-muted-slate' }}">Rp {{ number_format($refund, 0, ',', '.') }}</td>
              <td class="py-3.5 px-5">
                <span class="px-3 py-1 rounded-full {{ $latestPay ? $latestPay->statusBadgeClass() : 'bg-soft-gray text-muted-slate' }} font-label text-[11px] whitespace-nowrap">
                  {{ $latestPay ? $latestPay->statusLabel() : 'Belum Dibayar' }}
                </span>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="py-8 text-center text-muted-slate">Belum ada catatan pembatalan atau refund.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
