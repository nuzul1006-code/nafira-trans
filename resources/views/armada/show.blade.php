@extends('layouts.nafira')

@section('title', $bus->nama_bus . ' — Detail Armada Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="armada" />

    <!-- BESPOKE BLURRED UNIT PHOTO HERO HEADER -->
    <section class="relative bg-ocean-deep text-pure-white pt-8 pb-20 overflow-hidden">
      <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <img
          src="{{ $bus->foto }}"
          alt=""
          data-fallback="true"
          class="w-full h-full object-cover object-center scale-105 blur-[3px] opacity-35"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-ocean-deep/95 via-charcoal/85 to-ocean-deep/65"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/95 via-transparent to-ocean-deep/60"></div>
        <div class="absolute inset-0 hero-grid-pattern opacity-45"></div>
      </div>
      <div class="relative z-10 max-w-7xl mx-auto px-page-margin">

        <!-- Breadcrumb & Back Action -->
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
          <nav aria-label="Breadcrumb" class="hero-breadcrumb">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">home</span>
              <span>Beranda</span>
            </a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
            <a href="{{ route('armada.index') }}" class="text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">Katalog Armada</a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
            <span class="text-pure-white font-semibold">{{ $bus->nama_bus }}</span>
          </nav>

          <a href="{{ route('armada.index') }}" class="group hero-cta-pill focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
            <span class="hero-cta-icon">
              <span class="material-symbols-outlined text-[18px] transition-transform duration-state-change group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
            </span>
            <span>Kembali ke Katalog</span>
          </a>
        </div>

        <!-- Unit Title & Key Badges -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
          <div class="flex flex-col items-start gap-2.5 max-w-3xl">
            <div class="flex flex-wrap items-center gap-2">
              <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-brand-orange text-charcoal-text font-label text-label-sm shadow-sky-glow">
                {{ $bus->label_kategori }}
              </span>
              <span class="inline-flex items-center px-3 py-1 rounded-full bg-pure-white/10 border border-pure-white/20 text-pure-white font-mono text-label-sm">
                {{ $bus->plat_nomor }}
              </span>
              <span role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">
                <span class="w-1.5 h-1.5 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-text' : 'bg-status-amber-text' }}" aria-hidden="true"></span>
                <span>{{ $bus->status }}</span>
              </span>
            </div>

            <h1 class="font-headline text-headline-lg-mobile sm:text-[34px] sm:leading-[42px] lg:text-[42px] lg:leading-[48px] text-pure-white text-balance">
              {{ $bus->nama_bus }}
            </h1>
            <p class="font-body text-body-lg text-dark-on-surface-variant/95 max-w-2xl text-pretty">
              {{ $bus->deskripsi }}
            </p>
          </div>
        </div>
      </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10">
      <!-- Main Detail Grid -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        <!-- Left: Gallery, Specs & Service Scope (7 cols) -->
        <div class="lg:col-span-7 flex flex-col gap-6">

          <!-- Interactive Photo Gallery -->
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-3 sm:p-4 flex flex-col gap-3">
            <div class="relative overflow-hidden rounded-xl aspect-[16/10] bg-ocean-deep group">
              <img
                id="main-bus-photo"
                src="{{ $gallery[0] ?? $bus->foto }}"
                alt="{{ $bus->nama_bus }} ({{ $bus->plat_nomor }})"
                data-fallback="true"
                class="w-full h-full object-cover transition-opacity duration-300"
              >
              <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-ocean-deep/65 to-transparent pointer-events-none" aria-hidden="true"></div>

              @if (count($gallery) > 1)
                <button
                  id="gallery-prev"
                  type="button"
                  aria-label="Foto sebelumnya"
                  class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-ocean-deep/75 hover:bg-ocean-deep text-pure-white border border-pure-white/25 backdrop-blur-md inline-flex items-center justify-center transition-all duration-state-change active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
                >
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
                </button>
                <button
                  id="gallery-next"
                  type="button"
                  aria-label="Foto berikutnya"
                  class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-ocean-deep/75 hover:bg-ocean-deep text-pure-white border border-pure-white/25 backdrop-blur-md inline-flex items-center justify-center transition-all duration-state-change active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
                >
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
                </button>
                <span id="gallery-counter" class="absolute bottom-3 right-3 px-3 py-1 rounded-full bg-ocean-deep/80 backdrop-blur-md border border-pure-white/20 text-pure-white font-mono text-label-sm tabular-nums">
                  1 / {{ count($gallery) }}
                </span>
              @endif
            </div>

            @if (count($gallery) > 1)
              <div class="grid grid-cols-4 gap-2.5">
                @foreach ($gallery as $index => $photoUrl)
                  <button
                    type="button"
                    data-img="{{ $photoUrl }}"
                    data-index="{{ $index }}"
                    aria-label="Lihat foto {{ $bus->nama_bus }} #{{ $index + 1 }}"
                    aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                    class="gallery-thumb relative rounded-xl overflow-hidden aspect-[16/10] transition-all duration-state-change cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $index === 0 ? 'ring-2 ring-light-primary opacity-100' : 'ring-1 ring-light-outline-variant opacity-75 hover:opacity-100' }}"
                  >
                    <img src="{{ $photoUrl }}" alt="Galeri {{ $bus->nama_bus }} #{{ $index + 1 }}" data-fallback="true" loading="lazy" class="w-full h-full object-cover">
                  </button>
                @endforeach
              </div>
            @endif
          </div>

          <!-- Technical Specs Tiles -->
          <article data-reveal class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 flex flex-col gap-5">
            <div class="flex items-center justify-between gap-2">
              <div>
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">SPESIFIKASI UNIT</span>
                <h2 class="font-headline text-headline-md text-charcoal-text">Spesifikasi Teknis</h2>
              </div>
              <span class="font-mono text-label-sm px-3 py-1 rounded-full bg-soft-gray border border-light-outline-variant text-charcoal-text">
                {{ $bus->plat_nomor }}
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
              <div class="rounded-xl bg-soft-gray border border-light-outline-variant/80 p-4 flex items-center gap-3.5">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-ice-tint text-light-primary shrink-0">
                  <span class="material-symbols-outlined text-headline-md" aria-hidden="true">airline_seat_recline_extra</span>
                </span>
                <div>
                  <span class="block font-label text-[11px] uppercase tracking-wider text-muted-slate">Kapasitas Penumpang</span>
                  <span class="font-title text-title-md text-charcoal-text tabular-nums">{{ $bus->label_kapasitas }}</span>
                </div>
              </div>

              <div class="rounded-xl bg-soft-gray border border-light-outline-variant/80 p-4 flex items-center gap-3.5">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-ice-tint text-light-primary shrink-0">
                  <span class="material-symbols-outlined text-headline-md" aria-hidden="true">precision_manufacturing</span>
                </span>
                <div>
                  <span class="block font-label text-[11px] uppercase tracking-wider text-muted-slate">Sasis &amp; Mesin</span>
                  <span class="font-title text-title-md text-charcoal-text">{{ $bus->sasis ?? 'Standar Pariwisata' }}</span>
                </div>
              </div>

              <div class="rounded-xl bg-soft-gray border border-light-outline-variant/80 p-4 flex items-center gap-3.5">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-ice-tint text-light-primary shrink-0">
                  <span class="material-symbols-outlined text-headline-md" aria-hidden="true">verified</span>
                </span>
                <div>
                  <span class="block font-label text-[11px] uppercase tracking-wider text-muted-slate">Tahun Rilis / Perawatan</span>
                  <span class="font-title text-title-md text-charcoal-text tabular-nums">{{ $bus->tahun_rilis ?? 'Terawat Berkala' }}</span>
                </div>
              </div>

              <div class="rounded-xl bg-soft-gray border border-light-outline-variant/80 p-4 flex items-center gap-3.5">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-ice-tint text-light-primary shrink-0">
                  <span class="material-symbols-outlined text-headline-md" aria-hidden="true">event_seat</span>
                </span>
                <div>
                  <span class="block font-label text-[11px] uppercase tracking-wider text-muted-slate">Konfigurasi Kursi</span>
                  <span class="font-title text-title-md text-charcoal-text">{{ $bus->konfigurasi_kursi ?? 'Reclining Seat' }}</span>
                </div>
              </div>
            </div>
          </article>

          <!-- Ketentuan & Cakupan Layanan -->
          <article data-reveal class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 flex flex-col gap-5">
            <div>
              <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">TRANSPARANSI LAYANAN</span>
              <h2 class="font-headline text-headline-md text-charcoal-text">Ketentuan &amp; Cakupan Layanan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="rounded-2xl bg-emerald-bg/65 border border-emerald-text/15 p-5 flex flex-col gap-3">
                <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-emerald-text uppercase tracking-wider">
                  <span class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                  <span>Sudah Termasuk</span>
                </span>
                <ul class="font-body text-body-md text-charcoal-text flex flex-col gap-2.5">
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-title-md text-emerald-text mt-0.5 shrink-0" aria-hidden="true">check</span>
                    <span>BBM rute wisata Indramayu &amp; Jawa–Bali</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-title-md text-emerald-text mt-0.5 shrink-0" aria-hidden="true">check</span>
                    <span>1 Pengemudi + Co-Driver resmi PO Nafira Trans</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-title-md text-emerald-text mt-0.5 shrink-0" aria-hidden="true">check</span>
                    <span>Perlindungan perjalanan &amp; fitur Panic Button GPS</span>
                  </li>
                </ul>
              </div>

              <div class="rounded-2xl bg-soft-gray border border-light-outline-variant p-5 flex flex-col gap-3">
                <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-muted-slate uppercase tracking-wider">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>
                  <span>Belum Termasuk</span>
                </span>
                <ul class="font-body text-body-md text-muted-slate flex flex-col gap-2.5">
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-title-md mt-0.5 shrink-0" aria-hidden="true">remove</span>
                    <span>Tarif tol, parkir objek wisata &amp; penyeberangan</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-title-md mt-0.5 shrink-0" aria-hidden="true">remove</span>
                    <span>Uang makan &amp; penginapan kru (perjalanan luar kota)</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-title-md mt-0.5 shrink-0" aria-hidden="true">remove</span>
                    <span>Tiket masuk destinasi wisata</span>
                  </li>
                </ul>
              </div>
            </div>
          </article>
        </div>

        <!-- Right: Sticky Booking & Facilities Sidebar (5 cols) -->
        <aside class="lg:col-span-5 lg:sticky lg:top-24 flex flex-col gap-5">
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md overflow-hidden">

            <!-- Ocean Navy Tariff Header -->
            <div class="banner-ambient-glow text-pure-white p-6 flex items-center justify-between gap-4">
              <div class="flex flex-col gap-0.5">
                <span class="font-label text-label-sm text-brand-orange uppercase tracking-wider">Tarif Sewa Harian</span>
                <div class="flex items-baseline gap-1.5">
                  <span class="font-headline text-[30px] leading-tight text-pure-white tabular-nums">{{ $bus->formattedTarif() }}</span>
                  <span class="font-body text-body-md text-dark-on-surface-variant">/hari</span>
                </div>
              </div>
              <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-pure-white/10 border border-brand-orange/30 text-brand-orange shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">directions_bus</span>
              </span>
            </div>

            <div class="p-6 flex flex-col gap-5">
              <!-- Facility Chips -->
              @if ($bus->facilityList() !== [])
                <div class="flex flex-col gap-3">
                  <h2 class="font-title text-title-md text-charcoal-text">Fasilitas Kabin</h2>
                  <div class="flex flex-wrap gap-2">
                    @foreach ($bus->facilityList() as $facility)
                      <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-soft-gray border border-light-outline-variant/80 text-charcoal-text font-label text-label-sm">
                        <span class="material-symbols-outlined text-title-md text-light-primary" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                        <span>{{ $facility }}</span>
                      </span>
                    @endforeach
                  </div>
                </div>
              @endif

              <!-- Monthly Schedule Notice -->
              <div class="rounded-2xl bg-ice-tint border border-brand-orange/30 text-ocean-navy px-4 py-3.5 flex items-start gap-3">
                <span class="material-symbols-outlined text-title-lg text-light-primary mt-0.5 shrink-0" aria-hidden="true">event_note</span>
                <p class="font-body text-body-md leading-relaxed">
                  Bulan ini terdapat <strong class="font-label tabular-nums">{{ $upcomingBookedCount }} hari terjadwal</strong> untuk unit <span class="font-mono font-semibold">{{ $bus->plat_nomor }}</span>. Cek kalender untuk memilih tanggal kosong.
                </p>
              </div>

              <!-- Primary & Secondary Actions -->
              <div class="flex flex-col gap-2.5 pt-1">
                @if (auth()->user()?->isStaff())
                  <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-lg shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                    <span>Buka Dashboard Staf</span>
                  </a>
                @elseif ($bus->isTersedia())
                  <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $bus->id]) }}" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg shadow-ocean-md transition-all duration-state-change active:scale-[0.98]">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_available</span>
                    <span>Pesan Armada Ini</span>
                    <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                  </a>
                @else
                  <span class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-soft-gray border border-light-outline-variant text-muted-slate font-label text-label-lg cursor-not-allowed">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">block</span>
                    <span>Unit Sedang Tidak Tersedia</span>
                  </span>
                @endif

                <a href="{{ route('kalender.index', ['bus' => $bus->id]) }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-light-outline-variant bg-pure-white hover:border-light-primary hover:bg-soft-gray text-charcoal-text font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">calendar_month</span>
                  <span>Cek Kalender Ketersediaan</span>
                </a>
              </div>

              <!-- Quick WhatsApp Help -->
              <div class="pt-4 border-t border-light-outline-variant/70 flex items-center justify-between gap-3">
                <span class="font-body text-body-md text-muted-slate">Butuh penawaran rute khusus?</span>
                <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-label text-label-sm text-whatsapp hover:text-emerald-text transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                  <span>Chat WhatsApp</span>
                </a>
              </div>
            </div>
          </div>
        </aside>

      </section>
    </main>

    <x-footer />
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var mainPhoto = document.getElementById('main-bus-photo');
      var thumbs = Array.prototype.slice.call(document.querySelectorAll('.gallery-thumb'));
      var prevBtn = document.getElementById('gallery-prev');
      var nextBtn = document.getElementById('gallery-next');
      var counter = document.getElementById('gallery-counter');

      if (!mainPhoto || !thumbs.length) return;

      var activeIndex = 0;

      function setActivePhoto(idx) {
        activeIndex = (idx + thumbs.length) % thumbs.length;
        var activeBtn = thumbs[activeIndex];
        mainPhoto.style.opacity = '0.45';
        window.setTimeout(function () {
          mainPhoto.src = activeBtn.dataset.img;
          mainPhoto.style.opacity = '1';
        }, 90);

        thumbs.forEach(function (t, i) {
          var isCurrent = i === activeIndex;
          t.setAttribute('aria-pressed', String(isCurrent));
          t.classList.toggle('ring-2', isCurrent);
          t.classList.toggle('ring-light-primary', isCurrent);
          t.classList.toggle('opacity-100', isCurrent);
          t.classList.toggle('ring-1', !isCurrent);
          t.classList.toggle('ring-light-outline-variant', !isCurrent);
          t.classList.toggle('opacity-75', !isCurrent);
        });

        if (counter) {
          counter.textContent = (activeIndex + 1) + ' / ' + thumbs.length;
        }
      }

      thumbs.forEach(function (btn, idx) {
        btn.addEventListener('click', function () {
          setActivePhoto(idx);
        });
      });

      if (prevBtn) {
        prevBtn.addEventListener('click', function () {
          setActivePhoto(activeIndex - 1);
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', function () {
          setActivePhoto(activeIndex + 1);
        });
      }
    })();
  </script>
@endpush
