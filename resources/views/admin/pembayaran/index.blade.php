@extends('layouts.admin')

@section('title', 'Kelola Pembayaran — Admin Nafira Trans')
@section('admin_menu', 'pembayaran')
@section('breadcrumb', 'Kelola Pembayaran')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Midtrans Webhook &amp; Refund</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Kelola Pembayaran Midtrans</h1>
    </div>
    <span class="px-4 py-2 rounded-full {{ $isMidtransConfigured ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">
      {{ $isMidtransConfigured ? 'Webhook Midtrans Terhubung' : 'Mode Sandbox Lokal (Kunci Midtrans Belum Diisi)' }}
    </span>
  </div>

  <div class="flex flex-wrap items-center gap-gutter-sm">
    @foreach (['all' => 'Semua', 'Berhasil' => 'Berhasil', 'Tertunda' => 'Tertunda', 'Gagal' => 'Gagal', 'Kedaluwarsa' => 'Kedaluwarsa', 'refund' => 'Refund'] as $key => $label)
      <a href="{{ route('admin.pembayaran.index', $key === 'all' ? [] : ['status' => $key]) }}" class="px-4 py-2 rounded-full font-label text-label-sm {{ $filter === $key ? 'bg-charcoal text-pure-white' : 'bg-pure-white border border-light-outline-variant text-charcoal-text hover:border-brand-orange' }}">{{ $label }}</a>
    @endforeach
  </div>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
            <th class="py-4 px-6">Order / ID Transaksi</th>
            <th class="py-4 px-6">Kode Booking</th>
            <th class="py-4 px-6">Kanal Pembayaran</th>
            <th class="py-4 px-6">Nominal</th>
            <th class="py-4 px-6">Status Webhook</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
          @forelse ($payments as $payment)
            <tr>
              <td class="py-4 px-6 font-mono text-mono-md">{{ $payment->transaction_id ?: $payment->order_id }}</td>
              <td class="py-4 px-6">
                <a href="{{ route('admin.pemesanan.show', $payment->booking_id) }}" class="font-mono text-mono-md text-light-primary hover:underline">{{ $payment->booking?->kode_booking }}</a>
                <span class="block text-label-sm text-muted-slate">{{ $payment->booking?->user?->name }}</span>
              </td>
              <td class="py-4 px-6">{{ $payment->metode ?: '-' }}</td>
              <td class="py-4 px-6 font-title tabular-nums">
                {{ $payment->formattedJumlah() }}
                @if ($payment->isRefunded())
                  <span class="block text-label-sm text-light-error">Refund {{ $payment->formattedRefund() }}</span>
                @endif
              </td>
              <td class="py-4 px-6"><span class="px-3 py-1 rounded-full {{ $payment->statusBadgeClass() }} font-label text-label-sm">{{ $payment->statusLabel() }}</span></td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-10 px-6 text-center text-muted-slate">Belum ada data pembayaran pada filter ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
