@extends('layouts.admin')

@section('title', 'Dashboard Admin Nafira Trans')
@section('admin_menu', 'dashboard')
@section('breadcrumb', 'Dashboard Admin')

@section('admin_content')
  <!-- Ocean Navy Command Banner -->
  <section class="banner-ambient-glow text-pure-white rounded-3xl p-6 sm:p-7 shadow-ocean-md border border-brand-orange/25 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
    <div class="flex flex-col gap-1.5">
      <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">PUSAT KENDALI OPERASIONAL</span>
      <h1 class="font-headline text-headline-lg-mobile sm:text-[30px] text-pure-white leading-tight">
        Dashboard Admin Nafira Trans
      </h1>
      <p class="font-body text-body-md text-dark-on-surface-variant">
        Pantau ketersediaan armada, penugasan sopir, verifikasi Midtrans, dan sinyal darurat lapangan secara real-time.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
      @if ($activeIncidents->isNotEmpty())
        <a href="{{ route('admin.kejadian.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-light-error hover:bg-red-700 text-pure-white font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">emergency_share</span>
          <span>{{ $activeIncidents->count() }} Sinyal Panic / Insiden Aktif</span>
        </a>
      @else
        <a href="{{ route('admin.jadwal.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text font-label text-label-sm shadow-sky-glow transition-all duration-state-change active:scale-[0.98]">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
          <span>Tugaskan Jadwal Sopir</span>
        </a>
      @endif
      <a href="{{ route('admin.armada.index') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-pure-white/10 hover:bg-pure-white/20 border border-pure-white/20 text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">
        <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">directions_bus</span>
        <span>Kelola Armada</span>
      </a>
    </div>
  </section>

  <!-- KPI Row -->
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <a href="{{ route('admin.armada.index') }}" class="group bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-3">
      <div class="flex items-center justify-between gap-2">
        <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Total Armada</span>
        <span class="w-10 h-10 rounded-xl bg-ice-tint text-light-primary inline-flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">directions_bus</span>
        </span>
      </div>
      <span class="font-headline text-[28px] leading-tight text-charcoal-text tabular-nums">{{ $totalBuses }} Unit</span>
      <span class="px-2.5 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-[11px] w-fit">
        {{ $readyBuses }} Siap • {{ $maintenanceBuses }} Perawatan
      </span>
    </a>

    <a href="{{ route('admin.jadwal.index') }}" class="group bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-3">
      <div class="flex items-center justify-between gap-2">
        <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Trip Terjadwal &amp; Aktif</span>
        <span class="w-10 h-10 rounded-xl bg-ice-tint text-light-primary inline-flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">event_available</span>
        </span>
      </div>
      <span class="font-headline text-[28px] leading-tight text-charcoal-text tabular-nums">{{ $activeBookings->count() }} Trip</span>
      <span class="px-2.5 py-1 rounded-full bg-status-blue-bg text-status-blue-text font-label text-[11px] w-fit">
        {{ $activeDriversCount }} Pengemudi Siaga
      </span>
    </a>

    <a href="{{ route('admin.pembayaran.index') }}" class="group bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-3">
      <div class="flex items-center justify-between gap-2">
        <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Menunggu Midtrans</span>
        <span class="w-10 h-10 rounded-xl bg-status-amber-bg text-status-amber-text inline-flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">payments</span>
        </span>
      </div>
      <span class="font-headline text-[28px] leading-tight text-charcoal-text tabular-nums">{{ $waitingPaymentsCount }} Tagihan</span>
      <span class="px-2.5 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-[11px] w-fit tabular-nums">
        Lunas: Rp {{ number_format($paidRevenue, 0, ',', '.') }}
      </span>
    </a>

    <a href="{{ route('admin.kejadian.index') }}" class="group bg-pure-white rounded-2xl border {{ $activeIncidents->isNotEmpty() ? 'border-light-error/50' : 'border-light-outline-variant hover:border-brand-orange/60' }} shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-3">
      <div class="flex items-center justify-between gap-2">
        <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Alert Darurat</span>
        <span class="w-10 h-10 rounded-xl {{ $activeIncidents->isNotEmpty() ? 'bg-light-error/15 text-light-error' : 'bg-emerald-bg text-emerald-text' }} inline-flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications_active</span>
        </span>
      </div>
      <span class="font-headline text-[28px] leading-tight {{ $activeIncidents->isNotEmpty() ? 'text-light-error' : 'text-emerald-text' }} tabular-nums">
        {{ $activeIncidents->count() }} Aktif
      </span>
      <span class="px-2.5 py-1 rounded-full {{ $activeIncidents->isNotEmpty() ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-[11px] w-fit">
        {{ $activeIncidents->isNotEmpty() ? 'Perlu Tindakan Segera' : 'Operasional Aman' }}
      </span>
    </a>
  </section>

  <!-- Active Departures + Emergency Control Panel -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Active Departures & Schedules -->
    <article class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between gap-3 pb-3 border-b border-light-outline-variant">
        <div>
          <span class="font-label text-[11px] text-light-primary uppercase tracking-wider">OPERASIONAL TERKINI</span>
          <h2 class="font-headline text-title-lg text-charcoal-text">Jadwal Keberangkatan &amp; Penugasan</h2>
        </div>
        <a href="{{ route('admin.jadwal.index') }}" class="font-label text-label-sm text-light-primary hover:text-charcoal hover:underline shrink-0">Lihat Semua</a>
      </div>

      @if ($upcomingSchedules->isEmpty())
        <div class="rounded-2xl bg-soft-gray border border-light-outline-variant p-5 text-body-md text-muted-slate">
          Belum ada penugasan pengemudi tercatat. Klik <a href="{{ route('admin.jadwal.create') }}" class="text-light-primary font-label hover:underline">Tambah Jadwal</a> untuk menugaskan kru pada pesanan lunas.
        </div>
      @else
        <div class="divide-y divide-light-outline-variant/80">
          @foreach ($upcomingSchedules as $schedule)
            <div class="py-3.5 px-2 -mx-2 rounded-xl hover:bg-soft-gray/70 transition-colors duration-state-change flex flex-wrap items-center justify-between gap-3">
              <div class="min-w-0">
                <a href="{{ route('admin.jadwal.show', $schedule) }}" class="font-title text-title-md text-charcoal-text hover:text-light-primary block transition-colors duration-state-change">
                  {{ $schedule->booking?->bus?->nama_bus }} ({{ $schedule->booking?->bus?->plat_nomor }}) — {{ $schedule->booking?->tujuan }}
                </a>
                <span class="font-body text-label-sm text-muted-slate">
                  Kode: <strong class="font-mono text-charcoal-text">{{ $schedule->booking?->kode_booking }}</strong> • Pengemudi: {{ $schedule->driver?->nama }} • <span class="tabular-nums">{{ $schedule->waktu_berangkat?->translatedFormat('d M Y H:i') }} WIB</span>
                </span>
              </div>
              <span class="px-3 py-1 rounded-full {{ $schedule->booking?->statusBadgeClass() ?? 'bg-status-blue-bg text-status-blue-text' }} font-label text-[11px] shrink-0">
                {{ $schedule->booking?->status ?? 'Terjadwal' }}
              </span>
            </div>
          @endforeach
        </div>
      @endif
    </article>

    <!-- Live GPS & Emergency Alert Panel -->
    <article class="lg:col-span-5 bg-pure-white rounded-2xl {{ $activeIncidents->isNotEmpty() ? 'border-2 border-light-error' : 'border border-light-outline-variant' }} shadow-ocean-sm p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between gap-3 pb-3 border-b border-light-outline-variant">
        <div>
          <span class="font-label text-[11px] text-light-primary uppercase tracking-wider">TANGGAP DARURAT</span>
          <h2 class="font-headline text-title-lg text-charcoal-text">Pantau Insiden &amp; Panic</h2>
        </div>
        <span class="px-3 py-1 rounded-full {{ $activeIncidents->isNotEmpty() ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-label-sm">
          {{ $activeIncidents->isNotEmpty() ? 'DARURAT' : 'AMAN' }}
        </span>
      </div>

      @if ($activeIncidents->isEmpty())
        <div class="rounded-2xl bg-soft-gray border border-light-outline-variant p-5 flex flex-col gap-2.5">
          <div class="flex items-center gap-2.5 text-emerald-text">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">verified_user</span>
            <span class="font-title text-title-md">Tidak Ada Sinyal Darurat Aktif</span>
          </div>
          <p class="font-body text-body-md text-muted-slate leading-relaxed">
            Seluruh perjalanan berada dalam kondisi aman. Sinyal Panic Button maupun laporan kendala lapangan dari pelanggan/kru akan muncul di sini secara real-time.
          </p>
          <a href="{{ route('admin.kejadian.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-light-primary hover:text-charcoal mt-1">
            <span>Buka Riwayat Laporan Kejadian</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      @else
        <div class="flex flex-col gap-3">
          @foreach ($activeIncidents as $incident)
            <div class="rounded-2xl bg-light-error/10 border border-light-error/30 p-4 flex flex-col gap-2">
              <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-mono-md text-light-error font-semibold">LPR-{{ str_pad((string) $incident->id, 3, '0', STR_PAD_LEFT) }} • {{ $incident->jenis }}</span>
                <span class="px-2.5 py-0.5 rounded-full bg-pure-white text-charcoal-text font-label text-[11px]">{{ $incident->status }}</span>
              </div>
              <p class="font-body text-body-md text-charcoal-text">
                Pelapor: <strong>{{ $incident->reporter?->name }}</strong> ({{ $incident->booking?->bus?->plat_nomor ?? '-' }})
              </p>
              @if ($incident->latitude && $incident->longitude)
                <p class="font-mono text-label-sm text-muted-slate">GPS: {{ $incident->latitude }}, {{ $incident->longitude }}</p>
              @endif
              <a href="{{ route('admin.kejadian.show', $incident) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-light-error hover:bg-red-700 text-pure-white font-label text-label-sm mt-1 transition-colors duration-state-change">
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
