@extends('layouts.nafira')

@section('title', $bus->nama_bus . ' — Detail Armada Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="armada" />

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-xl">

      <!-- Breadcrumb -->
      <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <a href="{{ route('armada.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-black hover:bg-neutral-800 text-pure-white shadow-sm hover:shadow-md transition-all duration-state-change group">
          <span class="w-7 h-7 rounded-full bg-pure-white/15 group-hover:bg-pure-white/25 text-pure-white flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
          </span>
          <span class="font-label text-label-sm">Kembali ke Katalog Armada</span>
        </a>
        <span class="font-label text-label-sm text-muted-slate uppercase tracking-wider">Detail Spesifikasi Armada</span>
      </div>

      <!-- Main Detail Grid -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

        <!-- Left: Gallery (7 cols) -->
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
            <img id="main-bus-photo" src="{{ $gallery[0] ?? $bus->foto }}" alt="{{ $bus->nama_bus }} ({{ $bus->plat_nomor }})" data-fallback="true" class="w-full h-80 md:h-96 object-cover">
          </div>

          @if (count($gallery) > 1)
            <div class="grid grid-cols-4 gap-gutter-sm">
              @foreach ($gallery as $index => $photoUrl)
                <button type="button" data-img="{{ $photoUrl }}" class="gallery-thumb rounded-xl overflow-hidden {{ $index === 0 ? 'border-2 border-light-primary' : 'border border-light-outline-variant' }} focus-visible:ring-2 focus-visible:ring-light-primary">
                  <img src="{{ $photoUrl }}" alt="Galeri {{ $bus->nama_bus }} #{{ $index + 1 }}" data-fallback="true" class="w-full h-20 object-cover">
                </button>
              @endforeach
            </div>
          @endif

          <!-- Ketentuan Sewa Card -->
          <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
            <h2 class="font-title text-title-lg text-charcoal-text">Ketentuan &amp; Cakupan Layanan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="bg-soft-gray rounded-xl p-4 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-emerald-text">Sudah Termasuk</span>
                <ul class="font-body text-body-md text-charcoal-text flex flex-col gap-1.5">
                  <li class="flex items-center gap-gutter-xs"><span class="material-symbols-outlined text-title-md text-emerald-text" aria-hidden="true">check_circle</span>BBM rute wisata Indramayu &amp; Jawa–Bali</li>
                  <li class="flex items-center gap-gutter-xs"><span class="material-symbols-outlined text-title-md text-emerald-text" aria-hidden="true">check_circle</span>1 Pengemudi + Co-Driver resmi PO Nafira Trans</li>
                  <li class="flex items-center gap-gutter-xs"><span class="material-symbols-outlined text-title-md text-emerald-text" aria-hidden="true">check_circle</span>Perlindungan perjalanan &amp; fitur Panic Button GPS</li>
                </ul>
              </div>
              <div class="bg-soft-gray rounded-xl p-4 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-muted-slate">Belum Termasuk</span>
                <ul class="font-body text-body-md text-muted-slate flex flex-col gap-1.5">
                  <li class="flex items-center gap-gutter-xs"><span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>Tarif tol, parkir objek wisata &amp; penyeberangan</li>
                  <li class="flex items-center gap-gutter-xs"><span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>Uang makan &amp; penginapan kru (luar kota)</li>
                  <li class="flex items-center gap-gutter-xs"><span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>Tiket masuk destinasi wisata</li>
                </ul>
              </div>
            </div>
          </article>
        </div>

        <!-- Right: Specs, Facilities & CTA (5 cols) -->
        <aside class="lg:col-span-5 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="px-3 py-1 rounded-full bg-light-primary text-pure-white font-label text-label-sm">{{ $bus->label_kategori }}</span>
              <span class="inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">
                <span class="w-2 h-2 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-text' : 'bg-status-amber-text' }}" aria-hidden="true"></span>
                <span>{{ $bus->status }}</span>
              </span>
            </div>
            <h1 class="font-headline text-headline-md text-charcoal-text">{{ $bus->nama_bus }}</h1>
            <p class="font-body text-body-md text-muted-slate">{{ $bus->deskripsi }}</p>
          </div>

          <!-- Price Box -->
          <div class="bg-soft-gray rounded-xl p-4 flex items-center justify-between border border-light-outline-variant">
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-muted-slate uppercase">Tarif Sewa Harian</span>
              <span class="font-headline text-headline-md text-charcoal-text tabular-nums">
                {{ $bus->formattedTarif() }} <span class="font-body text-body-md text-muted-slate">/hari</span>
              </span>
            </div>
            <span class="font-mono text-mono-md px-3 py-1 rounded-lg bg-pure-white border border-light-outline-variant text-charcoal-text">{{ $bus->plat_nomor }}</span>
          </div>

          <!-- Technical Specs -->
          <div class="flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-md text-charcoal-text">Spesifikasi Teknis</h2>
            <dl class="grid grid-cols-2 gap-y-3 gap-x-4 text-body-md border-t border-b border-light-outline-variant py-4">
              <dt class="text-muted-slate">Kapasitas</dt><dd class="font-title text-charcoal-text">{{ $bus->label_kapasitas }}</dd>
              <dt class="text-muted-slate">Sasis &amp; Mesin</dt><dd class="font-title text-charcoal-text">{{ $bus->sasis ?? 'Standar Pariwisata' }}</dd>
              <dt class="text-muted-slate">Tahun Rilis</dt><dd class="font-title text-charcoal-text tabular-nums">{{ $bus->tahun_rilis ?? 'Terawat Berkala' }}</dd>
              <dt class="text-muted-slate">Konfigurasi</dt><dd class="font-title text-charcoal-text">{{ $bus->konfigurasi_kursi ?? 'Reclining Seat' }}</dd>
            </dl>
          </div>

          <!-- Facility Pills -->
          @if ($bus->facilityList() !== [])
            <div class="flex flex-col gap-gutter-sm">
              <h2 class="font-title text-title-md text-charcoal-text">Fasilitas Kabin</h2>
              <div class="flex flex-wrap gap-gutter-xs">
                @foreach ($bus->facilityList() as $facility)
                  <span class="inline-flex items-center gap-gutter-xs px-3 py-1.5 rounded-full bg-soft-gray text-charcoal-text font-label text-label-sm">
                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">check_circle</span>
                    <span>{{ $facility }}</span>
                  </span>
                @endforeach
              </div>
            </div>
          @endif

          <div class="rounded-xl bg-status-blue-bg text-status-blue-text px-4 py-3 text-body-md font-label">
            Bulan ini terdapat {{ $upcomingBookedCount }} hari terjadwal untuk unit {{ $bus->plat_nomor }}. Periksa kalender untuk melihat tanggal kosong.
          </div>

          <!-- Actions -->
          <div class="flex flex-col gap-gutter-sm pt-2">
            @if (auth()->user()?->isStaff())
              <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3.5 rounded-full bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span>Buka Dashboard Staf</span>
              </a>
            @elseif ($bus->isTersedia())
              <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $bus->id]) }}" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_available</span>
                <span>Pesan Armada Ini</span>
              </a>
            @else
              <span class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3.5 rounded-full bg-soft-gray border border-light-outline-variant text-muted-slate font-label text-label-lg uppercase cursor-not-allowed">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">block</span>
                <span>Unit Sedang Tidak Tersedia</span>
              </span>
            @endif
            <a href="{{ route('kalender.index', ['bus' => $bus->id]) }}" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3 rounded-full border border-light-outline-variant bg-pure-white hover:bg-soft-gray text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">calendar_month</span>
              <span>Cek Kalender Ketersediaan</span>
            </a>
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
      var thumbs = document.querySelectorAll('.gallery-thumb');
      if (!mainPhoto || !thumbs.length) return;
      thumbs.forEach(function (btn) {
        btn.addEventListener('click', function () {
          mainPhoto.src = btn.dataset.img;
          thumbs.forEach(function (t) {
            t.classList.remove('border-2', 'border-light-primary');
            t.classList.add('border', 'border-light-outline-variant');
          });
          btn.classList.remove('border', 'border-light-outline-variant');
          btn.classList.add('border-2', 'border-light-primary');
        });
      });
    })();
  </script>
@endpush
