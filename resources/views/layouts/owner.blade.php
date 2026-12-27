@extends('layouts.nafira')

@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@push('styles')
  <style>
    .owner-main table tbody tr {
      transition: background-color 160ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .owner-main table tbody tr:hover {
      background-color: rgba(243, 248, 251, 0.85);
    }
  </style>
@endpush

@section('content')
  @php
    $activeMenu = trim($__env->yieldContent('owner_menu', 'dashboard'));
    $navGroups = [
      [
        'title' => 'Ringkasan',
        'items' => [
          ['key' => 'dashboard', 'label' => 'Dashboard Owner', 'icon' => 'analytics', 'route' => 'owner.dashboard'],
        ],
      ],
      [
        'title' => 'Laporan Keuangan',
        'items' => [
          ['key' => 'pemesanan', 'label' => 'Laporan Pemesanan', 'icon' => 'receipt_long', 'route' => 'owner.laporan.pemesanan'],
          ['key' => 'pendapatan', 'label' => 'Laporan Pendapatan', 'icon' => 'payments', 'route' => 'owner.laporan.pendapatan'],
          ['key' => 'pembatalan', 'label' => 'Pembatalan & Refund', 'icon' => 'money_off', 'route' => 'owner.laporan.pembatalan'],
        ],
      ],
      [
        'title' => 'Pemantauan',
        'items' => [
          ['key' => 'jadwal', 'label' => 'Pantau Jadwal & Armada', 'icon' => 'directions_bus', 'route' => 'owner.jadwal-armada'],
          ['key' => 'karyawan', 'label' => 'Data Karyawan & Kru', 'icon' => 'groups', 'route' => 'owner.karyawan'],
          ['key' => 'kejadian', 'label' => 'Data Laporan Kejadian', 'icon' => 'shield', 'route' => 'owner.kejadian'],
        ],
      ],
    ];
  @endphp

  <div class="min-h-screen flex bg-soft-gray">

    <!-- Mobile Backdrop -->
    <div id="owner-sidebar-backdrop" class="hidden fixed inset-0 bg-ocean-deep/70 backdrop-blur-sm z-40 lg:hidden" aria-hidden="true"></div>

    <!-- Modular Portal Sidebar -->
    <x-portal-sidebar
      id="owner-sidebar"
      close-id="owner-sidebar-close"
      aria-label="Menu Owner"
      close-label="Tutup menu owner"
      home-route="owner.dashboard"
      title-first="NAFIRA"
      title-second="OWNER"
      subtitle="EKSEKUTIF • READ-ONLY"
      :active-menu="$activeMenu"
      :groups="$navGroups"
    />

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="portal-bento-topbar text-pure-white sticky top-0 z-30 px-3.5 sm:px-5 py-2.5 sm:py-3 flex items-center justify-between gap-2 sm:gap-3">
        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
          <button id="owner-sidebar-open" type="button" aria-label="Buka menu owner" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl bg-pure-white/10 border border-pure-white/20 text-pure-white hover:bg-pure-white/20 cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
          </button>
          <nav aria-label="Breadcrumb Owner" class="hero-breadcrumb min-w-0">
            <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors shrink-0">
              <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">analytics</span>
              <span class="hidden sm:inline">Owner Portal</span>
            </a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80 shrink-0" aria-hidden="true">chevron_right</span>
            <span class="text-pure-white font-semibold truncate max-w-[165px] sm:max-w-none">@yield('breadcrumb', 'Dashboard Owner')</span>
          </nav>
        </div>

        <div class="flex items-center gap-3">
          <span class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-pure-white/10 border border-brand-orange/30 text-pure-white text-[11.5px] font-medium">
            <span class="material-symbols-outlined text-[16px] text-brand-orange" aria-hidden="true">visibility</span>
            <span>Mode Laporan Read-Only</span>
          </span>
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

      <main class="owner-main flex-1 p-5 sm:p-6 md:p-8 flex flex-col gap-6">
        @yield('owner_content')
      </main>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var sidebar = document.getElementById('owner-sidebar');
      var backdrop = document.getElementById('owner-sidebar-backdrop');
      var openBtn = document.getElementById('owner-sidebar-open');
      var closeBtn = document.getElementById('owner-sidebar-close');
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
