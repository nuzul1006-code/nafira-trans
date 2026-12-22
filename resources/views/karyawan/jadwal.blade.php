@extends('layouts.karyawan')

@section('title', 'Jadwal Keberangkatan — Portal Karyawan')
@section('karyawan_menu', 'jadwal')
@section('breadcrumb', 'Jadwal Keberangkatan')

@section('karyawan_content')
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">K03 • PENUGASAN &amp; TRACKING LAPANGAN</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Jadwal Keberangkatan Armada</h1>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      @foreach (['active' => 'Aktif & Berjalan', 'done' => 'Selesai', 'all' => 'Semua Jadwal'] as $key => $label)
        <a href="{{ route('karyawan.jadwal.index', ['status' => $key]) }}" class="px-4 py-2 rounded-full font-label text-label-sm transition-colors duration-state-change {{ $activeFilter === $key ? 'bg-charcoal text-pure-white shadow-ocean-sm' : 'bg-pure-white border border-light-outline-variant text-charcoal-text hover:border-light-primary' }}">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </div>

  @if ($schedules->isEmpty())
    <section class="bg-pure-white rounded-2xl border border-light-outline-variant p-10 text-center font-body text-body-md text-muted-slate">
      Belum ada jadwal keberangkatan pada kategori ini.
    </section>
  @else
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      @foreach ($schedules as $schedule)
        @php
          $booking = $schedule->booking;
          $lastLog = $booking?->locationLogs?->first();
        @endphp
        <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 flex flex-col gap-4">
          <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-light-outline-variant">
            <div>
              <span class="font-mono text-label-sm text-light-primary font-semibold">{{ $booking?->kode_booking }}</span>
              <h2 class="font-headline text-title-lg text-charcoal-text">{{ $booking?->bus?->nama_bus }} ({{ $booking?->bus?->plat_nomor }})</h2>
              <p class="font-body text-body-md text-muted-slate">Tujuan: {{ $booking?->tujuan }} • Penjemputan: {{ $booking?->titik_jemput }}</p>
            </div>
            <span class="px-3 py-1 rounded-full {{ $booking?->statusBadgeClass() }} font-label text-[11px] shrink-0">{{ $booking?->status }}</span>
          </div>

          <dl class="grid grid-cols-2 gap-3 text-body-md">
            <div class="rounded-xl bg-soft-gray p-3">
              <dt class="font-label text-[11px] text-muted-slate uppercase">Pengemudi</dt>
              <dd class="font-title text-charcoal-text">{{ $schedule->driver?->nama ?? '-' }}</dd>
            </div>
            <div class="rounded-xl bg-soft-gray p-3">
              <dt class="font-label text-[11px] text-muted-slate uppercase">Berangkat</dt>
              <dd class="font-title text-charcoal-text tabular-nums">{{ $schedule->waktu_berangkat?->translatedFormat('d M Y H:i') }} WIB</dd>
            </div>
          </dl>

          @if ($lastLog)
            <div class="rounded-xl bg-ice-tint/70 border border-brand-orange/30 px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-label-sm">
              <span class="text-ocean-navy font-label">GPS Terakhir: <span class="font-mono">{{ number_format((float) $lastLog->latitude, 5) }}, {{ number_format((float) $lastLog->longitude, 5) }}</span> ({{ $lastLog->recorded_at->format('d/m H:i') }})</span>
              <a href="https://www.google.com/maps?q={{ $lastLog->latitude }},{{ $lastLog->longitude }}" target="_blank" rel="noopener noreferrer" class="text-light-primary font-label hover:underline">Buka Maps</a>
            </div>
          @endif

          <!-- Trip Status & GPS Log Actions -->
          @if ($booking && in_array($booking->status, [\App\Models\Booking::STATUS_DIPROSES, \App\Models\Booking::STATUS_BERJALAN], true))
            <div class="pt-3 border-t border-light-outline-variant flex flex-col gap-3">
              <div class="flex flex-wrap gap-2">
                @if ($booking->status === \App\Models\Booking::STATUS_DIPROSES)
                  <form method="POST" action="{{ route('karyawan.jadwal.status', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_BERJALAN }}">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm cursor-pointer">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">departure_board</span>
                      <span>Tandai Berangkat (Berjalan)</span>
                    </button>
                  </form>
                @endif

                @if ($booking->status === \App\Models\Booking::STATUS_BERJALAN)
                  <form method="POST" action="{{ route('karyawan.jadwal.status', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_SELESAI }}">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-text hover:bg-emerald-800 text-pure-white font-label text-label-sm cursor-pointer">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">task_alt</span>
                      <span>Tandai Trip Selesai</span>
                    </button>
                  </form>
                @endif
              </div>

              <!-- Quick Field GPS Log -->
              <form method="POST" action="{{ route('karyawan.jadwal.lokasi', $booking) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                @csrf
                <input type="number" step="any" name="latitude" required placeholder="Lat (-6.3276)" class="rounded-xl border border-light-outline-variant bg-soft-gray px-3 py-2 font-mono text-label-sm">
                <input type="number" step="any" name="longitude" required placeholder="Lng (108.3249)" class="rounded-xl border border-light-outline-variant bg-soft-gray px-3 py-2 font-mono text-label-sm">
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-sm cursor-pointer">Catat GPS</button>
              </form>
            </div>
          @endif
        </article>
      @endforeach
    </section>
  @endif
@endsection
