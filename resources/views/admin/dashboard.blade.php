@extends('layouts.admin')

@section('title', 'Dashboard Admin Nafira Trans')
@section('admin_menu', 'dashboard')
@section('breadcrumb', 'Dashboard Admin')

@section('admin_content')
  <!-- Page Title & Action Row -->
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Pusat Kendali Operasional</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Dashboard Admin Nafira Trans</h1>
    </div>
    @if ($activeIncidents->isNotEmpty())
      <a href="{{ route('admin.kejadian.index') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-light-error text-pure-white font-label text-label-sm">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">emergency_share</span>
        <span>{{ $activeIncidents->count() }} Sinyal Panic / Insiden Aktif</span>
      </a>
    @else
      <a href="{{ route('admin.jadwal.create') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>+ Tugaskan Jadwal Sopir</span>
      </a>
    @endif
  </div>

  <!-- KPI Row -->
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-lg">
    <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-1">
      <span class="font-label text-label-sm text-muted-slate uppercase">Total Armada</span>
      <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $totalBuses }} Unit</span>
      <span class="px-2.5 py-0.5 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm w-fit">
        {{ $readyBuses }} Siap • {{ $maintenanceBuses }} Perawatan
      </span>
    </article>

    <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-1">
      <span class="font-label text-label-sm text-muted-slate uppercase">Trip Terjadwal &amp; Aktif</span>
      <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $activeBookings->count() }} Trip</span>
      <span class="px-2.5 py-0.5 rounded-full bg-status-blue-bg text-status-blue-text font-label text-label-sm w-fit">
        {{ $activeDriversCount }} Pengemudi Siaga
      </span>
    </article>

    <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-1">
      <span class="font-label text-label-sm text-muted-slate uppercase">Menunggu Midtrans</span>
      <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $waitingPaymentsCount }} Tagihan</span>
      <span class="px-2.5 py-0.5 rounded-full bg-status-amber-bg text-status-amber-text font-label text-label-sm w-fit">
        Lunas: Rp {{ number_format($paidRevenue, 0, ',', '.') }}
      </span>
    </article>

    <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-1">
      <span class="font-label text-label-sm text-muted-slate uppercase">Alert Darurat</span>
      <span class="font-headline text-headline-md {{ $activeIncidents->isNotEmpty() ? 'text-light-error' : 'text-emerald-text' }} tabular-nums">
        {{ $activeIncidents->count() }} Aktif
      </span>
      <span class="px-2.5 py-0.5 rounded-full {{ $activeIncidents->isNotEmpty() ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-label-sm w-fit">
        {{ $activeIncidents->isNotEmpty() ? 'Perlu Tindakan Segera' : 'Operasional Aman' }}
      </span>
    </article>
  </section>

  <!-- Active Departures + Emergency / Quick Control Panel -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <!-- Active Departures & Schedules -->
    <article class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <h2 class="font-title text-title-lg text-charcoal-text">Jadwal Keberangkatan &amp; Penugasan</h2>
        <a href="{{ route('admin.jadwal.index') }}" class="font-label text-label-sm text-light-primary hover:underline">Lihat Semua Jadwal</a>
      </div>

      @if ($upcomingSchedules->isEmpty())
        <div class="rounded-xl bg-soft-gray p-5 text-body-md text-muted-slate">
          Belum ada penugasan pengemudi tercatat. Klik <a href="{{ route('admin.jadwal.create') }}" class="text-light-primary font-label hover:underline">Tambah Jadwal</a> untuk menugaskan kru pada pesanan lunas.
        </div>
      @else
        <div class="divide-y divide-light-outline-variant">
          @foreach ($upcomingSchedules as $schedule)
            <div class="py-3.5 flex flex-wrap items-center justify-between gap-gutter-md">
              <div>
                <a href="{{ route('admin.jadwal.show', $schedule) }}" class="font-title text-title-md text-charcoal-text hover:text-light-primary block">
                  {{ $schedule->booking?->bus?->nama_bus }} ({{ $schedule->booking?->bus?->plat_nomor }}) — {{ $schedule->booking?->tujuan }}
                </a>
                <span class="font-body text-body-md text-muted-slate">
                  Kode: <strong class="font-mono">{{ $schedule->booking?->kode_booking }}</strong> • Pengemudi: {{ $schedule->driver?->nama }} • {{ $schedule->waktu_berangkat?->translatedFormat('d M Y H:i') }} WIB
                </span>
              </div>
              <span class="px-3 py-1 rounded-full {{ $schedule->booking?->statusBadgeClass() ?? 'bg-status-blue-bg text-status-blue-text' }} font-label text-label-sm shrink-0">
                {{ $schedule->booking?->status ?? 'Terjadwal' }}
              </span>
            </div>
          @endforeach
        </div>
      @endif
    </article>

    <!-- Live GPS & Emergency Alert Panel -->
    <article class="lg:col-span-5 bg-pure-white rounded-2xl {{ $activeIncidents->isNotEmpty() ? 'border-2 border-light-error' : 'border border-light-outline-variant' }} shadow-sm p-6 flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <h2 class="font-title text-title-lg text-charcoal-text">Pantau Insiden &amp; Sinyal Panic</h2>
        <span class="px-3 py-1 rounded-full {{ $activeIncidents->isNotEmpty() ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-label-sm">
          {{ $activeIncidents->isNotEmpty() ? 'DARURAT' : 'AMAN' }}
        </span>
      </div>

      @if ($activeIncidents->isEmpty())
        <div class="rounded-xl bg-soft-gray border border-light-outline-variant p-5 flex flex-col gap-2">
          <div class="flex items-center gap-gutter-sm text-emerald-text">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">verified_user</span>
            <span class="font-title text-title-md">Tidak Ada Sinyal Darurat Aktif</span>
          </div>
          <p class="font-body text-body-md text-muted-slate">
            Seluruh perjalanan berada dalam kondisi aman. Sinyal Panic Button maupun laporan kendala lapangan dari pelanggan/kru akan muncul di sini secara real-time.
          </p>
          <a href="{{ route('admin.kejadian.index') }}" class="font-label text-label-sm text-light-primary hover:underline mt-1">Buka Riwayat Laporan Kejadian →</a>
        </div>
      @else
        <div class="flex flex-col gap-gutter-sm">
          @foreach ($activeIncidents as $incident)
            <div class="rounded-xl bg-light-error/10 border border-light-error/30 p-4 flex flex-col gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-mono-md text-light-error font-semibold">LPR-{{ str_pad((string) $incident->id, 3, '0', STR_PAD_LEFT) }} • {{ $incident->jenis }}</span>
                <span class="px-2.5 py-0.5 rounded-full bg-pure-white text-charcoal-text font-label text-label-sm">{{ $incident->status }}</span>
              </div>
              <p class="font-body text-body-md text-charcoal-text">
                Pelapor: <strong>{{ $incident->reporter?->name }}</strong> ({{ $incident->booking?->bus?->plat_nomor ?? '-' }})
              </p>
              @if ($incident->latitude && $incident->longitude)
                <p class="font-mono text-label-sm text-muted-slate">GPS: {{ $incident->latitude }}, {{ $incident->longitude }}</p>
              @endif
              <a href="{{ route('admin.kejadian.show', $incident) }}" class="inline-flex items-center justify-center gap-gutter-xs px-4 py-2 rounded-full bg-light-error text-pure-white font-label text-label-sm mt-1">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                <span>Tangani Laporan</span>
              </a>
            </div>
          @endforeach
        </div>
      @endif
    </article>
  </section>
@endsection
