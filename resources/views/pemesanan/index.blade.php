@extends('layouts.nafira')

@section('title', 'Riwayat Pemesanan — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  @php
    $filters = [
      'all' => 'Semua',
      'waiting' => 'Menunggu Pembayaran',
      'processing' => 'Diproses',
      'running' => 'Berjalan',
      'done' => 'Selesai',
      'cancelled' => 'Dibatalkan',
    ];
  @endphp

  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <main id="riwayat" class="flex-1 max-w-7xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-lg">

      @if (session('status'))
        <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-5 py-3.5 font-label text-label-lg flex items-center gap-gutter-sm border border-emerald-text/20">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif
      @if ($errors->any())
        <div role="alert" class="rounded-xl bg-light-error/10 text-light-error px-5 py-3.5 font-body text-body-md border border-light-error/25">{{ $errors->first() }}</div>
      @endif

      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Daftar Transaksi Pelanggan</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text">Riwayat Pemesanan Saya</h1>
          </div>
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-5 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Pesan Armada Baru</span>
          </a>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
          @foreach ($filters as $key => $label)
            <a href="{{ route('pelanggan.pemesanan.index', $key === 'all' ? [] : ['status' => $key]) }}" class="px-4 py-2 rounded-full font-label text-label-sm transition-colors duration-state-change {{ $activeFilter === $key ? 'bg-charcoal text-pure-white' : 'bg-soft-gray text-charcoal-text border border-light-outline-variant hover:border-brand-orange' }}">{{ $label }}</a>
          @endforeach
        </div>
      </section>

      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
        @if ($bookings->isEmpty())
          <div class="p-10 text-center flex flex-col items-center gap-gutter-md">
            <span class="material-symbols-outlined text-display-xl text-muted-slate" aria-hidden="true">receipt_long</span>
            <h2 class="font-headline text-headline-md text-charcoal-text">Belum Ada Pesanan</h2>
            <p class="font-body text-body-md text-muted-slate">Pesanan Anda akan tampil di sini setelah Anda memesan armada.</p>
            <a href="{{ route('pelanggan.pemesanan.create') }}" class="px-6 py-2.5 rounded-full bg-light-primary text-pure-white font-label text-label-sm">Pesan Sekarang</a>
          </div>
        @else
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
                  <th class="py-4 px-6">Kode Booking</th>
                  <th class="py-4 px-6">Armada &amp; Tujuan</th>
                  <th class="py-4 px-6">Jadwal Sewa</th>
                  <th class="py-4 px-6">Total Biaya</th>
                  <th class="py-4 px-6">Status</th>
                  <th class="py-4 px-6 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                @foreach ($bookings as $booking)
                  <tr>
                    <td class="py-4 px-6 font-mono text-mono-md text-charcoal-text">{{ $booking->kode_booking }}</td>
                    <td class="py-4 px-6">
                      <span class="font-title text-charcoal-text block">{{ $booking->bus->nama_bus }} ({{ $booking->bus->label_kapasitas }})</span>
                      <span class="text-muted-slate">{{ $booking->tujuan }}</span>
                    </td>
                    <td class="py-4 px-6 tabular-nums">{{ $booking->rentangTanggal() }}</td>
                    <td class="py-4 px-6 font-title tabular-nums {{ $booking->status === \App\Models\Booking::STATUS_DIBATALKAN ? 'text-muted-slate' : 'text-charcoal-text' }}">{{ $booking->formattedTotal() }}</td>
                    <td class="py-4 px-6"><span class="px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-label-sm whitespace-nowrap">{{ $booking->status }}</span></td>
                    <td class="py-4 px-6 text-right">
                      <div class="inline-flex items-center gap-gutter-xs">
                        <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="px-3.5 py-1.5 rounded-full border border-light-outline-variant bg-pure-white hover:bg-soft-gray font-label text-label-sm text-charcoal-text">Detail</a>
                        @if ($booking->bisaDibatalkanPelanggan())
                          <a href="{{ route('pelanggan.pembayaran.show', $booking) }}" class="px-3.5 py-1.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm transition-colors duration-state-change">Bayar</a>
                          <form method="POST" action="{{ route('pelanggan.pemesanan.cancel', $booking) }}" onsubmit="return confirm('Batalkan pesanan {{ $booking->kode_booking }}?');">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-full border border-light-error text-light-error hover:bg-light-error hover:text-pure-white font-label text-label-sm transition-colors duration-state-change">Batalkan</button>
                          </form>
                        @elseif ($booking->isPaid())
                          <a href="{{ route('pelanggan.pemesanan.invoice', $booking) }}" class="px-3.5 py-1.5 rounded-full bg-light-secondary-container text-light-primary hover:bg-brand-orange hover:text-charcoal font-label text-label-sm transition-colors duration-state-change">Invoice</a>
                        @elseif ($booking->status === \App\Models\Booking::STATUS_DIBATALKAN)
                          <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $booking->bus_id]) }}" class="px-3.5 py-1.5 rounded-full bg-light-primary text-pure-white font-label text-label-sm">Pesan Lagi</a>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </section>
    </main>

    <x-footer />
  </div>
@endsection
