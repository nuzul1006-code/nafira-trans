@extends('layouts.nafira')

@section('title', 'E-Invoice ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@push('styles')
  <style>
    @media print {
      header, footer, .no-print { display: none !important; }
      body { background: #ffffff !important; }
      main { padding: 0 !important; max-width: 100% !important; }
    }
  </style>
@endpush

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <main class="flex-1 max-w-4xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-lg">

      <!-- Top Action Bar -->
      <div class="no-print flex flex-wrap items-center justify-between gap-gutter-md">
        <div>
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Bukti Pemesanan Resmi</span>
          <h1 class="font-headline text-headline-md text-charcoal-text">Pratinjau E-Invoice PDF</h1>
        </div>
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-black hover:bg-neutral-800 text-pure-white shadow-sm hover:shadow-md transition-all duration-state-change group">
            <span class="w-7 h-7 rounded-full bg-pure-white/15 group-hover:bg-pure-white/25 text-pure-white flex items-center justify-center transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
            </span>
            <span class="font-label text-label-sm">Kembali</span>
          </a>
          <button type="button" onclick="window.print()" class="inline-flex items-center gap-gutter-xs px-5 py-3 rounded-full border border-light-outline-variant bg-pure-white hover:bg-soft-gray text-charcoal-text font-label text-label-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">print</span>
            <span>Cetak</span>
          </button>
          <a href="{{ route('pelanggan.pemesanan.invoice.pdf', $booking) }}" class="inline-flex items-center gap-gutter-xs px-6 py-3 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase shadow-sm transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
            <span>Unduh Invoice PDF</span>
          </a>
        </div>
      </div>

      <x-invoice-sheet :booking="$booking" :payment="$payment" />

    </main>

    <x-footer />
  </div>
@endsection
