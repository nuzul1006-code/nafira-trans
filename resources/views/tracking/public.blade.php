@extends('layouts.nafira')

@section('title', $expired ? 'Tautan Tracking Kedaluwarsa — Nafira Trans' : 'Pantau Lokasi ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@push('styles')
  @if (! $expired && $latestLocation)
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
  @endif
@endpush

@section('content')
  <div class="min-h-screen flex flex-col">
    <header data-glass-nav class="nav-dark-minimal text-pure-white sticky top-0 z-40">
      <div class="max-w-6xl mx-auto px-page-margin py-3.5 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange rounded-xl">
          <x-brand-badge subtitle="LIVE TRACKING PERJALANAN" size="sm" />
        </a>
        <a href="{{ route('home') }}" class="nav-link-minimal inline-flex items-center gap-1.5 font-label text-label-sm px-3.5 py-2 rounded-lg">
          <span class="material-symbols-outlined text-[18px] text-brand-orange" aria-hidden="true">home</span>
          <span>Beranda Nafira Trans</span>
        </a>
      </div>
    </header>

    @if ($expired)
      <main class="flex-1 max-w-xl w-full mx-auto px-page-margin py-20 flex items-center justify-center">
        <section class="w-full bg-pure-white rounded-3xl border border-light-outline-variant shadow-ocean-md p-8 text-center flex flex-col items-center gap-4">
          <span class="w-16 h-16 rounded-2xl bg-status-amber-bg text-status-amber-text inline-flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">link_off</span>
          </span>
          <h1 class="font-headline text-headline-md text-charcoal-text">Tautan Pantau Tidak Berlaku</h1>
          <p class="font-body text-body-md text-muted-slate">
            Tautan berbagi lokasi GPS ini sudah kedaluwarsa atau telah dinonaktifkan oleh pelanggan.
          </p>
          <a href="{{ route('home') }}" class="mt-2 inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm">
            <span>Kembali ke Beranda</span>
          </a>
        </section>
      </main>
    @else
      <section class="relative hero-ambient-glow text-pure-white pt-8 pb-16 overflow-hidden">
        <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-6xl mx-auto px-page-margin flex flex-col md:flex-row md:items-end justify-between gap-5">
          <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
              <span class="px-3 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm">Tautan Aktif</span>
              <span class="font-mono text-label-sm text-brand-orange">{{ $booking->kode_booking }}</span>
            </div>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[32px] text-pure-white">
              Pantau Lokasi {{ $booking->bus?->nama_bus }}
            </h1>
            <p class="font-body text-body-md text-dark-on-surface-variant mt-1">
              Plat {{ $booking->bus?->plat_nomor }} • Tujuan: {{ $booking->tujuan }} • Berlaku s.d. {{ $shareLink->expires_at->translatedFormat('d M Y H:i') }} WIB
            </p>
          </div>
          <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text font-label text-label-sm shadow-sky-glow cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
            <span>Muat Ulang Posisi</span>
          </button>
        </div>
      </section>

      <main class="flex-1 max-w-6xl w-full mx-auto px-page-margin -mt-8 pb-20 relative z-10 flex flex-col gap-6">
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <!-- Map Region (Accessible with Text Summary + Table Fallback) -->
          <div class="lg:col-span-8 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <h2 class="font-headline text-title-lg text-charcoal-text">Peta Posisi Terakhir</h2>
              @if ($latestLocation)
                <a href="https://www.google.com/maps?q={{ $latestLocation->latitude }},{{ $latestLocation->longitude }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-label text-label-sm text-light-primary hover:underline">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                  <span>Buka di Google Maps</span>
                </a>
              @endif
            </div>

            @if ($latestLocation)
              <p class="font-body text-body-md text-muted-slate">
                Posisi terakhir terekam pada <strong class="text-charcoal-text tabular-nums">{{ $latestLocation->recorded_at->translatedFormat('d M Y H:i') }} WIB</strong> di koordinat <span class="font-mono text-charcoal-text">{{ $latestLocation->latitude }}, {{ $latestLocation->longitude }}</span>.
              </p>
              <div id="public-tracking-map" role="region" aria-label="Peta lokasi terakhir bus {{ $booking->bus?->nama_bus }}" class="w-full h-80 rounded-xl border border-light-outline-variant overflow-hidden bg-soft-gray"></div>
            @else
              <div class="rounded-xl bg-soft-gray border border-light-outline-variant p-8 text-center">
                <span class="material-symbols-outlined text-headline-lg text-muted-slate" aria-hidden="true">location_searching</span>
                <p class="font-title text-title-md text-charcoal-text mt-2">Belum Ada Titik GPS Terekam</p>
                <p class="font-body text-body-md text-muted-slate mt-1">Posisi bus akan muncul otomatis segera setelah kru atau pelanggan mengirim koordinat GPS.</p>
              </div>
            @endif
          </div>

          <!-- Sidebar Info & Location Log Table -->
          <aside class="lg:col-span-4 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 flex flex-col gap-4">
            <h2 class="font-headline text-title-md text-charcoal-text border-b border-light-outline-variant pb-3">Informasi Perjalanan</h2>
            <dl class="flex flex-col gap-2.5 text-body-md">
              <div class="flex justify-between gap-2"><dt class="text-muted-slate">Armada</dt><dd class="font-title text-charcoal-text text-right">{{ $booking->bus?->nama_bus }}</dd></div>
              <div class="flex justify-between gap-2"><dt class="text-muted-slate">Plat Nomor</dt><dd class="font-mono text-charcoal-text">{{ $booking->bus?->plat_nomor }}</dd></div>
              <div class="flex justify-between gap-2"><dt class="text-muted-slate">Jadwal</dt><dd class="font-title text-charcoal-text tabular-nums text-right">{{ $booking->rentangTanggal() }}</dd></div>
              <div class="flex justify-between gap-2"><dt class="text-muted-slate">Status</dt><dd><span class="px-2.5 py-0.5 rounded-full {{ $booking->statusBadgeClass() }} font-label text-[11px]">{{ $booking->status }}</span></dd></div>
              @if ($booking->schedules->first()?->driver)
                <div class="flex justify-between gap-2"><dt class="text-muted-slate">Pengemudi</dt><dd class="font-title text-charcoal-text text-right">{{ $booking->schedules->first()->driver->nama }}</dd></div>
              @endif
            </dl>

            <div class="pt-3 border-t border-light-outline-variant">
              <h3 class="font-label text-label-sm text-charcoal-text uppercase tracking-wider mb-2.5">Riwayat Titik GPS ({{ $logs->count() }})</h3>
              @if ($logs->isEmpty())
                <p class="font-body text-label-sm text-muted-slate">Belum ada riwayat koordinat.</p>
              @else
                <div class="overflow-x-auto">
                  <table class="w-full text-left text-[12px]">
                    <thead>
                      <tr class="text-muted-slate border-b border-light-outline-variant">
                        <th class="py-1.5">Waktu</th>
                        <th class="py-1.5 text-right">Koordinat</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant/60 font-mono">
                      @foreach ($logs as $log)
                        <tr>
                          <td class="py-1.5 text-muted-slate tabular-nums">{{ $log->recorded_at->format('d/m H:i') }}</td>
                          <td class="py-1.5 text-right text-charcoal-text">{{ number_format((float) $log->latitude, 4) }}, {{ number_format((float) $log->longitude, 4) }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @endif
            </div>
          </aside>
        </section>
      </main>
    @endif

    <x-footer />
  </div>
@endsection

@push('scripts')
  @if (! $expired && $latestLocation)
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
      (function () {
        if (typeof L === 'undefined') return;
        var lat = {{ (float) $latestLocation->latitude }};
        var lng = {{ (float) $latestLocation->longitude }};
        var map = L.map('public-tracking-map').setView([lat, lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map)
          .bindPopup(@json($booking->bus?->nama_bus . ' (' . $booking->bus?->plat_nomor . ')'))
          .openPopup();
      })();
    </script>
  @endif
@endpush
