@extends('layouts.admin')

@section('title', 'E-Invoice ' . $booking->kode_booking . ' — Admin Nafira Trans')
@section('admin_menu', 'pemesanan')
@section('breadcrumb', 'E-Invoice')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <h1 class="font-headline text-headline-md text-charcoal-text">E-Invoice {{ $booking->kode_booking }}</h1>
    <div class="flex items-center gap-gutter-sm">
      <a href="{{ route('admin.pemesanan.show', $booking) }}" class="px-5 py-2 rounded-full border border-light-outline-variant bg-pure-white hover:bg-soft-gray font-label text-label-sm">Kembali</a>
      <a href="{{ route('admin.pemesanan.invoice.pdf', $booking) }}" class="px-5 py-2 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm">Unduh PDF</a>
    </div>
  </div>
  <x-invoice-sheet :booking="$booking" :payment="$payment" />
@endsection
