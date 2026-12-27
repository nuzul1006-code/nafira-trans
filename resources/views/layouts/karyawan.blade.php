@extends('layouts.nafira')

@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@push('styles')
  <style>
    .karyawan-main table tbody tr {
      transition: background-color 160ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .karyawan-main table tbody tr:hover {
      background-color: rgba(243, 248, 251, 0.85);
    }
  </style>
@endpush

@section('content')
  @php
    $activeMenu = trim($__env->yieldContent('karyawan_menu', 'dashboard'));
    $activeAlertCount = \App\Models\IncidentReport::where('status', '!=', \App\Models\IncidentReport::STATUS_SELESAI)->count();
    $navGroups = [
      [
        'title' => 'Utama',
        'items' => [
          ['key' => 'dashboard', 'label' => 'Dashboard Operasional', 'icon' => 'dashboard', 'route' => 'karyawan.dashboard'],
        ],
      ],
      [
        'title' => 'Operasional Lapangan',
        'items' => [
          ['key' => 'pemesanan', 'label' => 'Daftar Pemesanan', 'icon' => 'receipt_long', 'route' => 'karyawan.pemesanan.index'],
          ['key' => 'jadwal', 'label' => 'Jadwal Keberangkatan', 'icon' => 'event', 'route' => 'karyawan.jadwal.index'],
          ['key' => 'kejadian', 'label' => 'Laporan Kejadian', 'icon' => 'warning', 'route' => 'karyawan.kejadian.index', 'badge' => $activeAlertCount],
        ],
      ],
    ];
  @endphp

  <div class="min-h-screen flex bg-soft-gray">

    <!-- Mobile Backdrop -->
    <div id="karyawan-sidebar-backdrop" class="hidden fixed inset-0 bg-ocean-deep/70 backdrop-blur-sm z-40 lg:hidden" aria-hidden="true"></div>

    <!-- Modular Portal Sidebar -->
    <x-portal-sidebar
      id="karyawan-sidebar"
      close-id="karyawan-sidebar-close"
      aria-label="Menu Karyawan"
      close-label="Tutup menu karyawan"
      home-route="karyawan.dashboard"
      title-first="NAFIRA"
      title-second="KRU"
      subtitle="PORTAL KARYAWAN"
      :active-menu="$activeMenu"
      :groups="$navGroups"
    />

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="portal-bento-topbar text-pure-white sticky top-0 z-30 px-3.5 sm:px-5 py-2.5 sm:py-3 flex items-center justify-between gap-2 sm:gap-3">
        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
          <button id="karyawan-sidebar-open" type="button" aria-label="Buka menu karyawan" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl bg-pure-white/10 border border-pure-white/20 text-pure-white hover:bg-pure-white/20 cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
          </button>
          <nav aria-label="Breadcrumb Karyawan" class="hero-breadcrumb min-w-0">
            <a href="{{ route('karyawan.dashboard') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors shrink-0">
              <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">badge</span>
              <span class="hidden sm:inline">Portal Karyawan</span>
            </a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80 shrink-0" aria-hidden="true">chevron_right</span>
            <span class="text-pure-white font-semibold truncate max-w-[140px] sm:max-w-none">@yield('breadcrumb', 'Dashboard Operasional')</span>
          </nav>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
          <a href="{{ route('karyawan.kejadian.index') }}" class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-2 sm:py-1.5 rounded-full bg-pure-white/10 border border-brand-orange/30 hover:border-brand-orange hover:bg-pure-white/15 transition-all">
            <span class="material-symbols-outlined text-[18px] {{ $activeAlertCount > 0 ? 'text-dark-error' : 'text-brand-orange' }}" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">notifications_active</span>
            <span class="px-2 py-0.5 rounded-full {{ $activeAlertCount > 0 ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-[11px] tabular-nums">
              {{ $activeAlertCount }} <span class="hidden sm:inline">Aktif</span>
            </span>
          </a>

          <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-pure-white/15">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-orange to-brand-orange-hover text-charcoal-text flex items-center justify-center font-bold text-[12.5px] shadow-sky-glow shrink-0">
              {{ Auth::user()->initials() }}
            </span>
            <div class="flex flex-col leading-tight">
              <span class="text-[13px] font-semibold text-pure-white">{{ Auth::user()->name }}</span>
              <span class="text-[11.5px] text-dark-on-surface-variant/85">{{ Auth::user()->email }}</span>
            </div>
          </div>
        </div>
      </header>

      <main class="karyawan-main flex-1 p-5 sm:p-6 md:p-8 flex flex-col gap-6">
        @if (session('status'))
          <div role="status" class="rounded-2xl bg-pure-white text-emerald-text px-5 py-4 font-label text-label-lg flex items-center gap-3 border border-emerald-text/30 shadow-ocean-sm">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
            <span>{{ session('status') }}</span>
          </div>
        @endif

        @if ($errors->any())
          <div role="alert" class="rounded-2xl bg-pure-white text-light-error px-5 py-4 font-body text-body-md border border-light-error/35 shadow-ocean-sm flex items-start gap-3">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
            <span>{{ $errors->first() }}</span>
          </div>
        @endif

        @yield('karyawan_content')
      </main>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var sidebar = document.getElementById('karyawan-sidebar');
      var backdrop = document.getElementById('karyawan-sidebar-backdrop');
      var openBtn = document.getElementById('karyawan-sidebar-open');
      var closeBtn = document.getElementById('karyawan-sidebar-close');
      if (!sidebar) return;
      function open() { sidebar.classList.remove('-translate-x-full'); if (backdrop) backdrop.classList.remove('hidden'); }
      function close() { sidebar.classList.add('-translate-x-full'); if (backdrop) backdrop.classList.add('hidden'); }
      if (openBtn) openBtn.addEventListener('click', open);
      if (closeBtn) closeBtn.addEventListener('click', close);
      if (backdrop) backdrop.addEventListener('click', close);
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    })();
  </script>
@endpush
