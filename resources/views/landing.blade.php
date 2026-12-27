@extends('layouts.nafira')

@section('title', 'Nafira Trans — Sewa Bus Pariwisata Indramayu & Jawa–Bali')

@section('content')
  <div class="min-h-screen flex flex-col">

    <!-- MINIMALIST DARK OCEAN GLASS NAVBAR -->
    <header id="landing-navbar" data-glass-nav class="nav-dark-minimal nav-dark-overlay fixed top-0 left-0 right-0 z-40">
      <div class="max-w-7xl mx-auto px-page-margin py-3.5 flex items-center justify-between gap-4">
        <!-- Brand Mark -->
        <a href="{{ route('home') }}" class="shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange rounded-xl">
          <x-brand-badge subtitle="BUS PARIWISATA • INDRAMAYU" size="sm" />
        </a>

        <!-- Desktop Navigation Links -->
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1.5">
          <a href="#beranda" class="nav-link-minimal is-active px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Beranda</a>
          <a href="{{ route('armada.index') }}" class="nav-link-minimal px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Armada</a>
          <a href="{{ route('kalender.index') }}" class="nav-link-minimal px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Kalender</a>
          <a href="#tentang-kami" class="nav-link-minimal px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Tentang Kami</a>
          <a href="#kontak" class="nav-link-minimal px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Kontak</a>
        </nav>

        <!-- Desktop Auth / Primary CTA -->
        <div class="hidden lg:flex items-center gap-2.5 shrink-0 font-nav">
          @auth
            <a href="{{ route(Auth::user()->dashboardRouteName()) }}" class="inline-flex items-center gap-1.5 text-pure-white/95 hover:text-brand-orange hover:bg-pure-white/10 px-4 py-2 rounded-full transition-all duration-state-change text-[13.5px] font-medium tracking-[0.015em] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
              <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">account_circle</span>
              <span>{{ Str::limit(Auth::user()->name, 16) }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
              @csrf
              <button type="submit" class="inline-flex items-center justify-center bg-gradient-to-r from-brand-orange to-brand-orange-hover text-charcoal-text px-4 py-2 rounded-full shadow-sky-glow transition-all duration-state-change active:scale-[0.98] text-[13.5px] font-semibold tracking-[0.015em] cursor-pointer">
                Keluar
              </button>
            </form>
          @else
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-pure-white/90 hover:text-brand-orange hover:bg-pure-white/10 px-4 py-2 rounded-full transition-all duration-state-change text-[13.5px] font-medium tracking-[0.015em] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
              <span>Masuk</span>
            </a>
            <a href="{{ route('pelanggan.pemesanan.create') }}" class="group inline-flex items-center gap-1.5 bg-gradient-to-r from-brand-orange to-brand-orange-hover hover:brightness-105 text-charcoal-text px-5 py-2.5 rounded-full shadow-sky-glow text-[13.5px] font-semibold tracking-[0.015em] transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white">
              <span>Pesan Sekarang</span>
              <span class="material-symbols-outlined text-[18px] transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </a>
          @endauth
        </div>

        <!-- Mobile Menu Toggle (44x44 touch target) -->
        <button
          id="landing-mobile-toggle"
          type="button"
          aria-expanded="false"
          aria-controls="landing-mobile-menu"
          aria-label="Buka menu navigasi"
          class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-full bg-pure-white/10 border border-pure-white/20 text-pure-white hover:bg-pure-white/20 transition-colors duration-state-change cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange shrink-0"
        >
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
        </button>
      </div>

      <!-- Mobile Navigation Drawer -->
      <div id="landing-mobile-menu" class="hidden lg:hidden border-t border-pure-white/10 bg-ocean-deep/98 backdrop-blur-xl max-h-[calc(100vh-72px)] overflow-y-auto">
        <div class="max-w-7xl mx-auto px-page-margin py-4 flex flex-col gap-2">
          <a href="#beranda" class="landing-mobile-link px-4 py-3 rounded-xl font-label text-label-lg bg-brand-orange text-charcoal-text">Beranda</a>
          <a href="{{ route('armada.index') }}" class="landing-mobile-link px-4 py-3 rounded-xl font-label text-label-lg text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white">Katalog Armada</a>
          <a href="{{ route('kalender.index') }}" class="landing-mobile-link px-4 py-3 rounded-xl font-label text-label-lg text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white">Kalender Ketersediaan</a>
          <a href="#tentang-kami" class="landing-mobile-link px-4 py-3 rounded-xl font-label text-label-lg text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white">Tentang Kami</a>
          <a href="#kontak" class="landing-mobile-link px-4 py-3 rounded-xl font-label text-label-lg text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white">Kontak</a>

          <div class="pt-2 mt-1 border-t border-pure-white/10 grid grid-cols-2 gap-2">
            @auth
              <a href="{{ route(Auth::user()->dashboardRouteName()) }}" class="text-center px-4 py-3 rounded-full bg-brand-orange text-charcoal-text font-label text-label-sm">Dashboard</a>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-4 py-3 rounded-full border border-pure-white/25 text-pure-white font-label text-label-sm cursor-pointer">Keluar</button>
              </form>
            @else
              <a href="{{ route('login') }}" class="text-center px-4 py-3 rounded-full border border-pure-white/25 text-pure-white font-label text-label-sm">Masuk</a>
              <a href="{{ route('pelanggan.pemesanan.create') }}" class="text-center px-4 py-3 rounded-full bg-brand-orange text-charcoal-text font-label text-label-sm">Pesan Sekarang</a>
            @endauth
          </div>
        </div>
      </div>
    </header>

    @php
      $heroSlides = [
        [
          'src' => asset('images/hero/buspariwisata.webp'),
          'alt' => 'Bus Pariwisata Jetbus 5 PO Nafira Trans',
          'tag' => 'ARMADA UNGGULAN',
          'title' => 'Bus Pariwisata Jetbus 5',
          'subtitle' => 'Kabin Executive • Rute Jawa & Bali',
        ],
        [
          'src' => asset('images/hero/bigbus.webp'),
          'alt' => 'Big Bus High Deck 3+ PO Nafira Trans',
          'tag' => 'KAPASITAS BESAR',
          'title' => 'Big Bus High Deck 3+',
          'subtitle' => 'Ideal untuk Study Tour & Rombongan Besar',
        ],
        [
          'src' => asset('images/hero/mediumbus.png'),
          'alt' => 'Medium Bus Pariwisata PO Nafira Trans',
          'tag' => 'LINCAH & NYAMAN',
          'title' => 'Medium Bus Pariwisata',
          'subtitle' => '35 Kursi • Wisata Keluarga & Gathering',
        ],
      ];
    @endphp

    <!-- 1. FULL-BLEED SLIDING PHOTO HERO SECTION -->
    <section
      id="beranda"
      data-hero-slider
      class="relative bg-ocean-deep text-pure-white overflow-hidden pt-24 pb-24 sm:pt-28 sm:pb-28 lg:pt-32 lg:pb-32 select-none"
    >
      <!-- Sliding Background Photos Track -->
      <div class="absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
        <div
          id="hero-bg-track"
          class="flex h-full w-[300%] transition-transform duration-700 ease-out will-change-transform"
          style="transform: translateX(0%);"
        >
          @foreach ($heroSlides as $slide)
            <div class="relative w-1/3 h-full shrink-0">
              <img
                src="{{ $slide['src'] }}"
                alt="{{ $slide['alt'] }}"
                class="w-full h-full object-cover object-center"
                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
              >
            </div>
          @endforeach
        </div>

        <!-- Ocean Navy Gradient Scrims (High Text Legibility + Clear Bus Showcase on Right) -->
        <div class="absolute inset-0 bg-gradient-to-r from-ocean-deep/95 via-charcoal/80 to-ocean-deep/35"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/90 via-transparent to-ocean-deep/55"></div>
        <div class="absolute inset-0 hero-grid-pattern opacity-35"></div>
      </div>

      <!-- Desktop Edge Prev / Next Controls -->
      <button
        type="button"
        data-hero-prev
        aria-label="Foto latar sebelumnya"
        class="hidden xl:inline-flex items-center justify-center absolute left-5 top-[42%] -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-ocean-deep/60 hover:bg-brand-orange text-pure-white hover:text-charcoal-text border border-pure-white/25 backdrop-blur-md shadow-ocean-md transition-all duration-state-change active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
      >
        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">chevron_left</span>
      </button>
      <button
        type="button"
        data-hero-next
        aria-label="Foto latar berikutnya"
        class="hidden xl:inline-flex items-center justify-center absolute right-5 top-[42%] -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-ocean-deep/60 hover:bg-brand-orange text-pure-white hover:text-charcoal-text border border-pure-white/25 backdrop-blur-md shadow-ocean-md transition-all duration-state-change active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
      >
        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">chevron_right</span>
      </button>

      <div class="relative z-10 max-w-7xl mx-auto px-page-margin select-text">

        @if (session('status'))
          <div class="mb-8 rounded-2xl bg-emerald-bg text-emerald-text px-5 py-3.5 font-label text-label-lg flex items-center gap-3 shadow-ocean-md border border-emerald-text/15">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
            <span>{{ session('status') }}</span>
          </div>
        @endif

        <!-- Hero Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 items-end gap-8 lg:gap-12 mb-10 lg:mb-12">
          <!-- Left Copy -->
          <div class="lg:col-span-7 flex flex-col items-start gap-6">
            <span class="inline-flex items-center gap-2 bg-ocean-deep/65 backdrop-blur-md border border-brand-orange/45 text-pure-white px-4 py-1.5 rounded-full shadow-ocean-sm">
              <span class="w-2 h-2 rounded-full bg-brand-orange animate-pulse" aria-hidden="true"></span>
              <span class="font-label text-label-sm uppercase tracking-widest text-pure-white/95">PO NAFIRA TRANS • INDRAMAYU SEJAK 2020</span>
            </span>

            <h1 class="font-display text-display-xl-mobile sm:text-[42px] sm:leading-[48px] lg:text-[54px] lg:leading-[60px] tracking-tight text-pure-white text-balance drop-shadow-sm">
              Sewa Bus Pariwisata
              <span class="block bg-gradient-to-r from-brand-orange via-sky-200 to-pure-white bg-clip-text text-transparent">
                Nyaman, Aman &amp; Anti Bentrok
              </span>
            </h1>

            <p class="font-body text-body-lg text-pure-white/90 max-w-xl leading-relaxed text-pretty">
              Nikmati kemudahan pemesanan {{ $buses->count() }} unit armada resmi Nafira Trans untuk wisata keluarga, study tour, hingga gathering instansi rute Jawa–Bali — dilengkapi jadwal real-time, Midtrans otomatis, dan E-Invoice PDF.
            </p>

            <!-- Hero Quick CTAs -->
            <div class="flex flex-wrap items-center gap-3 pt-1">
              <a href="#armada" class="group inline-flex items-center gap-2 bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text px-6 py-3.5 rounded-full shadow-sky-glow font-label text-label-lg transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white">
                <span>Jelajahi Armada</span>
                <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-y-0.5" aria-hidden="true">arrow_downward</span>
              </a>
              <a href="{{ route('kalender.index') }}" class="inline-flex items-center gap-2 bg-ocean-deep/60 hover:bg-ocean-deep/80 backdrop-blur-md border border-pure-white/25 text-pure-white px-6 py-3.5 rounded-full font-label text-label-lg transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
                <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">calendar_month</span>
                <span>Cek Kalender</span>
              </a>
            </div>
          </div>

          <!-- Right Bottom Slide Caption & Manual Slider Controls (Leaves Background Photo Open & Visible) -->
          <div class="lg:col-span-5 flex flex-col items-start lg:items-end justify-end gap-3 lg:pb-1">
            <div
              data-hero-controls
              class="w-full sm:w-auto sm:min-w-[320px] rounded-2xl bg-ocean-deep/70 backdrop-blur-xl border border-pure-white/20 p-4 shadow-ocean-lg flex flex-col gap-3"
            >
              <div class="flex items-start justify-between gap-4">
                <div>
                  <p id="hero-slide-tag" class="font-label text-[11px] text-brand-orange uppercase tracking-widest">{{ $heroSlides[0]['tag'] }}</p>
                  <p id="hero-slide-title" class="font-title text-title-md text-pure-white leading-snug">{{ $heroSlides[0]['title'] }}</p>
                  <p id="hero-slide-subtitle" class="font-body text-[12px] text-dark-on-surface-variant">{{ $heroSlides[0]['subtitle'] }}</p>
                </div>
                <span id="hero-slide-counter" class="font-mono text-label-sm text-brand-orange bg-pure-white/10 border border-pure-white/15 px-2.5 py-1 rounded-full shrink-0 tabular-nums">
                  01 / 03
                </span>
              </div>

              <div class="flex items-center justify-between gap-3 pt-2 border-t border-pure-white/15">
                <!-- Indicator Dots -->
                <div class="flex items-center gap-2" role="tablist" aria-label="Pilih foto latar armada">
                  @foreach ($heroSlides as $idx => $slide)
                    <button
                      type="button"
                      role="tab"
                      data-hero-dot="{{ $idx }}"
                      aria-label="Tampilkan foto {{ $idx + 1 }}: {{ $slide['title'] }}"
                      aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                      class="h-2.5 rounded-full transition-all duration-300 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $idx === 0 ? 'w-7 bg-brand-orange' : 'w-2.5 bg-pure-white/40 hover:bg-pure-white/70' }}"
                    ></button>
                  @endforeach
                </div>

                <!-- Prev / Next Buttons -->
                <div class="flex items-center gap-1.5">
                  <button
                    type="button"
                    data-hero-prev
                    aria-label="Geser ke foto sebelumnya"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-pure-white/10 hover:bg-brand-orange text-pure-white hover:text-charcoal-text border border-pure-white/20 transition-all duration-state-change active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
                  >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                  </button>
                  <button
                    type="button"
                    data-hero-next
                    aria-label="Geser ke foto berikutnya"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-pure-white/10 hover:bg-brand-orange text-pure-white hover:text-charcoal-text border border-pure-white/20 transition-all duration-state-change active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
                  >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Floating Availability Search Card -->
        <form id="availability-form" method="GET" action="{{ route('home') }}#armada" class="bg-pure-white/95 backdrop-blur-xl text-charcoal-text rounded-2xl p-5 sm:p-6 shadow-ocean-lg border border-pure-white/40">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <!-- Tanggal Berangkat -->
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-sm text-charcoal-text uppercase tracking-wider flex items-center gap-1.5">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">calendar_today</span>
                <span>Tanggal Berangkat</span>
              </span>
              <input
                type="date"
                id="tgl-berangkat"
                name="tgl_berangkat"
                value="{{ $tglBerangkat }}"
                class="w-full rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white px-4 py-3 font-mono text-mono-md text-charcoal-text tabular-nums transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
              >
            </label>

            <!-- Tanggal Selesai -->
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-sm text-charcoal-text uppercase tracking-wider flex items-center gap-1.5">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">event</span>
                <span>Tanggal Selesai</span>
              </span>
              <input
                type="date"
                id="tgl-selesai"
                name="tgl_selesai"
                value="{{ $tglSelesai }}"
                min="{{ $tglBerangkat }}"
                class="w-full rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white px-4 py-3 font-mono text-mono-md text-charcoal-text tabular-nums transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
              >
            </label>

            <!-- Jenis Armada -->
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-sm text-charcoal-text uppercase tracking-wider flex items-center gap-1.5">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">directions_bus</span>
                <span>Jenis Armada</span>
              </span>
              <select id="jenis-armada" name="jenis_armada" class="w-full rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
                <option value="all" @selected($selectedCategory === 'all')>Semua Jenis Bus ({{ $buses->count() }} Unit)</option>
                <option value="big-luxury" @selected($selectedCategory === 'big-luxury')>Big Bus Legrest (32 Kursi)</option>
                <option value="big-exec" @selected($selectedCategory === 'big-exec')>Big Bus Executive (50–59 Kursi)</option>
                <option value="medium" @selected($selectedCategory === 'medium')>Medium Bus (35 Kursi)</option>
                <option value="elf" @selected($selectedCategory === 'elf')>Elf Long (19 Kursi)</option>
              </select>
            </label>

            <!-- Submit CTA -->
            <button type="submit" class="group w-full inline-flex items-center justify-center gap-2 bg-light-primary hover:bg-ocean-teal-hover text-pure-white px-6 py-3.5 rounded-xl shadow-ocean-md hover:shadow-ocean-lg transition-all duration-state-change active:scale-[0.98] cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange focus-visible:ring-offset-2">
              <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:scale-110" aria-hidden="true">search</span>
              <span class="font-label text-label-lg">Cek Ketersediaan</span>
            </button>
          </div>
          <p id="availability-feedback" role="status" class="{{ $hasSearchFilter ? '' : 'hidden' }} mt-4 text-body-md text-emerald-text font-label bg-emerald-bg border border-emerald-text/15 px-4 py-2.5 rounded-xl flex items-center gap-2">
            @if ($hasSearchFilter)
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
              <span>Menampilkan armada tersedia untuk jadwal {{ $tglBerangkat }} s.d. {{ $tglSelesai }}. Silakan pilih bus di katalog bawah.</span>
            @endif
          </p>
        </form>

      </div>
    </section>

    <!-- OVERLAPPING 4 HIGHLIGHT FEATURE STRIP (Clean Elevated Surface) -->
    <div class="relative z-10 -mt-14 max-w-7xl w-full mx-auto px-page-margin">
      <div class="bg-pure-white rounded-2xl shadow-ocean-lg border border-light-outline-variant p-5 sm:p-6 lg:p-7">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
          <div data-reveal data-reveal-delay="0" class="flex items-center gap-4 p-2 rounded-xl transition-colors duration-state-change hover:bg-soft-gray">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-charcoal to-light-primary text-brand-orange shadow-ocean-sm shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">directions_bus</span>
            </span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-charcoal-text">{{ $buses->count() }} Unit Armada</span>
              <span class="font-body text-body-md text-muted-slate">4 Big Bus, Medium &amp; Elf</span>
            </div>
          </div>

          <div data-reveal data-reveal-delay="60" class="flex items-center gap-4 p-2 rounded-xl transition-colors duration-state-change hover:bg-soft-gray">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-charcoal to-light-primary text-brand-orange shadow-ocean-sm shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">qr_code_2</span>
            </span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-charcoal-text">Midtrans Snap</span>
              <span class="font-body text-body-md text-muted-slate">VA, QRIS &amp; E-Wallet</span>
            </div>
          </div>

          <div data-reveal data-reveal-delay="120" class="flex items-center gap-4 p-2 rounded-xl transition-colors duration-state-change hover:bg-soft-gray">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-charcoal to-light-primary text-brand-orange shadow-ocean-sm shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">receipt_long</span>
            </span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-charcoal-text">E-Invoice PDF</span>
              <span class="font-body text-body-md text-muted-slate">Terkirim Otomatis ke Email</span>
            </div>
          </div>

          <div data-reveal data-reveal-delay="180" class="flex items-center gap-4 p-2 rounded-xl transition-colors duration-state-change hover:bg-soft-gray">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-charcoal to-light-primary text-brand-orange shadow-ocean-sm shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">gps_fixed</span>
            </span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-charcoal-text">Panic Button &amp; GPS</span>
              <span class="font-body text-body-md text-muted-slate">Pantau &amp; Tanggap Darurat</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. FLEET CATALOG SECTION -->
    <section id="armada" class="bg-pure-white py-section-lg">
      <div class="max-w-7xl mx-auto px-page-margin">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
          <div class="flex flex-col items-start gap-2.5 max-w-2xl">
            <span class="inline-flex items-center gap-2 font-label text-label-sm text-light-primary uppercase tracking-widest">
              <span class="w-6 h-0.5 rounded-full bg-brand-orange" aria-hidden="true"></span>
              <span>PILIHAN TERBAIK • {{ $buses->count() }} UNIT OPERASIONAL</span>
            </span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text text-balance">
              Katalog Bus Nafira Trans
            </h2>
            <p class="font-body text-body-lg text-muted-slate text-pretty">
              Armada terawat berkala, kabin bersih, fasilitas hiburan lengkap, serta didukung 12 tim &amp; pengemudi berpengalaman.
            </p>
          </div>

          <!-- Category Filter Pills -->
          <div class="flex flex-col items-start lg:items-end gap-2">
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori bus">
              @foreach (['all' => 'Semua', 'big-luxury' => 'Legrest', 'big-exec' => 'Big Bus', 'medium' => 'Medium Bus', 'elf' => 'Elf Long'] as $catKey => $catLabel)
                <button
                  type="button"
                  data-filter-btn="{{ $catKey }}"
                  class="filter-pill px-4 py-2.5 rounded-full font-label text-label-sm border transition-all duration-state-change active:scale-[0.98] cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $selectedCategory === $catKey ? 'bg-charcoal text-pure-white border-charcoal shadow-ocean-sm' : 'bg-soft-gray text-charcoal-text border-light-outline-variant hover:border-brand-orange hover:bg-pure-white' }}"
                >
                  {{ $catLabel }}
                </button>
              @endforeach
            </div>
            <p id="landing-fleet-count" class="font-body text-label-sm text-muted-slate tabular-nums">
              Menampilkan {{ $buses->count() }} unit armada
            </p>
          </div>
        </div>

        <!-- Fleet Cards Grid (3-column modern layout) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7 items-stretch">
          @foreach ($buses as $bus)
            @php
              $isHidden = $selectedCategory !== 'all' && $bus->kategori !== $selectedCategory;
              $bookParams = array_filter([
                'bus' => $bus->id,
                'tgl_mulai' => $hasSearchFilter ? $tglBerangkat : null,
                'tgl_selesai' => $hasSearchFilter ? $tglSelesai : null,
              ]);
            @endphp
            <x-fleet-card
              :bus="$bus"
              :book-params="$bookParams"
              :delay="($loop->index % 3) * 70"
              heading-tag="h3"
              data-fleet="{{ $bus->kategori }}"
              class="fleet-card {{ $isHidden ? 'hidden' : '' }}"
            />
          @endforeach
        </div>

        <!-- Bottom CTA to Full Catalog -->
        <div class="mt-10 text-center">
          <a href="{{ route('armada.index') }}" class="group inline-flex items-center gap-2 px-7 py-3.5 rounded-full border border-charcoal/20 bg-soft-gray hover:bg-charcoal hover:text-pure-white hover:border-charcoal text-charcoal-text font-label text-label-lg transition-all duration-state-change active:scale-[0.98]">
            <span>Buka Katalog Lengkap &amp; Pencarian Armada</span>
            <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </div>
    </section>

    <!-- 3. ABOUT US SECTION -->
    <section id="tentang-kami" class="bg-soft-gray py-section-lg border-y border-light-outline-variant/60">
      <div class="max-w-7xl mx-auto px-page-margin">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-12">

          <div data-reveal class="lg:col-span-6 flex flex-col gap-5">
            <div class="flex flex-wrap items-center gap-2.5">
              <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-charcoal text-pure-white font-label text-label-sm">
                Tentang Kami
              </span>
              <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-pure-white border border-light-outline-variant shadow-ocean-sm font-label text-label-sm text-charcoal-text">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">location_on</span>
                <span>Indramayu, Jawa Barat</span>
              </span>
            </div>

            <!-- Refined Photo Collage -->
            <div class="relative pb-8 sm:pb-12 pr-2 sm:pr-8">
              <div class="overflow-hidden rounded-3xl shadow-ocean-lg border-4 border-pure-white">
                <img
                  src="{{ asset('images/armada/bigbus4.jpg') }}"
                  alt="Armada Big Bus pariwisata Nafira Trans"
                  data-fallback="true"
                  loading="lazy"
                  class="w-full h-64 sm:h-80 object-cover hover:scale-105 transition-transform duration-500 ease-out"
                >
              </div>
              <div class="w-32 h-32 sm:w-52 sm:h-52 overflow-hidden rounded-2xl shadow-ocean-lg border-4 border-pure-white absolute bottom-0 right-0 bg-ocean-deep">
                <img
                  src="{{ asset('images/armada/mediumbus2.png') }}"
                  alt="Armada Medium Bus pariwisata Nafira Trans"
                  data-fallback="true"
                  loading="lazy"
                  class="w-full h-full object-cover"
                >
              </div>
            </div>
          </div>

          <div data-reveal data-reveal-delay="80" class="lg:col-span-6 flex flex-col items-start gap-5">
            <div class="flex flex-col gap-2">
              <span class="inline-flex items-center gap-2 font-label text-label-sm text-light-primary uppercase tracking-widest">
                <span class="w-6 h-0.5 rounded-full bg-brand-orange" aria-hidden="true"></span>
                <span>PROFIL &amp; KEUNGGULAN</span>
              </span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text text-balance">
                Mengenal Lebih Dekat Nafira Trans
              </h2>
            </div>

            <p class="font-body text-body-lg text-muted-slate leading-relaxed text-pretty">
              Berdiri sejak tahun 2020 dan berlokasi di Jl. Raya Ibu Tin, Pekandangan, Kec. Indramayu, Kab. Indramayu, Jawa Barat 45255, PO Nafira Trans hadir sebagai penyedia jasa sewa bus pariwisata terpercaya dengan 6 unit armada modern (4 Big Bus, 1 Medium Bus, dan 1 Elf Long) serta 12 tim operasional &amp; pengemudi berpengalaman.
            </p>

            <!-- Stat Cards -->
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="bg-pure-white rounded-2xl p-5 border border-light-outline-variant shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-ice-tint text-light-primary shrink-0">
                  <span class="material-symbols-outlined text-headline-md" aria-hidden="true">directions_bus</span>
                </span>
                <div class="flex flex-col">
                  <span class="font-title text-title-lg text-charcoal-text tabular-nums">6 Unit Armada</span>
                  <span class="font-body text-body-md text-muted-slate">4 Big Bus, Medium &amp; Elf</span>
                </div>
              </div>

              <div class="bg-pure-white rounded-2xl p-5 border border-light-outline-variant shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-ice-tint text-light-primary shrink-0">
                  <span class="material-symbols-outlined text-headline-md" aria-hidden="true">groups</span>
                </span>
                <div class="flex flex-col">
                  <span class="font-title text-title-lg text-charcoal-text tabular-nums">Sejak 2020</span>
                  <span class="font-body text-body-md text-muted-slate">12 Tim &amp; Pengemudi Andal</span>
                </div>
              </div>
            </div>

            <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-light-primary hover:bg-ocean-teal-hover text-pure-white shadow-ocean-md transition-all duration-state-change active:scale-[0.98]">
              <span class="font-label text-label-lg">Hubungi Kami ({{ config('nafira.whatsapp_display') }})</span>
              <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
            </a>
          </div>

        </div>
      </div>
    </section>

    <!-- 4. 3-STEP BOOKING PROCESS (Ocean Navy Ambient Section) -->
    <section id="cara-pesan" class="relative hero-ambient-glow text-pure-white py-section-lg overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-7xl mx-auto px-page-margin">
        <div class="text-center max-w-2xl mx-auto mb-12 flex flex-col items-center gap-2.5">
          <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">ALUR PEMESANAN PRAKTIS</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-pure-white text-balance">
            Cara Pemesanan 3 Langkah
          </h2>
          <p class="font-body text-body-lg text-dark-on-surface-variant text-pretty">
            Proses transparan tanpa antre manual — mulai dari cek jadwal hingga E-Invoice resmi di email Anda.
          </p>
        </div>

        <div class="relative grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 items-stretch">
          <!-- Desktop Connector Line -->
          <div class="hidden md:block absolute top-14 left-[18%] right-[18%] h-px bg-gradient-to-r from-brand-orange/20 via-brand-orange/60 to-brand-orange/20 pointer-events-none" aria-hidden="true"></div>

          <article data-reveal data-reveal-delay="0" class="relative bg-pure-white/95 text-charcoal-text rounded-2xl p-7 shadow-ocean-lg border border-pure-white/30 hover:-translate-y-1 transition-all duration-surface-enter flex flex-col items-center text-center gap-4 h-full">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-charcoal text-brand-orange font-mono text-title-md shadow-ocean-sm">01</span>
            <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-ice-tint text-light-primary">
              <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">event_available</span>
            </span>
            <h3 class="font-title text-title-lg text-charcoal-text">Pilih Armada &amp; Tanggal</h3>
            <p class="font-body text-body-md text-muted-slate leading-relaxed text-pretty">
              Tentukan jenis bus yang sesuai kapasitas rombongan dan pilih jadwal keberangkatan bebas bentrok (anti double-booking).
            </p>
          </article>

          <article data-reveal data-reveal-delay="80" class="relative bg-pure-white/95 text-charcoal-text rounded-2xl p-7 shadow-ocean-lg border border-pure-white/30 hover:-translate-y-1 transition-all duration-surface-enter flex flex-col items-center text-center gap-4 h-full">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-charcoal text-brand-orange font-mono text-title-md shadow-ocean-sm">02</span>
            <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-ice-tint text-light-primary">
              <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">credit_card</span>
            </span>
            <h3 class="font-title text-title-lg text-charcoal-text">Pembayaran Transparan</h3>
            <p class="font-body text-body-md text-muted-slate leading-relaxed text-pretty">
              Bayar aman via Midtrans (Virtual Account, QRIS, E-Wallet) dan dapatkan E-Invoice PDF otomatis langsung ke email Anda.
            </p>
          </article>

          <article data-reveal data-reveal-delay="160" class="relative bg-pure-white/95 text-charcoal-text rounded-2xl p-7 shadow-ocean-lg border border-pure-white/30 hover:-translate-y-1 transition-all duration-surface-enter flex flex-col items-center text-center gap-4 h-full">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-charcoal text-brand-orange font-mono text-title-md shadow-ocean-sm">03</span>
            <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-ice-tint text-light-primary">
              <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">local_shipping</span>
            </span>
            <h3 class="font-title text-title-lg text-charcoal-text">Siap Berangkat</h3>
            <p class="font-body text-body-md text-muted-slate leading-relaxed text-pretty">
              Armada dan pengemudi profesional siap menjemput Anda tepat waktu, lengkap dengan fitur Panic Button &amp; berbagi lokasi GPS.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- 5. FEATURED FLEET DETAIL & WHATSAPP CONSULTATION -->
    <section id="unggulan" class="bg-pure-white py-section-lg">
      <div class="max-w-6xl mx-auto px-page-margin flex flex-col gap-10">

        @if ($featuredBus)
          <!-- Featured Fleet Split Showcase Card -->
          <article data-reveal class="bg-soft-gray rounded-3xl overflow-hidden border border-light-outline-variant shadow-ocean-md grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Photo -->
            <div class="lg:col-span-5 relative min-h-[260px] bg-ocean-deep overflow-hidden group">
              <img
                src="{{ $featuredBus->foto }}"
                alt="{{ $featuredBus->nama_bus }} Nafira Trans"
                data-fallback="true"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
              >
              <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/75 via-transparent to-transparent" aria-hidden="true"></div>
              <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-brand-orange text-charcoal-text font-label text-label-sm shadow-ocean-sm">
                  Armada Unggulan
                </span>
                <span role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-text" aria-hidden="true"></span>
                  {{ $featuredBus->status }}
                </span>
              </div>
              <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-pure-white">
                <span class="font-mono text-label-sm bg-ocean-deep/75 backdrop-blur-md px-3 py-1 rounded-full border border-pure-white/20">
                  {{ $featuredBus->plat_nomor }}
                </span>
                <span class="font-label text-label-sm text-dark-on-surface-variant">
                  {{ $featuredBus->label_kategori }}
                </span>
              </div>
            </div>

            <!-- Right Details -->
            <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col justify-between gap-6">
              <div class="flex flex-col gap-4">
                <div>
                  <span class="font-label text-label-sm text-light-primary uppercase tracking-widest">REKOMENDASI WISATA &amp; INSTANSI</span>
                  <h3 class="mt-1 font-headline text-headline-lg-mobile lg:text-[30px] lg:leading-[38px] text-charcoal-text">
                    {{ $featuredBus->nama_bus }} Nafira Trans
                  </h3>
                </div>

                <p class="font-body text-body-md text-muted-slate leading-relaxed">
                  {{ $featuredBus->deskripsi }} Pilihan kapasitas armada Nafira Trans tersedia mulai 19, 32, 35, 50, hingga 59 kursi sesuai kebutuhan rombongan Anda.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                  @foreach (['AC & Reclining Seat', 'LED TV & Karaoke', 'Charging Port', 'Bagasi Luas'] as $fasilitasItem)
                    <div class="bg-pure-white rounded-xl px-4 py-2.5 border border-light-outline-variant flex items-center gap-2.5 shadow-ocean-sm">
                      <span class="material-symbols-outlined text-title-md text-light-primary" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                      <span class="font-label text-label-sm text-charcoal-text">{{ $fasilitasItem }}</span>
                    </div>
                  @endforeach
                </div>
              </div>

              <div class="pt-5 border-t border-light-outline-variant flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex flex-col">
                  <span class="font-label text-label-sm text-muted-slate">Tarif Sewa Mulai</span>
                  <div class="flex items-baseline gap-1.5">
                    <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $featuredBus->formattedTarif() }}</span>
                    <span class="font-body text-body-md text-muted-slate">/hari</span>
                  </div>
                </div>
                @if (auth()->user()?->isStaff())
                  <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="group inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-charcoal hover:bg-charcoal-elevated text-pure-white shadow-ocean-md transition-all duration-state-change active:scale-[0.98]">
                    <span class="font-label text-label-lg">Buka Dashboard Staf</span>
                    <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                  </a>
                @else
                  <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $featuredBus->id]) }}" class="group inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-light-primary hover:bg-ocean-teal-hover text-pure-white shadow-ocean-md transition-all duration-state-change active:scale-[0.98]">
                    <span class="font-label text-label-lg">Pesan Armada Ini</span>
                    <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                  </a>
                @endif
              </div>
            </div>
          </article>
        @endif

        <!-- WhatsApp Consultation Banner -->
        <div data-reveal class="banner-ambient-glow text-pure-white rounded-3xl p-8 md:p-10 shadow-ocean-lg flex flex-col md:flex-row items-center justify-between gap-6 border border-brand-orange/25">
          <div class="flex flex-col items-center md:items-start text-center md:text-left gap-2 max-w-2xl">
            <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">LAYANAN KONSULTASI RUTE</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-[30px] lg:leading-[38px] text-pure-white text-balance">
              Ingin Konsultasi Rute atau Minta Penawaran Khusus?
            </h2>
            <p class="font-body text-body-md text-dark-on-surface-variant">
              Tim operasional Indramayu kami siap membantu estimasi rute wisata, study tour, dan paket multi-hari.
            </p>
          </div>
          <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="group shrink-0 inline-flex items-center justify-center gap-2.5 bg-whatsapp hover:bg-emerald-text text-pure-white px-7 py-4 rounded-full shadow-ocean-lg transition-all duration-state-change active:scale-[0.98]">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chat</span>
            <span class="font-label text-label-lg">Hubungi Tim Nafira</span>
          </a>
        </div>

      </div>
    </section>

    <!-- 6. FOOTER -->
    <x-footer />

  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      /* Mobile navigation drawer */
      var mobileToggle = document.getElementById('landing-mobile-toggle');
      var mobileMenu = document.getElementById('landing-mobile-menu');
      if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', function () {
          var isHidden = mobileMenu.classList.toggle('hidden');
          mobileToggle.setAttribute('aria-expanded', String(!isHidden));
        });
        document.querySelectorAll('.landing-mobile-link').forEach(function (link) {
          link.addEventListener('click', function () {
            mobileMenu.classList.add('hidden');
            mobileToggle.setAttribute('aria-expanded', 'false');
          });
        });
      }

      /* Hero background auto + manual slider */
      var heroSection = document.querySelector('[data-hero-slider]');
      var heroTrack = document.getElementById('hero-bg-track');
      if (heroSection && heroTrack) {
        var heroSlidesData = @json($heroSlides);
        var heroTotal = heroSlidesData.length;
        var heroIndex = 0;
        var heroIntervalMs = 5000;
        var heroTimer = null;

        var tagEl = document.getElementById('hero-slide-tag');
        var titleEl = document.getElementById('hero-slide-title');
        var subtitleEl = document.getElementById('hero-slide-subtitle');
        var counterEl = document.getElementById('hero-slide-counter');
        var heroDots = heroSection.querySelectorAll('[data-hero-dot]');
        var heroPrevBtns = heroSection.querySelectorAll('[data-hero-prev]');
        var heroNextBtns = heroSection.querySelectorAll('[data-hero-next]');
        var heroControls = heroSection.querySelector('[data-hero-controls]');

        function renderHeroSlide(nextIdx) {
          heroIndex = (nextIdx + heroTotal) % heroTotal;
          var offsetPercent = (heroIndex * 100) / heroTotal;
          heroTrack.style.transform = 'translateX(-' + offsetPercent + '%)';

          var activeSlide = heroSlidesData[heroIndex];
          if (tagEl && activeSlide) tagEl.textContent = activeSlide.tag;
          if (titleEl && activeSlide) titleEl.textContent = activeSlide.title;
          if (subtitleEl && activeSlide) subtitleEl.textContent = activeSlide.subtitle;
          if (counterEl) {
            counterEl.textContent = String(heroIndex + 1).padStart(2, '0') + ' / ' + String(heroTotal).padStart(2, '0');
          }

          heroDots.forEach(function (dot) {
            var isActive = parseInt(dot.getAttribute('data-hero-dot'), 10) === heroIndex;
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
            dot.classList.toggle('w-7', isActive);
            dot.classList.toggle('bg-brand-orange', isActive);
            dot.classList.toggle('w-2.5', !isActive);
            dot.classList.toggle('bg-pure-white/40', !isActive);
          });
        }

        function stopHeroAuto() {
          if (heroTimer) {
            clearInterval(heroTimer);
            heroTimer = null;
          }
        }

        function startHeroAuto() {
          stopHeroAuto();
          heroTimer = setInterval(function () {
            renderHeroSlide(heroIndex + 1);
          }, heroIntervalMs);
        }

        heroPrevBtns.forEach(function (btn) {
          btn.addEventListener('click', function () {
            renderHeroSlide(heroIndex - 1);
            startHeroAuto();
          });
        });

        heroNextBtns.forEach(function (btn) {
          btn.addEventListener('click', function () {
            renderHeroSlide(heroIndex + 1);
            startHeroAuto();
          });
        });

        heroDots.forEach(function (dot) {
          dot.addEventListener('click', function () {
            var idx = parseInt(dot.getAttribute('data-hero-dot'), 10);
            if (!isNaN(idx)) {
              renderHeroSlide(idx);
              startHeroAuto();
            }
          });
        });

        if (heroControls) {
          heroControls.addEventListener('mouseenter', stopHeroAuto);
          heroControls.addEventListener('mouseleave', startHeroAuto);
        }

        /* Touch swipe support on hero section (ignore swipes inside form controls) */
        var touchStartX = 0;
        var touchStartY = 0;
        heroSection.addEventListener('touchstart', function (e) {
          if (e.target.closest('form, input, select, button, a')) return;
          touchStartX = e.changedTouches[0].clientX;
          touchStartY = e.changedTouches[0].clientY;
        }, { passive: true });

        heroSection.addEventListener('touchend', function (e) {
          if (!touchStartX) return;
          var dx = e.changedTouches[0].clientX - touchStartX;
          var dy = e.changedTouches[0].clientY - touchStartY;
          touchStartX = 0;
          touchStartY = 0;
          if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
            renderHeroSlide(dx < 0 ? heroIndex + 1 : heroIndex - 1);
            startHeroAuto();
          }
        }, { passive: true });

        startHeroAuto();
      }

      /* Date range sync */
      var tglBerangkatInput = document.getElementById('tgl-berangkat');
      var tglSelesaiInput = document.getElementById('tgl-selesai');
      if (tglBerangkatInput && tglSelesaiInput) {
        tglBerangkatInput.addEventListener('change', function () {
          if (tglBerangkatInput.value) {
            tglSelesaiInput.min = tglBerangkatInput.value;
            if (!tglSelesaiInput.value || tglSelesaiInput.value < tglBerangkatInput.value) {
              tglSelesaiInput.value = tglBerangkatInput.value;
            }
          }
        });
      }

      /* Interactive fleet filtering */
      var select = document.getElementById('jenis-armada');
      var cards = document.querySelectorAll('.fleet-card');
      var pills = document.querySelectorAll('[data-filter-btn]');
      var feedback = document.getElementById('availability-feedback');
      var form = document.getElementById('availability-form');
      var countLabel = document.getElementById('landing-fleet-count');

      function applyFleetFilter(selected) {
        var visibleCount = 0;
        cards.forEach(function (card) {
          var matches = selected === 'all' || card.getAttribute('data-fleet') === selected;
          card.classList.toggle('hidden', !matches);
          if (matches) visibleCount++;
        });

        if (countLabel) {
          countLabel.textContent = 'Menampilkan ' + visibleCount + ' unit armada';
        }

        pills.forEach(function (btn) {
          var active = btn.getAttribute('data-filter-btn') === selected;
          btn.classList.toggle('bg-charcoal', active);
          btn.classList.toggle('text-pure-white', active);
          btn.classList.toggle('border-charcoal', active);
          btn.classList.toggle('shadow-ocean-sm', active);
          btn.classList.toggle('bg-soft-gray', !active);
          btn.classList.toggle('text-charcoal-text', !active);
          btn.classList.toggle('border-light-outline-variant', !active);
        });

        if (select) {
          select.value = selected;
        }
      }

      pills.forEach(function (btn) {
        btn.addEventListener('click', function () {
          applyFleetFilter(btn.getAttribute('data-filter-btn'));
        });
      });

      if (form && feedback && select) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          var tglBerangkat = tglBerangkatInput ? tglBerangkatInput.value : '';
          var tglSelesai = tglSelesaiInput ? tglSelesaiInput.value : '';
          var selected = select.value;

          applyFleetFilter(selected);
          var bookBaseUrl = @json(route('pelanggan.pemesanan.create'));
          document.querySelectorAll('.fleet-book-link').forEach(function (link) {
            var busId = link.getAttribute('data-bus-id');
            var params = new URLSearchParams();
            if (busId) params.set('bus', busId);
            if (tglBerangkat) params.set('tgl_mulai', tglBerangkat);
            if (tglSelesai) params.set('tgl_selesai', tglSelesai);
            link.href = bookBaseUrl + '?' + params.toString();
          });

          feedback.innerHTML = '<span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Armada tersedia untuk jadwal ' + tglBerangkat + ' s.d. ' + tglSelesai + '. Klik tombol Pesan pada bus pilihan Anda.</span>';
          feedback.classList.remove('hidden');

          var armadaSection = document.getElementById('armada');
          if (armadaSection) {
            armadaSection.scrollIntoView({ behavior: 'smooth' });
          }
        });
      }
    })();
  </script>
@endpush
