@extends('layouts.nafira')

@section('title', 'Riwayat Pemesanan — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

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

    <!-- COMPACT OCEAN NAVY HERO HEADER -->
    <section class="relative hero-ambient-glow text-pure-white pt-9 pb-20 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-7xl mx-auto px-page-margin">
        <nav aria-label="Breadcrumb" class="hero-breadcrumb mb-5">
          <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">home</span>
            <span>Beranda</span>
          </a>
          <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
          <span class="text-pure-white font-semibold">Riwayat Pemesanan</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
          <div class="flex flex-col items-start gap-2 max-w-2xl">
            <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">DAFTAR TRANSAKSI PELANGGAN</span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[34px] sm:leading-[42px] lg:text-[40px] lg:leading-[46px] text-pure-white">
              Riwayat Pemesanan Saya
            </h1>
            <p class="font-body text-body-lg text-dark-on-surface-variant/95">
              Pantau status reservasi, lanjutkan pembayaran Midtrans, atau unduh E-Invoice PDF kapan saja.
            </p>
          </div>

          <a href="{{ route('pelanggan.pemesanan.create') }}" class="group inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text font-label text-label-sm shadow-sky-glow transition-all duration-state-change active:scale-[0.98] shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Pesan Armada Baru</span>
          </a>
        </div>
      </div>
    </section>

    <main id="riwayat" class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10 flex flex-col gap-6">

      @if (session('status'))
        <div role="status" class="rounded-2xl bg-pure-white border border-emerald-text/30 text-emerald-text px-5 py-4 shadow-ocean-sm font-label text-label-lg flex items-center gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif
      @if ($errors->any())
        <div role="alert" class="rounded-2xl bg-pure-white border border-light-error/35 text-light-error px-5 py-4 shadow-ocean-sm font-body text-body-md flex items-center gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <!-- Floating Filter Toolbar -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter status pemesanan">
          @foreach ($filters as $key => $label)
            <a
              href="{{ route('pelanggan.pemesanan.index', $key === 'all' ? [] : ['status' => $key]) }}"
              class="px-4 py-2 rounded-full font-label text-label-sm transition-all duration-state-change active:scale-[0.98] {{ $activeFilter === $key ? 'bg-charcoal text-pure-white shadow-ocean-sm' : 'bg-soft-gray text-charcoal-text border border-light-outline-variant hover:border-brand-orange hover:bg-pure-white' }}"
            >
              {{ $label }}
            </a>
          @endforeach
        </div>

        <span class="font-body text-body-md text-muted-slate tabular-nums shrink-0">
          Total: <strong class="text-charcoal-text">{{ $bookings->count() }}</strong> transaksi
        </span>
      </section>

      @if ($bookings->isEmpty())
        <section class="bg-pure-white rounded-3xl border border-light-outline-variant shadow-ocean-sm p-12 text-center flex flex-col items-center gap-4">
          <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-ice-tint text-light-primary">
            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">receipt_long</span>
          </span>
          <h2 class="font-headline text-headline-md text-charcoal-text">Belum Ada Pesanan</h2>
          <p class="font-body text-body-md text-muted-slate max-w-md">Pesanan Anda untuk kategori ini akan tampil di sini setelah Anda memesan armada.</p>
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="mt-1 inline-flex items-center gap-2 px-6 py-3 rounded-full bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
            <span>Pesan Sekarang</span>
          </a>
        </section>
      @else
        <!-- Mobile Responsive Card List -->
        <section class="md:hidden flex flex-col gap-4">
          @foreach ($bookings as $booking)
            <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-5 flex flex-col gap-4">
              <div class="flex items-start justify-between gap-3">
                <div>
                  <span class="font-mono text-mono-md text-charcoal-text block">{{ $booking->kode_booking }}</span>
                  <span class="font-body text-label-sm text-muted-slate tabular-nums">{{ $booking->rentangTanggal() }}</span>
                </div>
                <span class="px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-label-sm whitespace-nowrap">
                  {{ $booking->status }}
                </span>
              </div>

              <div class="flex items-center gap-3 bg-soft-gray rounded-xl p-3">
                <img src="{{ $booking->bus->foto }}" alt="{{ $booking->bus->nama_bus }}" data-fallback="true" class="w-16 h-12 rounded-lg object-cover shrink-0 bg-ocean-deep">
                <div class="min-w-0">
                  <p class="font-title text-body-md text-charcoal-text truncate">{{ $booking->bus->nama_bus }} ({{ $booking->bus->label_kapasitas }})</p>
                  <p class="font-body text-label-sm text-muted-slate truncate">{{ $booking->tujuan }}</p>
                </div>
              </div>

              <div class="flex items-center justify-between pt-2 border-t border-light-outline-variant/70">
                <span class="font-headline text-title-md tabular-nums {{ $booking->status === \App\Models\Booking::STATUS_DIBATALKAN ? 'text-muted-slate line-through' : 'text-ocean-navy' }}">
                  {{ $booking->formattedTotal() }}
                </span>
                <div class="flex flex-wrap items-center gap-1.5">
                  <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="px-3.5 py-2 rounded-xl border border-light-outline-variant bg-pure-white font-label text-label-sm text-charcoal-text">Detail</a>
                  @if ($booking->bisaDibatalkanPelanggan())
                    <a href="{{ route('pelanggan.pembayaran.show', $booking) }}" class="px-3.5 py-2 rounded-xl bg-light-primary text-pure-white font-label text-label-sm">Bayar</a>
                  @elseif ($booking->isPaid())
                    <a href="{{ route('pelanggan.pemesanan.invoice', $booking) }}" class="px-3.5 py-2 rounded-xl bg-ice-tint text-light-primary font-label text-label-sm">Invoice</a>
                  @elseif ($booking->status === \App\Models\Booking::STATUS_DIBATALKAN)
                    <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $booking->bus_id]) }}" class="px-3.5 py-2 rounded-xl bg-light-primary text-pure-white font-label text-label-sm">Pesan Lagi</a>
                  @endif
                </div>
              </div>
            </article>
          @endforeach
        </section>

        <!-- Desktop Modern Table -->
        <section class="hidden md:block bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase tracking-wider">
                  <th class="py-4 px-6">Kode Booking</th>
                  <th class="py-4 px-6">Armada &amp; Tujuan</th>
                  <th class="py-4 px-6">Jadwal Sewa</th>
                  <th class="py-4 px-6">Total Biaya</th>
                  <th class="py-4 px-6">Status</th>
                  <th class="py-4 px-6 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
                @foreach ($bookings as $booking)
                  <tr class="hover:bg-soft-gray/70 transition-colors duration-state-change">
                    <td class="py-4 px-6 font-mono text-mono-md text-charcoal-text whitespace-nowrap">{{ $booking->kode_booking }}</td>
                    <td class="py-4 px-6">
                      <div class="flex items-center gap-3">
                        <img src="{{ $booking->bus->foto }}" alt="{{ $booking->bus->nama_bus }}" data-fallback="true" class="w-14 h-10 rounded-lg object-cover shrink-0 bg-ocean-deep border border-light-outline-variant">
                        <div>
                          <span class="font-title text-charcoal-text block">{{ $booking->bus->nama_bus }} ({{ $booking->bus->label_kapasitas }})</span>
                          <span class="text-muted-slate text-label-sm">{{ $booking->tujuan }}</span>
                        </div>
                      </div>
                    </td>
                    <td class="py-4 px-6 tabular-nums text-charcoal-text whitespace-nowrap">{{ $booking->rentangTanggal() }}</td>
                    <td class="py-4 px-6 font-title tabular-nums whitespace-nowrap {{ $booking->status === \App\Models\Booking::STATUS_DIBATALKAN ? 'text-muted-slate line-through' : 'text-ocean-navy' }}">{{ $booking->formattedTotal() }}</td>
                    <td class="py-4 px-6">
                      <span class="inline-flex items-center px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-label-sm whitespace-nowrap">
                        {{ $booking->status }}
                      </span>
                    </td>
                    <td class="py-4 px-6 text-right">
                      <div class="inline-flex items-center gap-1.5">
                        <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="px-3.5 py-2 rounded-xl border border-light-outline-variant bg-pure-white hover:border-light-primary hover:bg-soft-gray font-label text-label-sm text-charcoal-text transition-all duration-state-change">Detail</a>
                        @if ($booking->bisaDibatalkanPelanggan())
                          <a href="{{ route('pelanggan.pembayaran.show', $booking) }}" class="px-3.5 py-2 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm transition-all duration-state-change">Bayar</a>
                          <form method="POST" action="{{ route('pelanggan.pemesanan.cancel', $booking) }}" onsubmit="return confirm('Batalkan pesanan {{ $booking->kode_booking }}?');">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 rounded-xl border border-light-error/60 text-light-error hover:bg-light-error hover:text-pure-white font-label text-label-sm transition-all duration-state-change cursor-pointer">Batalkan</button>
                          </form>
                        @elseif ($booking->isPaid())
                          <a href="{{ route('pelanggan.pemesanan.invoice', $booking) }}" class="px-3.5 py-2 rounded-xl bg-ice-tint text-light-primary hover:bg-brand-orange hover:text-charcoal-text font-label text-label-sm transition-all duration-state-change">Invoice</a>
                        @elseif ($booking->status === \App\Models\Booking::STATUS_DIBATALKAN)
                          <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $booking->bus_id]) }}" class="px-3.5 py-2 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm transition-all duration-state-change">Pesan Lagi</a>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </section>
      @endif
    </main>

    <x-footer />
  </div>
@endsection
