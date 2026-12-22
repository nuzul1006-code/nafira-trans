@extends('layouts.nafira')

@section('title', 'Panic Button, Laporan Kejadian & GPS — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="darurat" />

    <!-- COMPACT OCEAN NAVY SAFETY HERO -->
    <section class="relative hero-ambient-glow text-pure-white pt-9 pb-20 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-7xl mx-auto px-page-margin">
        <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-2 font-label text-label-sm text-dark-on-surface-variant">
          <a href="{{ route('pelanggan.dashboard') }}" class="hover:text-brand-orange transition-colors duration-state-change">Portal Pelanggan</a>
          <span class="material-symbols-outlined text-body-md text-brand-orange" aria-hidden="true">chevron_right</span>
          <span class="text-pure-white">Darurat &amp; Lokasi GPS</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
          <div class="flex flex-col items-start gap-2 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-pure-white/10 border border-brand-orange/35 font-label text-label-sm text-brand-orange uppercase tracking-wider">
              <span class="w-1.5 h-1.5 rounded-full bg-brand-orange animate-pulse" aria-hidden="true"></span>
              <span>Tanggap Darurat &amp; Live Tracking GPS</span>
            </span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[34px] sm:leading-[42px] text-pure-white">
              Panic Button &amp; Laporan Kejadian
            </h1>
            <p class="font-body text-body-lg text-dark-on-surface-variant/95 text-pretty">
              Kirim sinyal darurat beserta titik GPS langsung ke Admin &amp; Tim Operasional, atau bagikan tautan pantau lokasi perjalanan ke keluarga/panitia.
            </p>
          </div>

          <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-whatsapp hover:bg-emerald-text text-pure-white font-label text-label-sm shadow-ocean-md transition-all duration-state-change active:scale-[0.98] shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">call</span>
            <span>Hotline Darurat: {{ config('nafira.whatsapp_display') }}</span>
          </a>
        </div>
      </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10 flex flex-col gap-6">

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

      @if ($bookings->isEmpty())
        <section class="bg-pure-white rounded-3xl border border-light-outline-variant shadow-ocean-md p-12 text-center flex flex-col items-center gap-4">
          <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-ice-tint text-light-primary">
            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">gps_fixed</span>
          </span>
          <h2 class="font-headline text-headline-md text-charcoal-text">Belum Ada Perjalanan Aktif</h2>
          <p class="font-body text-body-md text-muted-slate max-w-md">Fitur Panic Button, laporan kendala, dan berbagi lokasi GPS aktif otomatis untuk pesanan armada yang sedang berjalan atau terjadwal.</p>
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="mt-1 inline-flex items-center gap-2 px-6 py-3 rounded-full bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm">
            <span>Buat Pemesanan Armada</span>
          </a>
        </section>
      @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

          <!-- LEFT: PANIC BUTTON & INCIDENT REPORT FORM (7 cols) -->
          <div class="lg:col-span-7 flex flex-col gap-6">

            <!-- Emergency Panic Button Card -->
            <section class="bg-pure-white rounded-2xl border-2 border-light-error/45 shadow-ocean-md overflow-hidden">
              <div class="bg-gradient-to-r from-red-700 to-light-error text-pure-white p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                  <span class="w-12 h-12 rounded-2xl bg-pure-white/15 border border-pure-white/25 inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">emergency_share</span>
                  </span>
                  <div>
                    <span class="font-label text-[11px] uppercase tracking-widest text-red-100">PRIORITAS TINGGI • REAL-TIME ALERT</span>
                    <h2 class="font-headline text-title-lg text-pure-white">Tombol Darurat (Panic Button)</h2>
                  </div>
                </div>
                <span class="px-3 py-1 rounded-full bg-pure-white/15 font-label text-label-sm">Siaga 24 Jam</span>
              </div>

              <form id="panic-form" method="POST" action="{{ route('pelanggan.darurat.incident.store') }}" class="p-6 flex flex-col gap-4">
                @csrf
                <input type="hidden" name="is_panic" value="1">
                <input type="hidden" name="jenis" value="Darurat Panic Button">
                <input type="hidden" id="panic-lat" name="latitude">
                <input type="hidden" id="panic-lng" name="longitude">
                <input type="hidden" id="panic-acc" name="akurasi_m">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-sm text-charcoal-text">Pilih Perjalanan</span>
                    <select name="booking_id" id="panic-booking-id" required class="w-full rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-3 font-body text-body-md text-charcoal-text focus:border-light-error focus:ring-2 focus:ring-light-error/30">
                      @foreach ($bookings as $b)
                        <option value="{{ $b->id }}" @selected($selectedBooking?->id === $b->id)>
                          {{ $b->kode_booking }} — {{ $b->bus?->nama_bus }} ({{ $b->tujuan }})
                        </option>
                      @endforeach
                    </select>
                  </label>

                  <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-sm text-charcoal-text">Keterangan Singkat Darurat</span>
                    <input type="text" name="deskripsi" required value="Sinyal darurat Panic Button ditekan oleh pelanggan — mohon segera hubungi armada." class="w-full rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-3 font-body text-body-md text-charcoal-text focus:border-light-error focus:ring-2 focus:ring-light-error/30">
                  </label>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                  <p id="panic-gps-status" class="font-body text-label-sm text-muted-slate flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">my_location</span>
                    <span>Koordinat GPS otomatis dilampirkan jika izin lokasi aktif.</span>
                  </p>
                  <button id="panic-submit-btn" type="submit" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-light-error hover:bg-red-800 text-pure-white font-label text-label-lg shadow-ocean-md transition-all duration-state-change active:scale-[0.98] cursor-pointer shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">sos</span>
                    <span>Kirim Sinyal Darurat</span>
                  </button>
                </div>
              </form>
            </section>

            <!-- Regular Incident Report Form -->
            <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 md:p-7 flex flex-col gap-5">
              <div class="pb-4 border-b border-light-outline-variant">
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">LAPORAN KENDALA PERJALANAN</span>
                <h2 class="font-headline text-title-lg text-charcoal-text">Buat Laporan Kejadian Terperinci</h2>
              </div>

              <form method="POST" action="{{ route('pelanggan.darurat.incident.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="is_panic" value="0">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-sm text-charcoal-text">Kode Pesanan</span>
                    <select name="booking_id" required class="w-full rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-3 font-body text-body-md text-charcoal-text focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
                      @foreach ($bookings as $b)
                        <option value="{{ $b->id }}" @selected($selectedBooking?->id === $b->id)>
                          {{ $b->kode_booking }} — {{ $b->bus?->nama_bus }}
                        </option>
                      @endforeach
                    </select>
                  </label>

                  <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-sm text-charcoal-text">Kategori Kejadian</span>
                    <select name="jenis" required class="w-full rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-3 font-body text-body-md text-charcoal-text focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
                      @foreach ($incidentTypes as $type)
                        <option value="{{ $type }}" @selected(old('jenis') === $type)>{{ $type }}</option>
                      @endforeach
                    </select>
                  </label>
                </div>

                <label class="flex flex-col gap-1.5">
                  <span class="font-label text-label-sm text-charcoal-text">Kronologi / Detail Kendala</span>
                  <textarea name="deskripsi" rows="3" required maxlength="1000" placeholder="Jelaskan kendala yang terjadi, lokasi sekitar (km tol / patokan), dan bantuan yang dibutuhkan..." class="w-full rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-3 font-body text-body-md text-charcoal-text focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">{{ old('deskripsi') }}</textarea>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                  <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-sm text-charcoal-text">Latitude (Opsional)</span>
                    <input id="report-lat" type="number" step="any" name="latitude" value="{{ old('latitude') }}" placeholder="-6.3276" class="w-full rounded-xl border border-light-outline-variant bg-soft-gray px-3.5 py-2.5 font-mono text-mono-md text-charcoal-text">
                  </label>
                  <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-sm text-charcoal-text">Longitude (Opsional)</span>
                    <input id="report-lng" type="number" step="any" name="longitude" value="{{ old('longitude') }}" placeholder="108.3249" class="w-full rounded-xl border border-light-outline-variant bg-soft-gray px-3.5 py-2.5 font-mono text-mono-md text-charcoal-text">
                  </label>
                  <button type="button" id="detect-report-gps" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-light-primary bg-ice-tint hover:bg-brand-orange/30 text-ocean-navy font-label text-label-sm transition-colors duration-state-change cursor-pointer">
                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">my_location</span>
                    <span>Ambil GPS</span>
                  </button>
                </div>

                <label class="flex flex-col gap-1.5">
                  <span class="font-label text-label-sm text-charcoal-text">Foto Bukti Lapangan (Opsional, maks. 4MB)</span>
                  <input type="file" name="foto_file" accept="image/*" class="w-full rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md text-muted-slate file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-charcoal file:text-pure-white file:font-label file:text-label-sm">
                </label>

                <div class="flex justify-end pt-1">
                  <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg shadow-ocean-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                    <span>Kirim Laporan Kejadian</span>
                  </button>
                </div>
              </form>
            </section>
          </div>

          <!-- RIGHT: LIVE GPS UPDATE & SHARE LINK (5 cols) -->
          <aside class="lg:col-span-5 flex flex-col gap-6">

            <!-- Share Location & Live GPS Card -->
            <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md overflow-hidden">
              <div class="banner-ambient-glow text-pure-white p-5 sm:p-6">
                <span class="font-label text-label-sm text-brand-orange uppercase tracking-wider">BERBAGI LOKASI PERJALANAN</span>
                <h2 class="font-headline text-title-lg text-pure-white mt-0.5">Live GPS &amp; Tautan Pantau Publik</h2>
                <p class="font-body text-label-sm text-dark-on-surface-variant mt-1">
                  Keluarga atau koordinator rombongan dapat memantau posisi bus melalui tautan berbatas waktu tanpa harus login.
                </p>
              </div>

              <div class="p-5 sm:p-6 flex flex-col gap-5">
                <!-- Quick Record GPS Location Form -->
                <form id="gps-update-form" method="POST" action="{{ route('pelanggan.darurat.location.store') }}" class="rounded-2xl bg-soft-gray border border-light-outline-variant p-4 flex flex-col gap-3">
                  @csrf
                  <div class="flex items-center justify-between gap-2">
                    <span class="font-title text-body-md text-charcoal-text">1. Rekam Posisi GPS Terkini</span>
                    <button type="button" id="detect-live-gps" class="inline-flex items-center gap-1 font-label text-label-sm text-light-primary hover:text-charcoal cursor-pointer">
                      <span class="material-symbols-outlined text-body-md" aria-hidden="true">my_location</span>
                      <span>Deteksi Otomatis</span>
                    </button>
                  </div>
                  <select name="booking_id" required class="w-full rounded-xl border border-light-outline-variant bg-pure-white px-3.5 py-2.5 font-body text-body-md text-charcoal-text">
                    @foreach ($bookings as $b)
                      <option value="{{ $b->id }}" @selected($selectedBooking?->id === $b->id)>
                        {{ $b->kode_booking }} — {{ $b->bus?->plat_nomor }}
                      </option>
                    @endforeach
                  </select>
                  <div class="grid grid-cols-2 gap-2.5">
                    <input id="live-lat" type="number" step="any" name="latitude" required placeholder="Latitude (-6.3276)" class="w-full rounded-xl border border-light-outline-variant bg-pure-white px-3 py-2 font-mono text-label-sm text-charcoal-text">
                    <input id="live-lng" type="number" step="any" name="longitude" required placeholder="Longitude (108.3249)" class="w-full rounded-xl border border-light-outline-variant bg-pure-white px-3 py-2 font-mono text-label-sm text-charcoal-text">
                  </div>
                  <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                    <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">pin_drop</span>
                    <span>Simpan Titik GPS Sekarang</span>
                  </button>
                </form>

                <!-- Create Share Link Form -->
                <form method="POST" action="{{ route('pelanggan.darurat.share.create') }}" class="rounded-2xl bg-ice-tint/70 border border-brand-orange/35 p-4 flex flex-col gap-3">
                  @csrf
                  <span class="font-title text-body-md text-ocean-navy">2. Buat Tautan Berbagi Lokasi</span>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <select name="booking_id" required class="w-full rounded-xl border border-light-outline-variant bg-pure-white px-3 py-2.5 font-body text-body-md text-charcoal-text">
                      @foreach ($bookings as $b)
                        <option value="{{ $b->id }}" @selected($selectedBooking?->id === $b->id)>{{ $b->kode_booking }}</option>
                      @endforeach
                    </select>
                    <select name="durasi_jam" class="w-full rounded-xl border border-light-outline-variant bg-pure-white px-3 py-2.5 font-body text-body-md text-charcoal-text">
                      <option value="6">Aktif 6 Jam</option>
                      <option value="12">Aktif 12 Jam</option>
                      <option value="24" selected>Aktif 24 Jam</option>
                      <option value="48">Aktif 48 Jam</option>
                    </select>
                  </div>
                  <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">share_location</span>
                    <span>Buat Tautan Tracking</span>
                  </button>
                </form>

                <!-- Active Share Links List -->
                @if ($shareLinks->isNotEmpty())
                  <div class="flex flex-col gap-2.5">
                    <span class="font-label text-label-sm text-charcoal-text uppercase tracking-wider">Tautan Aktif ({{ $shareLinks->count() }})</span>
                    @foreach ($shareLinks as $link)
                      @php $shareUrl = route('lacak.show', $link->token); @endphp
                      <div class="rounded-xl bg-soft-gray border border-light-outline-variant p-3.5 flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                          <span class="font-mono text-label-sm text-charcoal-text font-semibold">{{ $link->booking?->kode_booking }}</span>
                          <span class="font-body text-[11px] text-emerald-text bg-emerald-bg px-2 py-0.5 rounded-full">
                            Berlaku s.d. {{ $link->expires_at->translatedFormat('d M H:i') }}
                          </span>
                        </div>
                        <input type="text" readonly value="{{ $shareUrl }}" class="w-full rounded-lg border border-light-outline-variant bg-pure-white px-3 py-1.5 font-mono text-[11px] text-muted-slate">
                        <div class="flex flex-wrap items-center gap-1.5">
                          <button type="button" data-copy-url="{{ $shareUrl }}" class="copy-share-btn px-3 py-1.5 rounded-lg bg-charcoal text-pure-white font-label text-[11px] cursor-pointer">Salin Link</button>
                          <a href="{{ $shareUrl }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-pure-white border border-light-outline-variant hover:border-light-primary text-charcoal-text font-label text-[11px]">Buka Peta</a>
                          <form method="POST" action="{{ route('pelanggan.darurat.share.revoke', $link) }}" class="ml-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-light-error hover:bg-light-error/10 font-label text-[11px] cursor-pointer">Nonaktifkan</button>
                          </form>
                        </div>
                      </div>
                    @endforeach
                  </div>
                @endif
              </div>
            </section>

            <!-- Customer Incident History -->
            <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-5 sm:p-6 flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-title-md text-charcoal-text">Riwayat Laporan Saya</h2>
                <span class="font-mono text-label-sm text-muted-slate">{{ $incidents->count() }} laporan</span>
              </div>

              @if ($incidents->isEmpty())
                <p class="font-body text-body-md text-muted-slate bg-soft-gray rounded-xl p-4">Belum ada laporan kejadian atau sinyal darurat yang dikirim.</p>
              @else
                <div class="flex flex-col gap-3">
                  @foreach ($incidents as $inc)
                    <article class="rounded-xl border {{ $inc->is_panic ? 'border-light-error/35 bg-light-error/5' : 'border-light-outline-variant bg-soft-gray/70' }} p-4 flex flex-col gap-1.5">
                      <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-label-sm font-semibold {{ $inc->is_panic ? 'text-light-error' : 'text-charcoal-text' }}">
                          LPR-{{ str_pad((string) $inc->id, 3, '0', STR_PAD_LEFT) }} • {{ $inc->jenis }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full font-label text-[11px] {{ $inc->status === \App\Models\IncidentReport::STATUS_SELESAI ? 'bg-emerald-bg text-emerald-text' : ($inc->status === \App\Models\IncidentReport::STATUS_DITANGANI ? 'bg-status-amber-bg text-status-amber-text' : 'bg-light-error text-pure-white') }}">
                          {{ $inc->status }}
                        </span>
                      </div>
                      <p class="font-body text-body-md text-charcoal-text">{{ $inc->deskripsi }}</p>
                      <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[12px] text-muted-slate">
                        <span class="tabular-nums">{{ $inc->booking?->kode_booking }} • {{ $inc->created_at->translatedFormat('d M Y H:i') }}</span>
                        @if ($inc->latitude && $inc->longitude)
                          <a href="https://www.google.com/maps?q={{ $inc->latitude }},{{ $inc->longitude }}" target="_blank" rel="noopener noreferrer" class="text-light-primary font-label hover:underline">Lihat Koordinat</a>
                        @endif
                      </div>
                    </article>
                  @endforeach
                </div>
              @endif
            </section>
          </aside>

        </div>
      @endif
    </main>

    <x-footer />
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      function grabLocation(onSuccess, onError) {
        if (!navigator.geolocation) {
          if (onError) onError('Peramban tidak mendukung GPS.');
          return;
        }
        navigator.geolocation.getCurrentPosition(
          function (pos) {
            onSuccess(pos.coords.latitude.toFixed(6), pos.coords.longitude.toFixed(6), pos.coords.accuracy ? pos.coords.accuracy.toFixed(1) : '');
          },
          function () {
            if (onError) onError('Izin lokasi ditolak atau GPS belum aktif.');
          },
          { enableHighAccuracy: true, timeout: 8000 }
        );
      }

      var panicStatus = document.getElementById('panic-gps-status');
      grabLocation(function (lat, lng, acc) {
        var pLat = document.getElementById('panic-lat');
        var pLng = document.getElementById('panic-lng');
        var pAcc = document.getElementById('panic-acc');
        if (pLat) pLat.value = lat;
        if (pLng) pLng.value = lng;
        if (pAcc) pAcc.value = acc;
        if (panicStatus) {
          panicStatus.innerHTML = '<span class="material-symbols-outlined text-title-md text-emerald-text" aria-hidden="true">gps_fixed</span><span class="text-emerald-text font-label">GPS terkunci (' + lat + ', ' + lng + ')</span>';
        }
      });

      var detectReportBtn = document.getElementById('detect-report-gps');
      if (detectReportBtn) {
        detectReportBtn.addEventListener('click', function () {
          grabLocation(function (lat, lng) {
            document.getElementById('report-lat').value = lat;
            document.getElementById('report-lng').value = lng;
          }, function (msg) { alert(msg); });
        });
      }

      var detectLiveBtn = document.getElementById('detect-live-gps');
      if (detectLiveBtn) {
        detectLiveBtn.addEventListener('click', function () {
          grabLocation(function (lat, lng) {
            document.getElementById('live-lat').value = lat;
            document.getElementById('live-lng').value = lng;
          }, function (msg) { alert(msg); });
        });
      }

      document.querySelectorAll('.copy-share-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var url = btn.getAttribute('data-copy-url');
          if (navigator.clipboard && url) {
            navigator.clipboard.writeText(url);
          }
          btn.textContent = 'Tersalin!';
          setTimeout(function () { btn.textContent = 'Salin Link'; }, 1600);
        });
      });
    })();
  </script>
@endpush
