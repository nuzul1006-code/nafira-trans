@extends('layouts.nafira')

@section('title', 'Detail Pesanan ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  @php
    $isCancelled = $booking->status === \App\Models\Booking::STATUS_DIBATALKAN;
    $stepIndex = match ($booking->status) {
      \App\Models\Booking::STATUS_MENUNGGU_PEMBAYARAN => 1,
      \App\Models\Booking::STATUS_DIPROSES => 2,
      \App\Models\Booking::STATUS_BERJALAN => 3,
      \App\Models\Booking::STATUS_SELESAI => 4,
      default => 0,
    };
  @endphp

  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <!-- COMPACT OCEAN NAVY HERO HEADER -->
    <section class="relative hero-ambient-glow text-pure-white pt-8 pb-20 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-5xl mx-auto px-page-margin">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
          <nav aria-label="Breadcrumb" class="hero-breadcrumb">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">home</span>
              <span>Beranda</span>
            </a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
            <a href="{{ route('pelanggan.pemesanan.index') }}" class="text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">Riwayat Pemesanan</a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
            <span class="text-pure-white font-mono font-semibold">{{ $booking->kode_booking }}</span>
          </nav>

          <a href="{{ route('pelanggan.pemesanan.index') }}" class="group hero-cta-pill focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
            <span class="hero-cta-icon">
              <span class="material-symbols-outlined text-[18px] transition-transform duration-state-change group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
            </span>
            <span>Kembali ke Riwayat</span>
          </a>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
          <div>
            <div class="flex flex-wrap items-center gap-2.5 mb-2">
              <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">RINGKASAN PESANAN</span>
              <span class="px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-label-sm">{{ $booking->status }}</span>
            </div>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[36px] sm:leading-[44px] text-pure-white font-mono tracking-tight">
              {{ $booking->kode_booking }}
            </h1>
          </div>

          <div class="sm:text-right">
            <span class="block font-label text-label-sm text-dark-on-surface-variant uppercase tracking-wider">Total Pembayaran</span>
            <p class="font-headline text-[30px] leading-tight text-brand-orange tabular-nums">{{ $booking->formattedTotal() }}</p>
          </div>
        </div>
      </div>
    </section>

    <main class="flex-1 max-w-5xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10 flex flex-col gap-6">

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

      <!-- Status Progress Bar (for active/completed orders) -->
      @if (! $isCancelled)
        <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 sm:p-6">
          <ol class="grid grid-cols-2 sm:grid-cols-4 gap-3" aria-label="Progres Status Pemesanan">
            @foreach ([1 => 'Menunggu Bayar', 2 => 'Lunas & Diproses', 3 => 'Sedang Berjalan', 4 => 'Selesai'] as $idx => $stepTitle)
              @php $reached = $stepIndex >= $idx; @endphp
              <li class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 {{ $reached ? 'bg-ice-tint border border-brand-orange/35 text-ocean-navy' : 'bg-soft-gray border border-light-outline-variant/60 text-muted-slate' }}">
                <span class="w-6 h-6 rounded-full inline-flex items-center justify-center font-mono text-[11px] shrink-0 {{ $reached ? 'bg-light-primary text-pure-white' : 'bg-pure-white border border-light-outline-variant text-muted-slate' }}">
                  @if ($stepIndex > $idx)
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check</span>
                  @else
                    {{ $idx }}
                  @endif
                </span>
                <span class="font-label text-label-sm">{{ $stepTitle }}</span>
              </li>
            @endforeach
          </ol>
        </section>
      @endif

      <!-- Main Detail Card -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-6 md:p-8 flex flex-col gap-6">

        <!-- Fleet Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-soft-gray border border-light-outline-variant/80 rounded-2xl p-4">
          <div class="flex items-center gap-4">
            <img src="{{ $booking->bus->foto }}" alt="{{ $booking->bus->nama_bus }}" data-fallback="true" class="w-28 h-20 rounded-xl object-cover shrink-0 bg-ocean-deep">
            <div class="flex flex-col gap-0.5">
              <span class="font-label text-[11px] uppercase tracking-wider text-light-primary">{{ $booking->bus->label_kategori }}</span>
              <span class="font-headline text-title-lg text-charcoal-text">{{ $booking->bus->nama_bus }}</span>
              <span class="font-body text-body-md text-muted-slate tabular-nums">{{ $booking->bus->label_kapasitas }} • {{ $booking->bus->plat_nomor }}</span>
            </div>
          </div>
          <a href="{{ route('armada.show', $booking->bus) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-light-outline-variant bg-pure-white hover:border-light-primary font-label text-label-sm text-charcoal-text transition-colors duration-state-change shrink-0">
            <span>Lihat Detail Armada</span>
            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <!-- Structured Details Grid -->
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-body text-body-md">
          <div class="rounded-xl bg-soft-gray/70 border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Tanggal Sewa</dt>
            <dd class="font-title text-charcoal-text tabular-nums">{{ $booking->rentangTanggal() }} ({{ $booking->jumlahHari() }} hari)</dd>
          </div>
          <div class="rounded-xl bg-soft-gray/70 border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Tarif Harian</dt>
            <dd class="font-title text-charcoal-text tabular-nums">{{ $booking->bus->formattedTarif() }} /hari</dd>
          </div>
          <div class="rounded-xl bg-soft-gray/70 border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Kota Tujuan</dt>
            <dd class="font-title text-charcoal-text">{{ $booking->tujuan }}</dd>
          </div>
          <div class="rounded-xl bg-soft-gray/70 border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Jumlah Penumpang</dt>
            <dd class="font-title text-charcoal-text tabular-nums">{{ $booking->jumlah_penumpang }} orang</dd>
          </div>
          <div class="sm:col-span-2 rounded-xl bg-soft-gray/70 border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Titik Penjemputan</dt>
            <dd class="font-title text-charcoal-text">{{ $booking->titik_jemput }}</dd>
          </div>
          @if ($booking->catatan)
            <div class="sm:col-span-2 rounded-xl bg-soft-gray/70 border border-light-outline-variant/70 p-4">
              <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Catatan Tambahan</dt>
              <dd class="font-body text-charcoal-text">{{ $booking->catatan }}</dd>
            </div>
          @endif
          <div class="rounded-xl bg-soft-gray/70 border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Pemesan</dt>
            <dd class="font-title text-charcoal-text">{{ $booking->user->name }}</dd>
          </div>
          <div class="rounded-xl bg-soft-gray/70 border border-light-outline-variant/70 p-4">
            <dt class="font-label text-[11px] uppercase tracking-wider text-muted-slate mb-1">Dibuat Pada</dt>
            <dd class="font-title text-charcoal-text tabular-nums">{{ $booking->created_at->translatedFormat('d M Y H:i') }} WIB</dd>
          </div>
        </dl>

        <!-- Contextual Status Banner & Actions -->
        @if ($booking->status === \App\Models\Booking::STATUS_MENUNGGU_PEMBAYARAN)
          <div class="rounded-2xl bg-status-amber-bg border border-status-amber-text/25 text-status-amber-text p-5 flex items-start gap-3.5">
            <span class="material-symbols-outlined text-headline-md shrink-0" aria-hidden="true">schedule</span>
            <div class="flex flex-col gap-1">
              <span class="font-title text-title-md">Menunggu Pembayaran</span>
              <p class="font-body text-body-md">Selesaikan pembayaran sebelum <strong>{{ $booking->batas_bayar->translatedFormat('d M Y H:i') }} WIB</strong>. Jika terlewat, pesanan otomatis dibatalkan dan jadwal bus kembali tersedia.</p>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row gap-3 pt-1">
            <a href="{{ route('pelanggan.pembayaran.show', $booking) }}" class="group inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg shadow-ocean-md transition-all duration-state-change active:scale-[0.98]">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">payments</span>
              <span>Bayar Sekarang via Midtrans</span>
              <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </a>
            <form method="POST" action="{{ route('pelanggan.pemesanan.cancel', $booking) }}" onsubmit="return confirm('Batalkan pesanan {{ $booking->kode_booking }}?');">
              @csrf
              <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl border border-light-error text-light-error hover:bg-light-error hover:text-pure-white font-label text-label-lg transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">cancel</span>
                <span>Batalkan Pesanan</span>
              </button>
            </form>
          </div>
        @elseif ($booking->status === \App\Models\Booking::STATUS_DIBATALKAN)
          <div class="rounded-2xl bg-light-error/10 border border-light-error/25 text-light-error p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
              <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">cancel</span>
              <span class="font-body text-body-md">Pesanan ini telah dibatalkan. Jadwal bus sudah tersedia kembali untuk pelanggan lain.</span>
            </div>
            <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $booking->bus_id]) }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shrink-0 transition-colors duration-state-change">
              <span>Pesan Lagi</span>
            </a>
          </div>
        @else
          <div class="rounded-2xl bg-ice-tint border border-brand-orange/35 text-ocean-navy p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
              <span class="material-symbols-outlined text-title-lg text-emerald-text shrink-0" aria-hidden="true">verified</span>
              <span class="font-body text-body-md">Pembayaran telah terverifikasi lunas. Pembatalan setelah lunas hanya dapat dilakukan melalui pengajuan ke Admin.</span>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
              <a href="{{ route('pelanggan.darurat.index', ['booking' => $booking->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-pure-white border border-light-outline-variant hover:border-light-primary text-charcoal-text font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">gps_fixed</span>
                <span>GPS &amp; Darurat</span>
              </a>
              <a href="{{ route('pelanggan.pemesanan.invoice', $booking) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
                <span>Lihat E-Invoice</span>
              </a>
              <a href="{{ route('pelanggan.pemesanan.invoice.pdf', $booking) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                <span>Unduh PDF</span>
              </a>
            </div>
          </div>
        @endif
      </section>
    </main>

    <x-footer />
  </div>
@endsection
