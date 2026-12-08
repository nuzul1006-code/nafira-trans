@extends('layouts.nafira')

@section('title', 'Nafira Trans — Sewa Bus Pariwisata Indramayu & Jawa–Bali')

@section('content')
  <div class="min-h-screen flex flex-col">

    <!-- 1. TOP NAVIGATION & HERO SECTION -->
    <section id="beranda" class="relative bg-charcoal hero-ambient-glow text-pure-white pb-24 lg:pb-28">
      <div class="max-w-7xl mx-auto px-page-margin pt-6">

        @if (session('status'))
          <div class="mb-6 rounded-xl bg-emerald-bg text-emerald-text px-5 py-3.5 font-label text-label-lg flex items-center justify-between gap-gutter-md shadow-md">
            <div class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
              <span>{{ session('status') }}</span>
            </div>
          </div>
        @endif

        <!-- Floating Header -->
        <header class="flex flex-col lg:flex-row items-center justify-between gap-gutter-md mb-12 lg:mb-16">
          <a href="{{ route('home') }}" class="shrink-0">
            <x-brand-badge subtitle="BUS PARIWISATA INDONESIA" />
          </a>

          <!-- Vibrant Orange Pill Navigation Bar -->
          <nav aria-label="Navigasi Utama" class="w-full lg:w-auto bg-brand-orange rounded-full px-3 py-2 shadow-xl flex flex-wrap items-center justify-center lg:justify-between gap-gutter-xs lg:gap-gutter-sm">
            <div class="flex flex-wrap items-center justify-center gap-gutter-xs lg:gap-gutter-sm px-2">
              <a href="#beranda" class="font-label text-label-sm text-pure-white bg-charcoal px-3.5 py-2 rounded-full transition-colors duration-state-change">BERANDA</a>
              <a href="#armada" class="font-label text-label-sm text-charcoal hover:bg-pure-white/25 px-3.5 py-2 rounded-full transition-colors duration-state-change">ARMADA</a>
              <a href="#tentang-kami" class="font-label text-label-sm text-charcoal hover:bg-pure-white/25 px-3.5 py-2 rounded-full transition-colors duration-state-change">TENTANG KAMI</a>
              <a href="#cara-pesan" class="font-label text-label-sm text-charcoal hover:bg-pure-white/25 px-3.5 py-2 rounded-full transition-colors duration-state-change">CARA PESAN</a>
              <a href="#kontak" class="font-label text-label-sm text-charcoal hover:bg-pure-white/25 px-3.5 py-2 rounded-full transition-colors duration-state-change">KONTAK</a>
            </div>

            @auth
              <a href="{{ route('pelanggan.dashboard') }}" class="inline-flex items-center justify-center gap-gutter-xs bg-charcoal text-pure-white border border-pure-white/40 hover:bg-charcoal-elevated px-4 py-2 rounded-full transition-colors duration-state-change shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">account_circle</span>
                <span class="font-label text-label-sm uppercase tracking-wide">{{ Str::limit(Auth::user()->name, 16) }}</span>
              </a>
              <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center bg-pure-white text-charcoal-text hover:bg-soft-gray px-4 py-2 rounded-full shadow-sm transition-colors duration-state-change shrink-0 font-label text-label-sm uppercase tracking-wide">
                  Keluar
                </button>
              </form>
            @else
              <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-gutter-xs bg-charcoal text-pure-white border border-pure-white/40 hover:bg-charcoal-elevated px-4 py-2 rounded-full transition-colors duration-state-change shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
                <span class="font-label text-label-sm uppercase tracking-wide">Masuk</span>
              </a>
              <a href="{{ route('register') }}" class="inline-flex items-center justify-center bg-pure-white text-charcoal-text hover:bg-soft-gray px-5 py-2 rounded-full shadow-sm transition-colors duration-state-change shrink-0">
                <span class="font-label text-label-sm uppercase tracking-wide">DAFTAR SEKARANG</span>
              </a>
            @endauth
          </nav>
        </header>

        <!-- Hero Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-xl mb-12">
          <!-- Left Copy -->
          <div class="lg:col-span-7 flex flex-col items-start gap-gutter-lg">
            <span class="inline-flex items-center gap-gutter-xs bg-light-primary text-pure-white px-4 py-1.5 rounded-full">
              <span class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified</span>
              <span class="font-label text-label-sm uppercase tracking-wider">PO NAFIRA TRANS • SEJAK 2020</span>
            </span>

            <h1 class="font-display text-display-xl-mobile lg:text-display-xl text-pure-white uppercase text-balance">
              SEWA BUS PARIWISATA
            </h1>

            <p class="font-body text-body-lg text-dark-on-surface-variant max-w-prose text-pretty">
              Nikmati kemudahan pemesanan 6 unit armada Nafira Trans secara langsung melalui website kami — dengan sistem anti double-booking, pembayaran otomatis Midtrans, dan dukungan perjalanan wisata Jawa–Bali bersama keluarga maupun instansi.
            </p>
          </div>

          <!-- Right Circular Photo Accent -->
          <div class="lg:col-span-5 flex justify-center lg:justify-end">
            <div class="relative p-2 rounded-full bg-charcoal-elevated border-4 border-brand-orange shadow-2xl">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrBvyghuCa9slHrnxm1w2xBuLkBFguIs2PgGb3GHbPCo0D-mEbAliTDSQuRMAFLhUHjNwMr08nZJ0uJ_2k4hvrfEkdVzuB9NL-kn9M625Zn9EAaktgCcGvx4o-4EsGEcEKu2czUZNTBBMKy44tX_z3ukHmb_sut1cmx6YuAITykLlXQhdnceTDJ_wwobvcY_IvbGGiXZH-j16AdOH14M3aJw1t44m-tjKbtIWA1KRFioIYlSfHsQz_lEV3QJnA"
                alt="Bus Pariwisata Modern PO Nafira Trans"
                data-fallback="true"
                class="w-72 h-72 lg:w-80 lg:h-80 object-cover rounded-full"
              >
            </div>
          </div>
        </div>

        <!-- Booking / Availability Search Card -->
        <form id="availability-form" method="GET" action="{{ route('home') }}#armada" class="bg-pure-white text-charcoal-text rounded-xl p-6 shadow-2xl border border-light-outline-variant">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-end">
            <!-- Tanggal Berangkat -->
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-charcoal-text uppercase flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">calendar_today</span>
                <span>TANGGAL BERANGKAT</span>
              </span>
              <input
                type="date"
                id="tgl-berangkat"
                name="tgl_berangkat"
                value="{{ $tglBerangkat }}"
                class="w-full rounded-md border border-light-outline-variant bg-soft-gray px-4 py-3 font-mono text-mono-md text-charcoal-text tabular-nums focus:border-brand-orange focus:ring-brand-orange"
              >
            </label>

            <!-- Tanggal Selesai -->
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-charcoal-text uppercase flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">calendar_today</span>
                <span>TANGGAL SELESAI</span>
              </span>
              <input
                type="date"
                id="tgl-selesai"
                name="tgl_selesai"
                value="{{ $tglSelesai }}"
                class="w-full rounded-md border border-light-outline-variant bg-soft-gray px-4 py-3 font-mono text-mono-md text-charcoal-text tabular-nums focus:border-brand-orange focus:ring-brand-orange"
              >
            </label>

            <!-- Jenis Armada -->
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-charcoal-text uppercase flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">directions_bus</span>
                <span>JENIS ARMADA</span>
              </span>
              <select id="jenis-armada" name="jenis_armada" class="w-full rounded-md border border-light-outline-variant bg-soft-gray px-4 py-3 font-body text-body-md text-charcoal-text focus:border-brand-orange focus:ring-brand-orange">
                <option value="all" @selected($selectedCategory === 'all')>Semua Jenis Bus (6 Unit)</option>
                <option value="big-luxury" @selected($selectedCategory === 'big-luxury')>Big Bus Legrest (32 Kursi)</option>
                <option value="big-exec" @selected($selectedCategory === 'big-exec')>Big Bus Executive (50–59 Kursi)</option>
                <option value="medium" @selected($selectedCategory === 'medium')>Medium Bus (35 Kursi)</option>
                <option value="elf" @selected($selectedCategory === 'elf')>Elf Long (19 Kursi)</option>
              </select>
            </label>

            <!-- Submit CTA -->
            <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm bg-light-primary hover:bg-brand-orange-hover text-pure-white px-6 py-3.5 rounded-full shadow-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange focus-visible:ring-offset-2">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
              <span class="font-label text-label-lg">Cek Ketersediaan</span>
            </button>
          </div>
          <p id="availability-feedback" class="{{ $hasSearchFilter ? '' : 'hidden' }} mt-4 text-body-md text-emerald-text font-label bg-emerald-bg px-4 py-2 rounded-md">
            @if ($hasSearchFilter)
              Menampilkan armada tersedia untuk jadwal {{ $tglBerangkat }} s.d. {{ $tglSelesai }}. Silakan pilih bus di katalog bawah.
            @endif
          </p>
        </form>

      </div>
    </section>

    <!-- Overlapping 4 Highlight Feature Strip -->
    <div class="relative z-10 -mt-14 max-w-7xl w-full mx-auto px-page-margin">
      <div class="bg-brand-orange text-charcoal rounded-2xl shadow-2xl px-6 py-7 lg:px-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg divide-y sm:divide-y-0 lg:divide-x divide-charcoal/15">
          <div class="flex items-center gap-gutter-md lg:pr-4 pt-2 sm:pt-0">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-charcoal text-pure-white shrink-0">
              <span class="material-symbols-outlined text-headline-md text-pure-white" aria-hidden="true">directions_bus</span>
            </span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-charcoal">{{ $buses->count() }} Unit Armada</span>
              <span class="font-body text-body-md text-charcoal">4 Big Bus, Medium &amp; Elf</span>
            </div>
          </div>

          <div class="flex items-center gap-gutter-md lg:px-4 pt-4 sm:pt-0">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-charcoal text-pure-white shrink-0">
              <span class="material-symbols-outlined text-headline-md text-pure-white" aria-hidden="true">qr_code_2</span>
            </span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-charcoal">Midtrans Snap</span>
              <span class="font-body text-body-md text-charcoal">VA, QRIS, E-Wallet Otomatis</span>
            </div>
          </div>

          <div class="flex items-center gap-gutter-md lg:px-4 pt-4 sm:pt-0">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-charcoal text-pure-white shrink-0">
              <span class="material-symbols-outlined text-headline-md text-pure-white" aria-hidden="true">receipt_long</span>
            </span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-charcoal">Invoice PDF Gmail</span>
              <span class="font-body text-body-md text-charcoal">Kirim Otomatis Tanpa Manual</span>
            </div>
          </div>

          <div class="flex items-center gap-gutter-md lg:pl-4 pt-4 sm:pt-0">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-charcoal text-pure-white shrink-0">
              <span class="material-symbols-outlined text-headline-md text-pure-white" aria-hidden="true">gps_fixed</span>
            </span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-charcoal">Panic Button &amp; GPS</span>
              <span class="font-body text-body-md text-charcoal">Pantau &amp; Tanggap Darurat</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. FLEET CATALOG SECTION -->
    <section id="armada" class="bg-pure-white py-section-lg">
      <div class="max-w-7xl mx-auto px-page-margin">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-12">
          <div class="flex flex-col items-start gap-gutter-sm max-w-2xl">
            <span class="font-label text-label-sm text-light-primary uppercase tracking-widest">PILIHAN TERBAIK • 6 UNIT OPERASIONAL</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text text-balance">
              Katalog Bus Nafira Trans
            </h2>
            <p class="font-body text-body-lg text-muted-slate text-pretty">
              Armada terawat berkala, mesin tangguh, fasilitas hiburan lengkap, serta didukung 12 tim &amp; pengemudi berpengalaman.
            </p>
          </div>
          <div class="flex flex-wrap gap-gutter-xs" role="group" aria-label="Filter kategori bus">
            @foreach (['all' => 'Semua', 'big-luxury' => 'Legrest', 'big-exec' => 'Big Bus', 'medium' => 'Medium Bus', 'elf' => 'Elf Long'] as $catKey => $catLabel)
              <button
                type="button"
                data-filter-btn="{{ $catKey }}"
                class="filter-pill px-4 py-2 rounded-full font-label text-label-sm border transition-colors duration-state-change {{ $selectedCategory === $catKey ? 'bg-charcoal text-pure-white border-charcoal' : 'bg-soft-gray text-charcoal-text border-light-outline-variant hover:border-brand-orange' }}"
              >
                {{ $catLabel }}
              </button>
            @endforeach
          </div>
        </div>

        <!-- Fleet Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-stretch">
          @foreach ($buses as $bus)
            @php
              $isHidden = $selectedCategory !== 'all' && $bus->kategori !== $selectedCategory;
              $actionUrl = auth()->check() ? route('pelanggan.dashboard') : route('login');
            @endphp
            <article
              data-fleet="{{ $bus->kategori }}"
              class="fleet-card {{ $isHidden ? 'hidden' : '' }} bg-pure-white rounded-xl border border-light-outline-variant shadow-sm hover:shadow-md transition-shadow duration-surface-enter overflow-hidden flex flex-col justify-between h-full"
            >
              <div>
                <div class="relative">
                  <img
                    src="{{ $bus->foto }}"
                    alt="{{ $bus->nama_bus }} Nafira Trans ({{ $bus->plat_nomor }})"
                    data-fallback="true"
                    class="w-full h-64 object-cover"
                  >
                  <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-charcoal/85 text-pure-white font-mono text-label-sm">
                    {{ $bus->plat_nomor }}
                  </span>
                </div>
                <div class="p-6 flex flex-col gap-gutter-md">
                  <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-light-primary text-pure-white">
                      <span class="font-label text-label-sm">{{ $bus->label_kategori }}</span>
                    </span>
                    <span role="status" class="inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }}">
                      <span class="w-2 h-2 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-text' : 'bg-status-amber-text' }}" aria-hidden="true"></span>
                      <span class="font-label text-label-sm">{{ $bus->status }}</span>
                    </span>
                  </div>

                  <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-muted-slate">Kapasitas Maksimal</span>
                    <p class="font-title text-title-lg text-charcoal-text tabular-nums">{{ $bus->label_kapasitas }}</p>
                  </div>

                  <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-headline text-headline-md text-charcoal-text">{{ $bus->nama_bus }}</h3>
                    <p class="font-body text-body-md text-muted-slate">{{ $bus->deskripsi }}</p>
                    @if ($bus->fasilitas)
                      <p class="font-body text-label-sm text-muted-slate mt-1">
                        <strong class="text-charcoal-text">Fasilitas:</strong> {{ $bus->fasilitas }}
                      </p>
                    @endif
                  </div>
                </div>
              </div>

              <footer class="px-6 pb-6 pt-4 flex flex-wrap items-center justify-between gap-gutter-sm border-t border-light-outline-variant/60 mt-2">
                <span class="font-title text-title-md text-charcoal-text tabular-nums">
                  {{ $bus->formattedTarif() }} <span class="font-body text-body-md text-muted-slate">/hari</span>
                </span>
                <a href="{{ $actionUrl }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white transition-colors duration-state-change">
                  <span class="font-label text-label-lg">Pesan Sekarang</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
              </footer>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- 3. ABOUT US SECTION -->
    <section id="tentang-kami" class="bg-soft-gray py-section-lg">
      <div class="max-w-7xl mx-auto px-page-margin">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-xl">

          <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
            <div class="flex items-center gap-gutter-md">
              <span class="inline-flex items-center px-5 py-2 rounded-full bg-charcoal text-pure-white">
                <span class="font-title text-title-md">Tentang Kami</span>
              </span>
              <span class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-pure-white border border-light-outline-variant shadow-sm font-label text-label-sm text-charcoal-text">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">location_on</span>
                <span>Indramayu, Jawa Barat</span>
              </span>
            </div>

            <!-- Collage -->
            <div class="relative pb-12 pr-6">
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrBCKa8rq-XXeua3QeLp-he4I73vlRWkpETGpyQMdd4axpzUJF3Y8YaJEQCVqnm7N0Pz_aZ8zRHm-Xl7XL5NUqjJmQ8NV_RsvwBjapKXGSuEekuHBOaxsb40fP0mvbBh_H06sLx54AuFqnZCeh3K3htYudkPLlh5PaJ3jxgPC_hYww8s9NsiHAUAMrn0UMQW7lros5K4SAtAO2ThmphY4iZqt9UOnvKDXbpRF4QjO0ABRNQ3zdO5MZLK0ALtVg"
                alt="Interior kabin mewah bus pariwisata Nafira Trans"
                data-fallback="true"
                class="w-11/12 h-80 object-cover rounded-2xl shadow-lg border-4 border-pure-white"
              >
              <img
                src="https://lh3.googleusercontent.com/aida/ALJJyrAFJBGsnYt49soZcJOEjeVAMoamtBgPK7qlhfHHzBYlYvwu1WsQF0tbfgdhOGv7_tPA5gvEBDudClclJRwOFTunFicuDqG7HGTReKb28LaJ-oP6YeGeOnKass_ai11gJ3EuuO2XR6vrEwdSbp1j5a3ZUfiIoDIimCdPT1w3GlODcVUx9PHH0NskSMav-3yoL6avpwrDjXhq3_aQien8lf4-Yqjv-Q78FFlsttdkigEmCT7e0HMSxlkp4BIP"
                alt="Pengemudi profesional Nafira Trans"
                data-fallback="true"
                class="w-56 h-56 object-cover rounded-2xl shadow-2xl border-4 border-pure-white absolute bottom-0 right-0"
              >
            </div>
          </div>

          <div class="lg:col-span-6 flex flex-col items-start gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-primary uppercase tracking-widest">PROFIL &amp; KEUNGGULAN</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text text-balance">
                Mengenal Lebih Dekat Nafira Trans
              </h2>
            </div>

            <p class="font-body text-body-lg text-muted-slate text-pretty">
              Berdiri sejak tahun 2020 dan berlokasi di Jl. Raya Ibu Tin, Pekandangan, Kec. Indramayu, Kab. Indramayu, Jawa Barat 45255, PO Nafira Trans hadir sebagai penyedia jasa sewa bus pariwisata terpercaya dengan 6 unit armada modern (4 Big Bus, 1 Medium Bus, dan 1 Elf Long) serta 12 tim operasional &amp; pengemudi berpengalaman.
            </p>

            <!-- Stat Cards -->
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="bg-pure-white rounded-xl p-5 border border-light-outline-variant shadow-sm flex items-center gap-gutter-md">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-light-secondary-container text-light-primary shrink-0">
                  <span class="material-symbols-outlined text-headline-md" aria-hidden="true">directions_bus</span>
                </span>
                <div class="flex flex-col">
                  <span class="font-title text-title-lg text-charcoal-text tabular-nums">6 Unit Armada</span>
                  <span class="font-body text-body-md text-muted-slate">4 Big Bus, Medium &amp; Elf</span>
                </div>
              </div>

              <div class="bg-pure-white rounded-xl p-5 border border-light-outline-variant shadow-sm flex items-center gap-gutter-md">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-light-secondary-container text-light-primary shrink-0">
                  <span class="material-symbols-outlined text-headline-md" aria-hidden="true">groups</span>
                </span>
                <div class="flex flex-col">
                  <span class="font-title text-title-lg text-charcoal-text tabular-nums">Sejak 2020</span>
                  <span class="font-body text-body-md text-muted-slate">12 Tim &amp; Pengemudi Andal</span>
                </div>
              </div>
            </div>

            <a href="https://wa.me/6287842877707" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-sm px-7 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white shadow-md transition-colors duration-state-change">
              <span class="font-label text-label-lg">Hubungi Kami (0878-4287-7707)</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
          </div>

        </div>
      </div>
    </section>

    <!-- 4. 3-STEP BOOKING PROCESS -->
    <section id="cara-pesan" class="bg-brand-orange py-section-lg">
      <div class="max-w-7xl mx-auto px-page-margin">
        <div class="text-center mb-12">
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-pure-white text-balance">
            Cara Pemesanan 3 Langkah
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
          <article class="bg-pure-white rounded-xl p-8 shadow-xl flex flex-col items-center text-center gap-gutter-md h-full relative">
            <div class="w-full flex items-center justify-between">
              <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-primary text-pure-white font-label text-label-lg">1.</span>
            </div>
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-light-secondary-container text-light-primary">
              <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">event_available</span>
            </span>
            <h3 class="font-title text-title-lg text-charcoal-text">1. Pilih Armada &amp; Tanggal</h3>
            <p class="font-body text-body-md text-muted-slate text-pretty">
              Tentukan jenis armada yang sesuai kebutuhan dan pilih jadwal keberangkatan bebas bentrok (anti double-booking).
            </p>
          </article>

          <article class="bg-pure-white rounded-xl p-8 shadow-xl flex flex-col items-center text-center gap-gutter-md h-full relative">
            <div class="w-full flex items-center justify-between">
              <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-primary text-pure-white font-label text-label-lg">2.</span>
            </div>
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-light-secondary-container text-light-primary">
              <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">credit_card</span>
            </span>
            <h3 class="font-title text-title-lg text-charcoal-text">2. Pembayaran Transparan</h3>
            <p class="font-body text-body-md text-muted-slate text-pretty">
              Bayar aman via Midtrans (VA, QRIS, E-Wallet) dan dapatkan E-Invoice PDF otomatis langsung ke Gmail Anda.
            </p>
          </article>

          <article class="bg-pure-white rounded-xl p-8 shadow-xl flex flex-col items-center text-center gap-gutter-md h-full relative">
            <div class="w-full flex items-center justify-between">
              <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-primary text-pure-white font-label text-label-lg">3.</span>
            </div>
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-light-secondary-container text-light-primary">
              <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">local_shipping</span>
            </span>
            <h3 class="font-title text-title-lg text-charcoal-text">3. Siap Berangkat</h3>
            <p class="font-body text-body-md text-muted-slate text-pretty">
              Armada dan pengemudi profesional siap menjemput Anda tepat waktu, lengkap dengan fitur Panic Button &amp; berbagi lokasi GPS.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- 5. WHATSAPP CONSULTATION BANNER & FEATURED FLEET DETAIL -->
    <section id="unggulan" class="bg-pure-white py-section-lg">
      <div class="max-w-5xl mx-auto px-page-margin flex flex-col gap-gutter-xl">

        <!-- WhatsApp Consultation Banner -->
        <div class="bg-charcoal banner-ambient-glow text-pure-white rounded-2xl p-8 md:p-10 shadow-xl flex flex-col items-center text-center gap-gutter-lg border border-dark-outline-variant">
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-pure-white max-w-2xl text-balance">
            Ingin Konsultasi Rute atau Minta Penawaran Khusus?
          </h2>
          <a href="https://wa.me/6287842877707" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm bg-whatsapp hover:bg-emerald-text text-pure-white px-7 py-3.5 rounded-full shadow-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chat</span>
            <span class="font-label text-label-lg">Hubungi Tim Nafira (WhatsApp)</span>
          </a>
        </div>

        @if ($featuredBus)
          <!-- Featured Fleet Showcase Card -->
          <article class="bg-soft-gray rounded-2xl p-8 md:p-10 border border-light-outline-variant shadow-sm flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
              <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-light-primary text-pure-white">
                <span class="font-label text-label-sm">{{ $featuredBus->label_kategori }}</span>
              </span>
              <span role="status" class="inline-flex items-center gap-gutter-xs px-4 py-1.5 rounded-full bg-emerald-bg text-emerald-text">
                <span class="w-2 h-2 rounded-full bg-emerald-text" aria-hidden="true"></span>
                <span class="font-label text-label-sm">{{ $featuredBus->status }}</span>
              </span>
            </div>

            <div class="text-center">
              <h3 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text">
                {{ $featuredBus->nama_bus }} Nafira Trans
              </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg pt-2">
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-muted-slate uppercase">Kapasitas Pilihan</span>
                <p class="font-headline text-headline-md text-charcoal-text tabular-nums">19 / 32 / 35 / 50 / 59 Kursi</p>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <h4 class="font-title text-title-lg text-charcoal-text">Big Bus Pariwisata Unggulan</h4>
                <p class="font-body text-body-md text-muted-slate">{{ $featuredBus->deskripsi }}</p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              @foreach (['AC & Reclining Seat', 'LED TV & Karaoke', 'Charging Port', 'Bagasi Luas'] as $fasilitasItem)
                <div class="bg-pure-white rounded-full px-5 py-3 border border-light-outline-variant flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-md text-light-primary" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                  <span class="font-label text-label-lg text-charcoal-text">{{ $fasilitasItem }}</span>
                </div>
              @endforeach
            </div>

            <div class="pt-6 border-t border-light-outline-variant flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md">
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-muted-slate">Tarif Sewa Mulai</span>
                <div class="flex items-baseline gap-gutter-xs">
                  <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $featuredBus->formattedTarif() }}</span>
                  <span class="font-body text-body-md text-muted-slate">/hari</span>
                </div>
              </div>
              <a href="{{ auth()->check() ? route('pelanggan.dashboard') : route('register') }}" class="inline-flex items-center justify-center gap-gutter-xs px-8 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white shadow-md transition-colors duration-state-change">
                <span class="font-label text-label-lg">{{ auth()->check() ? 'Buka Portal Pelanggan' : 'Daftar & Pesan Sekarang' }}</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </article>
        @endif

      </div>
    </section>

    <!-- 6. FOOTER -->
    <footer id="kontak" class="bg-charcoal text-pure-white pt-16 pb-8 mt-auto">
      <div class="max-w-7xl mx-auto px-page-margin">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-xl pb-12 border-b border-dark-outline-variant">

          <!-- Left Column: Brand Summary & White Logo Badge -->
          <div class="flex flex-col items-start gap-gutter-md">
            <x-brand-badge subtitle="SEJAK 2020 • INDRAMAYU" size="sm" />
            <p class="font-body text-body-md text-dark-on-surface-variant max-w-xs text-pretty">
              Jl. Raya Ibu Tin, Pekandangan, Kec. Indramayu, Kabupaten Indramayu, Jawa Barat 45255.
            </p>
            <p class="font-mono text-body-md text-dark-primary">
              WhatsApp: 0878-4287-7707
            </p>
          </div>

          <!-- Center Column: Quick Links -->
          <div class="flex flex-col gap-gutter-md">
            <h3 class="font-title text-title-md text-brand-orange">Navigasi Cepat</h3>
            <ul class="flex flex-col gap-gutter-sm">
              <li><a href="#beranda" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Beranda</a></li>
              <li><a href="#armada" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Katalog Armada (6 Unit)</a></li>
              <li><a href="#tentang-kami" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Tentang Nafira Trans</a></li>
              <li><a href="#cara-pesan" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Cara Pemesanan</a></li>
              @guest
                <li><a href="{{ route('login') }}" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Masuk Pelanggan</a></li>
                <li><a href="{{ route('register') }}" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Daftar Akun Baru</a></li>
              @endguest
            </ul>
          </div>

          <!-- Right Column: Operational Info -->
          <div class="flex flex-col gap-gutter-md">
            <h3 class="font-title text-title-md text-brand-orange">Layanan &amp; Akses</h3>
            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
              Pemesanan online 24/7 untuk wisata keluarga, study tour sekolah/kampus, gathering instansi, serta rute Jawa &amp; Bali.
            </p>
            <div class="flex flex-wrap gap-gutter-sm">
              <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-charcoal-elevated border border-dark-outline-variant text-pure-white hover:bg-brand-orange hover:border-brand-orange transition-colors duration-state-change font-label text-label-sm">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                <span>Portal Pelanggan</span>
              </a>
              <a href="https://wa.me/6287842877707" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-whatsapp text-pure-white hover:bg-emerald-text transition-colors duration-state-change font-label text-label-sm">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                <span>Chat WhatsApp</span>
              </a>
            </div>
          </div>

        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-dark-on-surface-variant">
          <p class="font-body text-body-md">© {{ date('Y') }} PO Nafira Trans. Seluruh hak cipta dilindungi.</p>
          <p class="font-body text-body-md">Sistem Informasi Pemesanan &amp; Penjadwalan Bus Pariwisata</p>
        </div>
      </div>
    </footer>

  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var select = document.getElementById('jenis-armada');
      var cards = document.querySelectorAll('.fleet-card');
      var pills = document.querySelectorAll('[data-filter-btn]');
      var feedback = document.getElementById('availability-feedback');
      var form = document.getElementById('availability-form');

      function applyFleetFilter(selected) {
        cards.forEach(function (card) {
          var matches = selected === 'all' || card.getAttribute('data-fleet') === selected;
          card.classList.toggle('hidden', !matches);
        });

        pills.forEach(function (btn) {
          var active = btn.getAttribute('data-filter-btn') === selected;
          btn.classList.toggle('bg-charcoal', active);
          btn.classList.toggle('text-pure-white', active);
          btn.classList.toggle('border-charcoal', active);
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
          var tglBerangkat = document.getElementById('tgl-berangkat').value;
          var tglSelesai = document.getElementById('tgl-selesai').value;
          var selected = select.value;

          applyFleetFilter(selected);
          feedback.textContent = 'Armada tersedia untuk jadwal ' + tglBerangkat + ' s.d. ' + tglSelesai + '. Silakan pilih bus di katalog bawah.';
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
