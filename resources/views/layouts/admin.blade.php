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
    $navItems = [
      ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard'],
      ['key' => 'armada', 'label' => 'Kelola Armada', 'icon' => 'directions_bus', 'route' => 'admin.armada.index'],
      ['key' => 'jadwal', 'label' => 'Kelola Jadwal', 'icon' => 'event', 'route' => 'admin.jadwal.index'],
      ['key' => 'pengemudi', 'label' => 'Kelola Pengemudi', 'icon' => 'badge', 'route' => 'admin.pengemudi.index'],
      ['key' => 'pemesanan', 'label' => 'Kelola Pemesanan', 'icon' => 'receipt_long', 'route' => 'admin.pemesanan.index'],
      ['key' => 'pembayaran', 'label' => 'Kelola Pembayaran', 'icon' => 'payments', 'route' => 'admin.pembayaran.index'],
      ['key' => 'pengguna', 'label' => 'Pelanggan & Staf', 'icon' => 'manage_accounts', 'route' => 'admin.pengguna.index'],
      ['key' => 'kejadian', 'label' => 'Laporan Kejadian', 'icon' => 'warning', 'route' => 'admin.kejadian.index', 'badge' => $activeAlertCount],
    ];
  @endphp

  <div class="min-h-screen flex bg-soft-gray">

    <!-- Mobile Sidebar Backdrop -->
    <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 bg-ocean-deep/70 backdrop-blur-sm z-40 lg:hidden" aria-hidden="true"></div>

    <!-- Ocean Navy Sidebar (Sticky on desktop, slide-over drawer on mobile) -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 hero-ambient-glow text-pure-white flex flex-col justify-between p-5 border-r border-pure-white/10 transform -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen shrink-0 overflow-y-auto">
      <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between gap-2 pb-4 border-b border-pure-white/15">
          <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-10 h-10 rounded-xl bg-pure-white p-1 object-contain shadow-ocean-sm shrink-0">
            <div class="flex flex-col min-w-0">
              <span class="font-headline text-label-lg text-pure-white tracking-tight whitespace-nowrap">ADMIN PANEL</span>
              <span class="font-label text-[11px] text-brand-orange uppercase tracking-wider whitespace-nowrap">Operasional • Nafira</span>
            </div>
          </a>
          <button id="admin-sidebar-close" type="button" aria-label="Tutup menu admin" class="lg:hidden w-9 h-9 rounded-xl bg-pure-white/10 text-pure-white hover:bg-pure-white/20 inline-flex items-center justify-center cursor-pointer">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
          </button>
        </div>

        <nav aria-label="Menu Admin" class="flex flex-col gap-1.5">
          @foreach ($navItems as $item)
            @php $isCurrent = $activeMenu === $item['key']; @endphp
            <a
              href="{{ route($item['route']) }}"
              class="group flex items-center justify-between gap-2.5 px-4 py-2.5 rounded-xl transition-all duration-state-change {{ $isCurrent ? 'bg-brand-orange text-charcoal-text shadow-sky-glow' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white' }}"
            >
              <span class="flex items-center gap-3 min-w-0">
                <span class="material-symbols-outlined text-title-md shrink-0 {{ $isCurrent ? 'text-charcoal-text' : 'text-brand-orange/85 group-hover:text-brand-orange' }}" aria-hidden="true">{{ $item['icon'] }}</span>
                <span class="font-label text-label-sm whitespace-nowrap truncate">{{ $item['label'] }}</span>
              </span>
              @if (!empty($item['badge']) && $item['badge'] > 0)
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono font-bold {{ $isCurrent ? 'bg-charcoal text-pure-white' : 'bg-light-error text-pure-white' }}">
                  {{ $item['badge'] }}
                </span>
              @endif
            </a>
          @endforeach
        </nav>
      </div>

      <div class="pt-5 mt-6 border-t border-pure-white/15 flex flex-col gap-1.5">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">public</span>
          <span class="font-label text-label-sm">Lihat Beranda Web</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-light-error/20 hover:text-pure-white text-left transition-colors duration-state-change cursor-pointer">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
            <span class="font-label text-label-sm">Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Admin Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="bg-pure-white/95 backdrop-blur-xl border-b border-light-outline-variant shadow-ocean-sm sticky top-0 z-30 px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <button id="admin-sidebar-open" type="button" aria-label="Buka menu admin" aria-controls="admin-sidebar" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-soft-gray border border-light-outline-variant text-charcoal-text hover:border-light-primary cursor-pointer">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
          </button>

          <nav aria-label="Breadcrumb Admin" class="flex items-center gap-1.5 font-label text-label-sm">
            <a href="{{ route('admin.dashboard') }}" class="text-muted-slate hover:text-light-primary transition-colors duration-state-change">Admin Panel</a>
            <span class="material-symbols-outlined text-body-md text-muted-slate" aria-hidden="true">chevron_right</span>
            <span class="text-charcoal-text">@yield('breadcrumb', 'Dashboard Admin')</span>
          </nav>
        </div>

        <div class="flex items-center gap-3">
          <a href="{{ route('admin.kejadian.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-soft-gray border border-light-outline-variant hover:border-light-primary hover:bg-pure-white transition-all duration-state-change">
            <span class="material-symbols-outlined text-title-md {{ $activeAlertCount > 0 ? 'text-light-error' : 'text-emerald-text' }}" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">notifications_active</span>
            <span class="px-2 py-0.5 rounded-full {{ $activeAlertCount > 0 ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-[11px] tabular-nums">
              {{ $activeAlertCount }} Darurat
            </span>
          </a>

          <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-light-outline-variant">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-charcoal to-light-primary text-brand-orange flex items-center justify-center font-label text-label-sm shadow-ocean-sm shrink-0">
              {{ Auth::user()->initials() }}
            </span>
            <div class="flex flex-col leading-tight">
              <span class="font-label text-label-sm text-charcoal-text">{{ Auth::user()->name }}</span>
              <span class="font-body text-[12px] text-muted-slate">{{ Auth::user()->email }}</span>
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
