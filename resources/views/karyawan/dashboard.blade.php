@extends('layouts.karyawan')

@section('title', 'Dashboard Operasional Karyawan — Nafira Trans')
@section('karyawan_menu', 'dashboard')
@section('breadcrumb', 'Dashboard Operasional')

@section('karyawan_content')
  <!-- Banner -->
  <section class="banner-ambient-glow text-pure-white rounded-3xl p-6 sm:p-7 shadow-ocean-md border border-brand-orange/25 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
    <div class="flex flex-col gap-1.5">
      <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">K01 • OPERASIONAL LAPANGAN</span>
      <h1 class="font-headline text-headline-lg-mobile sm:text-[30px] text-pure-white leading-tight">
        Dashboard Operasional Karyawan
      </h1>
      <p class="font-body text-body-md text-dark-on-surface-variant">
        Pantau jadwal keberangkatan armada, perbarui status trip dan titik GPS, serta tangani laporan kejadian lapangan.
      </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
      <a href="{{ route('karyawan.jadwal.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text font-label text-label-sm shadow-sky-glow transition-all duration-state-change active:scale-[0.98]">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">event</span>
        <span>Kelola Keberangkatan</span>
      </a>
      <a href="{{ route('karyawan.kejadian.index') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-pure-white/10 hover:bg-pure-white/20 border border-pure-white/20 text-pure-white font-label text-label-sm transition-all duration-state-change">
        <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">warning</span>
        <span>Laporan Kejadian</span>
      </a>
    </div>
  </section>

  <!-- KPI Row -->
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <a href="{{ route('karyawan.jadwal.index') }}" class="bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-2">
      <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Trip Aktif &amp; Terjadwal</span>
      <span class="font-headline text-[28px] text-charcoal-text tabular-nums">{{ $activeTripsCount }} Trip</span>
      <span class="px-2.5 py-1 rounded-full bg-status-blue-bg text-status-blue-text font-label text-[11px] w-fit">{{ $runningTripsCount }} Sedang Berjalan</span>
    </a>

    <a href="{{ route('karyawan.pemesanan.index') }}" class="bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-2">
      <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Armada Siap Jalan</span>
      <span class="font-headline text-[28px] text-charcoal-text tabular-nums">{{ $readyBusesCount }} / {{ $totalBusesCount }}</span>
      <span class="px-2.5 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-[11px] w-fit">Unit Operasional</span>
    </a>

    <a href="{{ route('karyawan.jadwal.index') }}" class="bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-2">
      <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Jadwal Terdekat</span>
      <span class="font-headline text-[28px] text-charcoal-text tabular-nums">{{ $upcomingSchedules->count() }} Jadwal</span>
      <span class="px-2.5 py-1 rounded-full bg-ice-tint text-ocean-navy font-label text-[11px] w-fit">Siap Berangkat</span>
    </a>

    <a href="{{ route('karyawan.kejadian.index') }}" class="bg-pure-white rounded-2xl border {{ $activeIncidents->isNotEmpty() ? 'border-light-error/50' : 'border-light-outline-variant hover:border-brand-orange/60' }} shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-2">
      <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Insiden / Panic Aktif</span>
      <span class="font-headline text-[28px] {{ $activeIncidents->isNotEmpty() ? 'text-light-error' : 'text-emerald-text' }} tabular-nums">{{ $activeIncidents->count() }} Laporan</span>
      <span class="px-2.5 py-1 rounded-full {{ $activeIncidents->isNotEmpty() ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-[11px] w-fit">
        {{ $activeIncidents->isNotEmpty() ? 'Perlu Respon' : 'Semua Aman' }}
      </span>
    </a>
  </section>

  <!-- Main Grid -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Upcoming Schedules -->
    <article class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
        <h2 class="font-headline text-title-lg text-charcoal-text">Jadwal Keberangkatan Terdekat</h2>
        <a href="{{ route('karyawan.jadwal.index') }}" class="font-label text-label-sm text-light-primary hover:underline">Lihat Semua</a>
      </div>

      @if ($upcomingSchedules->isEmpty())
        <p class="rounded-xl bg-soft-gray p-5 font-body text-body-md text-muted-slate">Belum ada jadwal keberangkatan aktif saat ini.</p>
      @else
        <div class="divide-y divide-light-outline-variant/80">
          @foreach ($upcomingSchedules as $sch)
            <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
              <div>
                <p class="font-title text-title-md text-charcoal-text">{{ $sch->booking?->bus?->nama_bus }} ({{ $sch->booking?->bus?->plat_nomor }}) — {{ $sch->booking?->tujuan }}</p>
                <p class="font-body text-label-sm text-muted-slate">
                  <span class="font-mono text-charcoal-text">{{ $sch->booking?->kode_booking }}</span> • Sopir: {{ $sch->driver?->nama ?? '-' }} • {{ $sch->waktu_berangkat?->translatedFormat('d M Y H:i') }} WIB
                </p>
              </div>
              <span class="px-3 py-1 rounded-full {{ $sch->booking?->statusBadgeClass() }} font-label text-[11px]">{{ $sch->booking?->status }}</span>
            </div>
          @endforeach
        </div>
      @endif
    </article>

    <!-- Active Incidents -->
    <article class="lg:col-span-5 bg-pure-white rounded-2xl {{ $activeIncidents->isNotEmpty() ? 'border-2 border-light-error' : 'border border-light-outline-variant' }} shadow-ocean-sm p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
        <h2 class="font-headline text-title-lg text-charcoal-text">Sinyal Darurat &amp; Insiden</h2>
        <a href="{{ route('karyawan.kejadian.index') }}" class="font-label text-label-sm text-light-primary hover:underline">Kelola</a>
      </div>

      @if ($activeIncidents->isEmpty())
        <div class="rounded-xl bg-soft-gray p-5 flex items-center gap-3 text-emerald-text">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">verified_user</span>
          <span class="font-title text-body-md">Seluruh perjalanan berjalan aman tanpa laporan aktif.</span>
        </div>
      @else
        <div class="flex flex-col gap-3">
          @foreach ($activeIncidents as $inc)
            <div class="rounded-xl bg-light-error/10 border border-light-error/30 p-4 flex flex-col gap-1.5">
              <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-label-sm font-bold text-light-error">LPR-{{ str_pad((string) $inc->id, 3, '0', STR_PAD_LEFT) }} • {{ $inc->jenis }}</span>
                <span class="px-2 py-0.5 rounded-full bg-pure-white text-charcoal-text font-label text-[11px]">{{ $inc->status }}</span>
              </div>
              <p class="font-body text-body-md text-charcoal-text">{{ $inc->deskripsi }}</p>
              <span class="font-body text-[12px] text-muted-slate">Unit: {{ $inc->booking?->bus?->plat_nomor ?? '-' }} • Pelapor: {{ $inc->reporter?->name }}</span>
            </div>
          @endforeach
        </div>
      @endif
    </article>
  </section>
@endsection
