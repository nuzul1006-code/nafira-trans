@extends('layouts.nafira')

@section('title', 'Pembayaran Berhasil ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <main class="flex-1 max-w-3xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col justify-center">

      <section class="bg-pure-white rounded-3xl border border-light-outline-variant shadow-md p-8 md:p-10 flex flex-col items-center text-center gap-gutter-lg">
        <div class="w-20 h-20 rounded-full bg-emerald-bg flex items-center justify-center">
          <span class="material-symbols-outlined text-headline-lg text-emerald-text" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
        </div>

        <div class="flex flex-col items-center gap-gutter-xs">
          <span class="px-4 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm uppercase tracking-wider">Pembayaran Berhasil</span>
          <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-charcoal-text">Transaksi Lunas &amp; Jadwal Terkunci</h1>
          <p class="font-body text-body-md text-muted-slate max-w-xl">
            Terima kasih, <strong>{{ $booking->user?->name }}</strong>. Pembayaran Anda telah diverifikasi otomatis oleh Midtrans dan E-Invoice PDF telah dikirim ke <strong>{{ $booking->user?->email }}</strong>.
          </p>
        </div>

        <!-- Transaction Summary Box -->
        <div class="w-full bg-soft-gray rounded-2xl border border-light-outline-variant p-6 text-left">
          <h2 class="font-title text-title-md text-charcoal-text pb-3 mb-4 border-b border-light-outline-variant">Ringkasan Transaksi</h2>
          <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-3 gap-x-6 text-body-md">
            <div>
              <dt class="text-muted-slate">Kode Pemesanan</dt>
              <dd class="font-mono text-mono-md text-charcoal-text">{{ $booking->kode_booking }}</dd>
            </div>
            <div>
              <dt class="text-muted-slate">Metode Pembayaran</dt>
              <dd class="font-title text-charcoal-text">Midtrans {{ $payment?->metode ?: 'Snap' }}</dd>
            </div>
            <div>
              <dt class="text-muted-slate">Armada</dt>
              <dd class="font-title text-charcoal-text">{{ $booking->bus?->nama_bus }} ({{ $booking->bus?->label_kapasitas }})</dd>
            </div>
            <div>
              <dt class="text-muted-slate">Jadwal Keberangkatan</dt>
              <dd class="font-title text-charcoal-text tabular-nums">{{ $booking->rentangTanggal() }}</dd>
            </div>
            <div>
              <dt class="text-muted-slate">Waktu Pembayaran</dt>
              <dd class="font-title text-charcoal-text tabular-nums">{{ ($payment?->paid_at ?? now())->translatedFormat('d M Y, H:i') }} WIB</dd>
            </div>
            <div>
              <dt class="text-muted-slate">Total Dibayar</dt>
              <dd class="font-headline text-title-lg text-emerald-text tabular-nums">{{ $booking->formattedTotal() }}</dd>
            </div>
          </dl>
        </div>

        <!-- Action Buttons -->
        <div class="w-full flex flex-col sm:flex-row flex-wrap items-center justify-center gap-gutter-sm pt-2">
          <a href="{{ route('pelanggan.pemesanan.invoice', $booking) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-7 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
            <span>Lihat Invoice</span>
          </a>
          <a href="{{ route('pelanggan.pemesanan.invoice.pdf', $booking) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-7 py-3.5 rounded-full bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
            <span>Unduh PDF</span>
          </a>
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-7 py-3.5 rounded-full border border-light-outline-variant bg-pure-white hover:bg-soft-gray text-charcoal-text font-label text-label-lg">
            <span>Ke Riwayat Pemesanan</span>
          </a>
        </div>
      </section>

    </main>

    <x-footer />
  </div>
@endsection
