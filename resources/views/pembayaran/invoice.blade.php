@extends('layouts.nafira')

@section('title', 'E-Invoice ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@push('styles')
  <style>
    @media print {
      header, footer, .no-print { display: none !important; }
      body { background: #ffffff !important; }
      main { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }
    }
  </style>
@endpush

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <!-- COMPACT OCEAN NAVY ACTION HERO (hidden when printing) -->
    <section class="no-print relative hero-ambient-glow text-pure-white pt-8 pb-16 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-4xl mx-auto px-page-margin">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
          <div>
            <nav aria-label="Breadcrumb" class="mb-3 flex flex-wrap items-center gap-2 font-label text-label-sm text-dark-on-surface-variant">
              <a href="{{ route('pelanggan.pemesanan.index') }}" class="hover:text-brand-orange transition-colors duration-state-change">Riwayat Pemesanan</a>
              <span class="material-symbols-outlined text-body-md text-brand-orange" aria-hidden="true">chevron_right</span>
              <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="hover:text-brand-orange transition-colors duration-state-change font-mono">{{ $booking->kode_booking }}</a>
              <span class="material-symbols-outlined text-body-md text-brand-orange" aria-hidden="true">chevron_right</span>
              <span class="text-pure-white">E-Invoice</span>
            </nav>
            <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">BUKTI PEMESANAN RESMI</span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[32px] text-pure-white">Pratinjau E-Invoice PDF</h1>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="group inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-pure-white/10 hover:bg-pure-white/20 border border-pure-white/20 text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">
              <span class="material-symbols-outlined text-title-md text-brand-orange transition-transform duration-state-change group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
              <span>Kembali</span>
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-pure-white text-charcoal-text hover:bg-ice-tint font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
              <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">print</span>
              <span>Cetak</span>
            </button>
            <a href="{{ route('pelanggan.pemesanan.invoice.pdf', $booking) }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text font-label text-label-sm shadow-sky-glow transition-all duration-state-change active:scale-[0.98]">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
              <span>Unduh Invoice PDF</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <main class="flex-1 max-w-4xl w-full mx-auto px-page-margin -mt-8 pb-24 relative z-10">
      <div class="shadow-ocean-lg rounded-2xl overflow-hidden">
        <x-invoice-sheet :booking="$booking" :payment="$payment" />
      </div>
    </main>

    <x-footer />
  </div>
@endsection
