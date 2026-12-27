@extends('layouts.nafira')

@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@push('styles')
  <style>
    /* Refined Admin App-Shell Table & Form Polish */
    .admin-main table tbody tr {
      transition: background-color 160ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .admin-main table tbody tr:hover {
      background-color: rgba(243, 248, 251, 0.85);
    }
  </style>
@endpush

@section('content')
  @php
    $activeMenu = trim($__env->yieldContent('admin_menu', 'dashboard'));
    $activeAlertCount = \App\Models\IncidentReport::where('status', '!=', \App\Models\IncidentReport::STATUS_SELESAI)->count();
    $navGroups = [
      [
        'title' => 'Utama',
        'items' => [
          ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard'],
        ],
      ],
      [
        'title' => 'Operasional',
        'items' => [
          ['key' => 'armada', 'label' => 'Kelola Armada', 'icon' => 'directions_bus', 'route' => 'admin.armada.index'],
          ['key' => 'jadwal', 'label' => 'Kelola Jadwal', 'icon' => 'event', 'route' => 'admin.jadwal.index'],
          ['key' => 'pengemudi', 'label' => 'Kelola Pengemudi', 'icon' => 'badge', 'route' => 'admin.pengemudi.index'],
        ],
      ],
      [
        'title' => 'Transaksi & Keamanan',
        'items' => [
          ['key' => 'pemesanan', 'label' => 'Kelola Pemesanan', 'icon' => 'receipt_long', 'route' => 'admin.pemesanan.index'],
          ['key' => 'pembayaran', 'label' => 'Kelola Pembayaran', 'icon' => 'payments', 'route' => 'admin.pembayaran.index'],
          ['key' => 'pengguna', 'label' => 'Pelanggan & Staf', 'icon' => 'manage_accounts', 'route' => 'admin.pengguna.index'],
          ['key' => 'kejadian', 'label' => 'Laporan Kejadian', 'icon' => 'warning', 'route' => 'admin.kejadian.index', 'badge' => $activeAlertCount],
        ],
      ],
    ];
  @endphp

  <div class="min-h-screen flex bg-soft-gray">

    <!-- Mobile Sidebar Backdrop -->
    <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 bg-ocean-deep/70 backdrop-blur-sm z-40 lg:hidden" aria-hidden="true"></div>

    <!-- Modular Portal Sidebar -->
    <x-portal-sidebar
      id="admin-sidebar"
      close-id="admin-sidebar-close"
      aria-label="Menu Admin"
      close-label="Tutup menu admin"
      home-route="admin.dashboard"
      title-first="NAFIRA"
      title-second="ADMIN"
      subtitle="OPERASIONAL PANEL"
      :active-menu="$activeMenu"
      :groups="$navGroups"
    />

    <!-- Main Admin Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="portal-bento-topbar text-pure-white sticky top-0 z-30 px-3.5 sm:px-5 py-2.5 sm:py-3 flex items-center justify-between gap-2 sm:gap-3">
        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
          <button id="admin-sidebar-open" type="button" aria-label="Buka menu admin" aria-controls="admin-sidebar" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl bg-pure-white/10 border border-pure-white/20 text-pure-white hover:bg-pure-white/20 cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
          </button>

          <nav aria-label="Breadcrumb Admin" class="hero-breadcrumb min-w-0">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change shrink-0">
              <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">admin_panel_settings</span>
              <span class="hidden sm:inline">Admin Panel</span>
            </a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80 shrink-0" aria-hidden="true">chevron_right</span>
            <span class="text-pure-white font-semibold truncate max-w-[140px] sm:max-w-none">@yield('breadcrumb', 'Dashboard Admin')</span>
          </nav>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
          <a href="{{ route('admin.kejadian.index') }}" class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-2 sm:py-1.5 rounded-full bg-pure-white/10 border border-brand-orange/30 hover:border-brand-orange hover:bg-pure-white/15 transition-all duration-state-change">
            <span class="material-symbols-outlined text-[18px] {{ $activeAlertCount > 0 ? 'text-dark-error' : 'text-brand-orange' }}" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">notifications_active</span>
            <span class="px-2 py-0.5 rounded-full {{ $activeAlertCount > 0 ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-[11px] tabular-nums">
              {{ $activeAlertCount }} <span class="hidden sm:inline">Darurat</span>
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

      <main class="admin-main flex-1 p-5 sm:p-6 md:p-8 flex flex-col gap-6">
        @if (session('status'))
          <div role="status" class="rounded-2xl bg-pure-white text-emerald-text px-5 py-4 font-label text-label-lg flex items-center gap-3 border border-emerald-text/30 shadow-ocean-sm">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
            <span>{{ session('status') }}</span>
          </div>
        @endif

        @if ($errors->any())
          <div role="alert" class="rounded-2xl bg-pure-white text-light-error px-5 py-4 font-body text-body-md border border-light-error/35 shadow-ocean-sm flex items-start gap-3">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
            <div>
              <p class="font-label text-label-lg">Terdapat kesalahan input:</p>
              <ul class="list-disc pl-5 mt-1 text-charcoal-text">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        @endif

        @yield('admin_content')
      </main>
    </div>

  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var sidebar = document.getElementById('admin-sidebar');
      var backdrop = document.getElementById('admin-sidebar-backdrop');
      var openBtn = document.getElementById('admin-sidebar-open');
      var closeBtn = document.getElementById('admin-sidebar-close');
      if (!sidebar) return;

      function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        if (backdrop) backdrop.classList.remove('hidden');
      }

      function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        if (backdrop) backdrop.classList.add('hidden');
      }

      if (openBtn) openBtn.addEventListener('click', openSidebar);
      if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
      if (backdrop) backdrop.addEventListener('click', closeSidebar);
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeSidebar();
      });
    })();
  </script>
@endpush
