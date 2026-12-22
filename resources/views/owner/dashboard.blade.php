@extends('layouts.owner')

@section('title', 'Dashboard Owner — Nafira Trans')
@section('owner_menu', 'dashboard')
@section('breadcrumb', 'Dashboard Owner')

@section('owner_content')
  <!-- Executive Banner -->
  <section class="banner-ambient-glow text-pure-white rounded-3xl p-6 sm:p-7 shadow-ocean-md border border-brand-orange/25 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
    <div class="flex flex-col gap-1.5">
      <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">O01 • RINGKASAN EKSEKUTIF</span>
      <h1 class="font-headline text-headline-lg-mobile sm:text-[30px] text-pure-white leading-tight">
        Dashboard Owner PO Nafira Trans
      </h1>
      <p class="font-body text-body-md text-dark-on-surface-variant">
        Pantau performa omzet bersih, tren pemesanan 6 bulan terakhir, utilisasi 6 unit armada, dan status keamanan perjalanan.
      </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
      <a href="{{ route('owner.laporan.pendapatan', ['export' => 'csv']) }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text font-label text-label-sm shadow-sky-glow transition-all duration-state-change active:scale-[0.98]">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
        <span>Unduh CSV Pendapatan</span>
      </a>
      <a href="{{ route('owner.laporan.pemesanan') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-pure-white/10 hover:bg-pure-white/20 border border-pure-white/20 text-pure-white font-label text-label-sm">
        <span>Laporan Pemesanan</span>
      </a>
    </div>
  </section>

  <!-- Executive KPI Row -->
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <a href="{{ route('owner.laporan.pendapatan') }}" class="bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-2">
      <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Pendapatan Bersih</span>
      <span class="font-headline text-[26px] text-ocean-navy tabular-nums">Rp {{ number_format($netRevenue, 0, ',', '.') }}</span>
      <span class="px-2.5 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-[11px] w-fit tabular-nums">Bruto: Rp {{ number_format($grossRevenue, 0, ',', '.') }}</span>
    </a>

    <a href="{{ route('owner.laporan.pemesanan') }}" class="bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-2">
      <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Total Pemesanan</span>
      <span class="font-headline text-[26px] text-charcoal-text tabular-nums">{{ $totalBookings }} Transaksi</span>
      <span class="px-2.5 py-1 rounded-full bg-status-blue-bg text-status-blue-text font-label text-[11px] w-fit">{{ $activeBookingsCount }} Aktif / Diproses</span>
    </a>

    <a href="{{ route('owner.laporan.pembatalan') }}" class="bg-pure-white rounded-2xl border border-light-outline-variant hover:border-brand-orange/60 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-2">
      <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Pembatalan &amp; Refund</span>
      <span class="font-headline text-[26px] text-charcoal-text tabular-nums">{{ $cancelledCount }} Pesanan</span>
      <span class="px-2.5 py-1 rounded-full bg-status-amber-bg text-status-amber-text font-label text-[11px] w-fit tabular-nums">Refund: Rp {{ number_format($totalRefund, 0, ',', '.') }}</span>
    </a>

    <a href="{{ route('owner.kejadian') }}" class="bg-pure-white rounded-2xl border {{ $activeIncidentsCount > 0 ? 'border-light-error/50' : 'border-light-outline-variant hover:border-brand-orange/60' }} shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change p-5 flex flex-col gap-2">
      <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">Insiden Aktif</span>
      <span class="font-headline text-[26px] {{ $activeIncidentsCount > 0 ? 'text-light-error' : 'text-emerald-text' }} tabular-nums">{{ $activeIncidentsCount }} Kasus</span>
      <span class="px-2.5 py-1 rounded-full {{ $activeIncidentsCount > 0 ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-[11px] w-fit">
        {{ $activeIncidentsCount > 0 ? 'Sedang Dipantau Admin' : 'Operasional Aman' }}
      </span>
    </a>
  </section>

  <!-- Charts Row (Chart.js + Accessible Summary Tables per ui-ux-pro-max) -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Monthly Revenue Trend Line Chart -->
    <article class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between gap-2 pb-3 border-b border-light-outline-variant">
        <div>
          <span class="font-label text-[11px] text-light-primary uppercase tracking-wider">TREN 6 BULAN TERAKHIR</span>
          <h2 class="font-headline text-title-lg text-charcoal-text">Grafik Pendapatan Bulanan</h2>
        </div>
        <a href="{{ route('owner.laporan.pendapatan') }}" class="font-label text-label-sm text-light-primary hover:underline">Detail</a>
      </div>

      <div class="h-64 w-full">
        <canvas id="owner-revenue-chart" aria-label="Grafik tren pendapatan bulanan PO Nafira Trans"></canvas>
      </div>

      <!-- Accessible Summary Table -->
      <div class="overflow-x-auto pt-2 border-t border-light-outline-variant/70">
        <table class="w-full text-left text-[12px]">
          <thead>
            <tr class="text-muted-slate font-label uppercase">
              <th class="py-1.5">Bulan</th>
              <th class="py-1.5 text-center">Pemesanan</th>
              <th class="py-1.5 text-right">Pendapatan Bersih</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/60 tabular-nums">
            @foreach ($monthlySeries as $row)
              <tr>
                <td class="py-1.5 font-label text-charcoal-text">{{ $row['label'] }}</td>
                <td class="py-1.5 text-center text-muted-slate">{{ $row['bookings'] }}</td>
                <td class="py-1.5 text-right font-mono text-ocean-navy">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </article>

    <!-- Fleet Revenue Comparison Bar Chart -->
    <article class="lg:col-span-5 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between gap-2 pb-3 border-b border-light-outline-variant">
        <div>
          <span class="font-label text-[11px] text-light-primary uppercase tracking-wider">KONTRIBUSI PER UNIT</span>
          <h2 class="font-headline text-title-lg text-charcoal-text">Performa 6 Unit Armada</h2>
        </div>
        <a href="{{ route('owner.jadwal-armada') }}" class="font-label text-label-sm text-light-primary hover:underline">Armada</a>
      </div>

      <div class="h-64 w-full">
        <canvas id="owner-fleet-chart" aria-label="Grafik perbandingan pendapatan per unit armada"></canvas>
      </div>

      <div class="overflow-x-auto pt-2 border-t border-light-outline-variant/70">
        <table class="w-full text-left text-[12px]">
          <thead>
            <tr class="text-muted-slate font-label uppercase">
              <th class="py-1.5">Armada</th>
              <th class="py-1.5 text-center">Trip</th>
              <th class="py-1.5 text-right">Omzet</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/60 tabular-nums">
            @foreach ($fleetPerformance as $fp)
              <tr>
                <td class="py-1.5 font-label text-charcoal-text">{{ $fp['nama'] }} <span class="font-mono text-muted-slate">({{ $fp['plat'] }})</span></td>
                <td class="py-1.5 text-center text-muted-slate">{{ $fp['trips'] }}</td>
                <td class="py-1.5 text-right font-mono text-ocean-navy">Rp {{ number_format($fp['revenue'], 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </article>
  </section>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    (function () {
      if (typeof Chart === 'undefined') return;
      var monthly = @json($monthlySeries);
      var fleet = @json($fleetPerformance);

      var revCtx = document.getElementById('owner-revenue-chart');
      if (revCtx) {
        new Chart(revCtx, {
          type: 'line',
          data: {
            labels: monthly.map(function (m) { return m.label; }),
            datasets: [{
              label: 'Pendapatan Bersih (Rp)',
              data: monthly.map(function (m) { return m.revenue; }),
              borderColor: '#19475F',
              backgroundColor: 'rgba(88, 197, 254, 0.20)',
              borderWidth: 3,
              pointBackgroundColor: '#58C5FE',
              pointBorderColor: '#19475F',
              pointRadius: 5,
              tension: 0.35,
              fill: true
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: true } },
            scales: {
              y: {
                beginAtZero: true,
                ticks: { callback: function (v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); } }
              }
            }
          }
        });
      }

      var fleetCtx = document.getElementById('owner-fleet-chart');
      if (fleetCtx) {
        new Chart(fleetCtx, {
          type: 'bar',
          data: {
            labels: fleet.map(function (f) { return f.plat; }),
            datasets: [{
              label: 'Pendapatan Unit (Rp)',
              data: fleet.map(function (f) { return f.revenue; }),
              backgroundColor: ['#19475F', '#1F6B7A', '#2B8396', '#3FA6AB', '#58C5FE', '#7FD4FE'],
              borderRadius: 8
            }]
          },
          options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
              x: {
                beginAtZero: true,
                ticks: { callback: function (v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); } }
              }
            }
          }
        });
      }
    })();
  </script>
@endpush
