@extends('layouts.nafira')

@section('title', 'Pembayaran Berhasil ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <!-- CELEBRATION OCEAN NAVY HERO -->
    <section class="relative hero-ambient-glow text-pure-white pt-10 pb-24 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-3xl mx-auto px-page-margin text-center flex flex-col items-center gap-4">
        <div class="w-20 h-20 rounded-full bg-emerald-bg border-4 border-brand-orange/40 shadow-sky-glow flex items-center justify-center">
          <span class="material-symbols-outlined text-[42px] text-emerald-text" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
        </div>

        <span class="px-4 py-1.5 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm uppercase tracking-wider">
          Pembayaran Berhasil
        </span>
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-pure-white text-balance">
          Transaksi Lunas &amp; Jadwal Terkunci
        </h1>
        <p class="font-body text-body-lg text-dark-on-surface-variant max-w-xl text-pretty">
          Terima kasih, <strong class="text-pure-white">{{ $booking->user?->name }}</strong>. Pembayaran Anda telah diverifikasi otomatis dan E-Invoice PDF telah dikirim ke <strong class="text-brand-orange">{{ $booking->user?->email }}</strong>.
        </p>
      </div>
    </section>

    <main class="flex-1 max-w-3xl w-full mx-auto px-page-margin -mt-12 pb-24 relative z-10">
      <section class="bg-pure-white rounded-3xl border border-light-outline-variant shadow-ocean-lg p-6 sm:p-8 flex flex-col gap-6">

        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-light-outline-variant">
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">BUKTI TRANSAKSI RESMI</span>
            <h2 class="font-headline text-title-lg text-charcoal-text">Ringkasan Transaksi</h2>
          </div>
          <span class="font-mono text-mono-md px-3.5 py-1.5 rounded-full bg-ice-tint text-ocean-navy">
            {{ $booking->kode_booking }}
          </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-body-md">
          <div class="rounded-xl bg-soft-gray border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Kode Pemesanan</dt>
            <dd class="font-mono text-mono-md text-charcoal-text">{{ $booking->kode_booking }}</dd>
          </div>
          <div class="rounded-xl bg-soft-gray border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Metode Pembayaran</dt>
            <dd class="font-title text-charcoal-text">Midtrans {{ $payment?->metode ?: 'Snap' }}</dd>
          </div>
          <div class="rounded-xl bg-soft-gray border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Armada</dt>
            <dd class="font-title text-charcoal-text">{{ $booking->bus?->nama_bus }} ({{ $booking->bus?->label_kapasitas }})</dd>
          </div>
          <div class="rounded-xl bg-soft-gray border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Jadwal Keberangkatan</dt>
            <dd class="font-title text-charcoal-text tabular-nums">{{ $booking->rentangTanggal() }}</dd>
          </div>
          <div class="rounded-xl bg-soft-gray border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Waktu Pembayaran</dt>
            <dd class="font-title text-charcoal-text tabular-nums">{{ ($payment?->paid_at ?? now())->translatedFormat('d M Y, H:i') }} WIB</dd>
          </div>
          <div class="rounded-xl bg-emerald-bg/70 border border-emerald-text/20 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-emerald-text mb-1">Total Dibayar</dt>
            <dd class="font-headline text-title-lg text-emerald-text tabular-nums">{{ $booking->formattedTotal() }}</dd>
          </div>
        </dl>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center gap-3 pt-2">
          <a href="{{ route('pelanggan.pemesanan.invoice', $booking) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg shadow-ocean-md transition-all duration-state-change active:scale-[0.98]">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
            <span>Lihat Invoice</span>
          </a>
          <a href="{{ route('pelanggan.pemesanan.invoice.pdf', $booking) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-lg shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
            <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">download</span>
            <span>Unduh PDF</span>
          </a>
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-xl border border-light-outline-variant bg-pure-white hover:bg-soft-gray hover:border-light-primary text-charcoal-text font-label text-label-lg transition-all duration-state-change active:scale-[0.98]">
            <span>Ke Riwayat Pemesanan</span>
          </a>
        </div>
      </section>
    </main>

    <x-footer />
  </div>
@endsection
