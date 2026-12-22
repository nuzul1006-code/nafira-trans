@extends('layouts.nafira')

@section('title', 'Portal Pelanggan — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="dashboard" />

    <!-- OCEAN NAVY WELCOME HERO -->
    <section class="relative hero-ambient-glow text-pure-white pt-9 pb-20 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-7xl mx-auto px-page-margin">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-orange to-light-primary text-charcoal-text font-headline text-headline-md shadow-sky-glow shrink-0">
              {{ $user->initials() }}
            </span>
            <div class="flex flex-col gap-1">
              <div class="flex flex-wrap items-center gap-2.5">
                <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">PORTAL PELANGGAN</span>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-bg text-emerald-text font-label text-[11px]">{{ $user->role }}</span>
              </div>
              <h1 class="font-headline text-headline-lg-mobile sm:text-[32px] text-pure-white leading-tight">
                Halo, {{ $user->name }}
              </h1>
              <p class="font-body text-body-md text-dark-on-surface-variant">
                {{ $user->email }}
                @if ($user->no_hp)
                  • {{ $user->no_hp }}
                @endif
              </p>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('pelanggan.pemesanan.create') }}" class="group inline-flex items-center gap-2 px-5 py-3 rounded-full bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text font-label text-label-sm shadow-sky-glow transition-all duration-state-change active:scale-[0.98]">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_circle</span>
              <span>Pesan Armada</span>
            </a>
            <a href="{{ route('pelanggan.pemesanan.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-pure-white/10 hover:bg-pure-white/20 border border-pure-white/20 text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">
              <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">receipt_long</span>
              <span>Riwayat ({{ $bookingStats['total'] }})</span>
            </a>
            <a href="{{ route('pelanggan.darurat.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-pure-white/10 hover:bg-pure-white/20 border border-pure-white/20 text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">
              <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">gps_fixed</span>
              <span>Darurat &amp; GPS</span>
            </a>
            <a href="{{ route('pelanggan.profil') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-pure-white/10 hover:bg-pure-white/20 border border-pure-white/20 text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">
              <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">manage_accounts</span>
              <span>Kelola Profil</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10 flex flex-col gap-8">

      @if (session('status'))
        <div role="status" class="rounded-2xl bg-pure-white border border-emerald-text/30 text-emerald-text px-5 py-4 font-label text-label-lg flex items-center gap-3 shadow-ocean-sm">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      <!-- Quick KPI Cards -->
      <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 flex items-center gap-4">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-ice-tint text-light-primary shrink-0">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">receipt_long</span>
          </span>
          <div>
            <span class="block font-label text-[11px] uppercase tracking-wider text-muted-slate">Total Transaksi</span>
            <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $bookingStats['total'] }} Pesanan</span>
          </div>
        </div>

        <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 flex items-center gap-4">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-ice-tint text-light-primary shrink-0">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">directions_bus</span>
          </span>
          <div>
            <span class="block font-label text-[11px] uppercase tracking-wider text-muted-slate">Armada Operasional</span>
            <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $buses->count() }} Unit Siap</span>
          </div>
        </div>

        <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 flex items-center gap-4">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-emerald-bg text-emerald-text shrink-0">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">verified_user</span>
          </span>
          <div>
            <span class="block font-label text-[11px] uppercase tracking-wider text-muted-slate">Proteksi Jadwal</span>
            <span class="font-headline text-headline-md text-charcoal-text">Anti Double-Book</span>
          </div>
        </div>
      </section>

      <!-- Recent Bookings Section -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant p-6 md:p-8 shadow-ocean-sm flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">RINGKASAN PESANAN</span>
            <h2 class="font-headline text-headline-md text-charcoal-text">Pesanan Terbaru Saya</h2>
          </div>
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="group inline-flex items-center gap-1.5 text-light-primary hover:text-charcoal font-label text-label-sm transition-colors duration-state-change">
            <span>Lihat Semua Riwayat</span>
            <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        @if ($recentBookings->isEmpty())
          <div class="rounded-2xl bg-soft-gray border border-light-outline-variant p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
              <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-ice-tint text-light-primary shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">event_available</span>
              </span>
              <div>
                <p class="font-title text-title-md text-charcoal-text">Belum ada pemesanan tercatat</p>
                <p class="font-body text-body-md text-muted-slate">Pilih armada pariwisata dan jadwal keberangkatan H-1 secara online tanpa khawatir bentrok jadwal.</p>
              </div>
            </div>
            <a href="{{ route('pelanggan.pemesanan.create') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shrink-0 shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
              <span>Buat Pesanan Pertama</span>
            </a>
          </div>
        @else
          <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($recentBookings as $booking)
              <article class="rounded-2xl border border-light-outline-variant bg-soft-gray/70 hover:bg-pure-white hover:border-brand-orange/60 hover:shadow-ocean-md hover:-translate-y-1 transition-all duration-surface-enter p-5 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-2">
                  <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-mono-md text-charcoal-text font-semibold">{{ $booking->kode_booking }}</span>
                    <span class="px-2.5 py-0.5 rounded-full font-label text-[11px] {{ $booking->statusBadgeClass() }}">{{ $booking->status }}</span>
                  </div>
                  <p class="font-title text-title-md text-charcoal-text">{{ $booking->bus?->nama_bus ?? 'Armada Nafira' }}</p>
                  <p class="font-body text-body-md text-muted-slate">{{ $booking->tujuan }}</p>
                  <p class="font-body text-label-sm text-muted-slate tabular-nums inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-body-md text-light-primary" aria-hidden="true">calendar_today</span>
                    <span>{{ $booking->rentangTanggal() }} ({{ $booking->jumlahHari() }} hari)</span>
                  </p>
                </div>
                <div class="pt-3 border-t border-light-outline-variant/80 flex items-center justify-between gap-2">
                  <span class="font-headline text-title-md text-ocean-navy tabular-nums">{{ $booking->formattedTotal() }}</span>
                  <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="px-4 py-2 rounded-xl bg-pure-white border border-light-outline-variant hover:border-light-primary text-charcoal-text font-label text-label-sm transition-colors duration-state-change">Detail</a>
                </div>
              </article>
            @endforeach
          </div>
        @endif
      </section>

      <!-- Customer Service Highlight Banner -->
      <section class="banner-ambient-glow text-pure-white rounded-3xl p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 border border-brand-orange/25 shadow-ocean-lg">
        <div class="flex flex-col gap-2 max-w-2xl">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-brand-orange text-title-lg" aria-hidden="true">verified</span>
            <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">LAYANAN RESERVASI TERINTEGRASI</span>
          </div>
          <h2 class="font-headline text-headline-md text-pure-white">Pemesanan Online, Pembayaran Midtrans &amp; E-Invoice Otomatis</h2>
          <p class="font-body text-body-md text-dark-on-surface-variant leading-relaxed">
            Jadwal armada dikunci otomatis saat pesanan dibuat, mendukung pembayaran Virtual Account, QRIS, dan E-Wallet, serta pengiriman E-Invoice PDF langsung ke email Anda.
          </p>
        </div>
        <div class="flex flex-wrap gap-2.5 shrink-0">
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="inline-flex items-center gap-1.5 px-5 py-3 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text font-label text-label-sm shadow-sky-glow transition-all duration-state-change active:scale-[0.98]">
            <span>Buat Pemesanan Baru</span>
          </a>
          <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-5 py-3 rounded-xl bg-whatsapp hover:bg-emerald-text text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
            <span>Konsultasi WhatsApp</span>
          </a>
        </div>
      </section>

      <!-- Quick Fleet Overview with Photos -->
      <section class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">PILIHAN UNIT CEPAT</span>
            <h2 class="font-headline text-headline-md text-charcoal-text">Armada Tersedia ({{ $buses->count() }} Unit)</h2>
          </div>
          <a href="{{ route('armada.index') }}" class="group inline-flex items-center gap-1.5 text-light-primary hover:text-charcoal font-label text-label-sm">
            <span>Buka Katalog Lengkap</span>
            <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach ($buses as $bus)
            <article class="group bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm hover:shadow-ocean-lg hover:border-brand-orange/60 hover:-translate-y-1 transition-all duration-surface-enter overflow-hidden flex flex-col justify-between">
              <div>
                <div class="relative overflow-hidden aspect-[16/10] bg-ocean-deep">
                  <img src="{{ $bus->foto }}" alt="{{ $bus->nama_bus }}" data-fallback="true" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                  <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/70 via-transparent to-transparent" aria-hidden="true"></div>
                  <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-ocean-deep/80 backdrop-blur-md border border-pure-white/20 text-pure-white font-mono text-[11px]">{{ $bus->plat_nomor }}</span>
                  <span class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-brand-orange text-charcoal-text font-label text-[11px]">{{ $bus->label_kategori }}</span>
                </div>
                <div class="p-5 flex flex-col gap-1.5">
                  <h3 class="font-headline text-title-lg text-charcoal-text group-hover:text-light-primary transition-colors duration-state-change">{{ $bus->nama_bus }}</h3>
                  <p class="font-body text-body-md text-muted-slate">{{ $bus->label_kapasitas }}</p>
                </div>
              </div>
              <div class="px-5 pb-5 pt-3.5 border-t border-light-outline-variant/70 flex items-center justify-between gap-2">
                <span class="font-headline text-title-md text-ocean-navy tabular-nums">{{ $bus->formattedTarif() }}<span class="text-label-sm text-muted-slate font-body">/hari</span></span>
                <div class="flex items-center gap-1.5">
                  <a href="{{ route('armada.show', $bus) }}" class="px-3.5 py-2 rounded-xl border border-light-outline-variant hover:border-light-primary text-charcoal-text font-label text-label-sm transition-colors duration-state-change">Detail</a>
                  <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $bus->id]) }}" class="px-4 py-2 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">Pesan</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    </main>

    <x-footer />
  </div>
@endsection
