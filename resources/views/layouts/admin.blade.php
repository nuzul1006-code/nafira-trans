@extends('layouts.nafira')

@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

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
      ['key' => 'kejadian', 'label' => 'Laporan Kejadian', 'icon' => 'warning', 'route' => 'admin.kejadian.index'],
    ];
  @endphp

  <div class="min-h-screen flex flex-col lg:flex-row">

    <!-- Dark Ocean Navy Sidebar -->
    <aside class="w-full lg:w-72 bg-charcoal text-pure-white flex flex-col justify-between p-6 shrink-0">
      <div class="flex flex-col gap-gutter-lg">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm pb-4 border-b border-dark-outline-variant">
          <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-9 h-9 rounded-lg bg-pure-white p-0.5 object-contain shrink-0">
          <div class="flex flex-col">
            <span class="font-headline text-label-lg text-pure-white whitespace-nowrap">ADMIN PANEL</span>
            <span class="font-label text-label-sm text-brand-orange whitespace-nowrap">Operasional • Nafira</span>
          </div>
        </a>

        <nav aria-label="Menu Admin" class="flex flex-col gap-gutter-xs">
          @foreach ($navItems as $item)
            @php $isCurrent = $activeMenu === $item['key']; @endphp
            <a href="{{ route($item['route']) }}" class="flex items-center gap-gutter-sm px-4 py-2.5 rounded-xl transition-colors duration-state-change {{ $isCurrent ? 'bg-light-primary text-pure-white shadow-sm' : 'text-dark-on-surface-variant hover:bg-charcoal-elevated hover:text-pure-white' }}">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
              <span class="font-label text-label-lg whitespace-nowrap">{{ $item['label'] }}</span>
            </a>
          @endforeach
        </nav>
      </div>

      <div class="pt-6 border-t border-dark-outline-variant flex flex-col gap-gutter-xs">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm px-4 py-2 rounded-xl text-dark-on-surface-variant hover:bg-charcoal-elevated hover:text-pure-white">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
          <span class="font-label text-label-lg">Lihat Beranda Web</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full flex items-center gap-gutter-sm px-4 py-2 rounded-xl text-dark-on-surface-variant hover:bg-charcoal-elevated hover:text-pure-white text-left">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
            <span class="font-label text-label-lg">Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Admin Shell -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="bg-pure-white border-b border-light-outline-variant px-6 py-3.5 flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-xs font-label text-label-sm">
          <a href="{{ route('admin.dashboard') }}" class="text-muted-slate hover:text-charcoal-text">Admin Panel</a>
          <span class="text-muted-slate">/</span>
          <span class="text-charcoal-text">@yield('breadcrumb', 'Dashboard Admin')</span>
        </div>
        <div class="flex items-center gap-gutter-md">
          <a href="{{ route('admin.kejadian.index') }}" class="inline-flex items-center gap-gutter-xs px-3.5 py-2 rounded-full bg-soft-gray border border-light-outline-variant hover:bg-pure-white transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md {{ $activeAlertCount > 0 ? 'text-light-error' : 'text-emerald-text' }}" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">notifications_active</span>
            <span class="px-2 py-0.5 rounded-full {{ $activeAlertCount > 0 ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-label-sm">
              {{ $activeAlertCount }} Darurat
            </span>
          </a>
          <div class="flex items-center gap-gutter-sm pl-3 border-l border-light-outline-variant">
            <span class="w-9 h-9 rounded-full bg-charcoal text-pure-white flex items-center justify-center font-label text-label-sm shrink-0">
              {{ Auth::user()->initials() }}
            </span>
            <div class="flex flex-col leading-tight">
              <span class="font-label text-label-sm text-charcoal-text">{{ Auth::user()->name }}</span>
              <span class="font-body text-body-md text-muted-slate">{{ Auth::user()->email }}</span>
            </div>
          </div>
        </div>
      </header>

      <main class="flex-1 p-6 md:p-8 flex flex-col gap-gutter-lg">
        @if (session('status'))
          <div role="status" class="rounded-2xl bg-emerald-bg text-emerald-text px-5 py-3.5 font-label text-label-lg flex items-center gap-gutter-sm border border-emerald-text/20 shadow-sm">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
            <span>{{ session('status') }}</span>
          </div>
        @endif

        @if ($errors->any())
          <div role="alert" class="rounded-2xl bg-light-error/10 text-light-error px-5 py-3.5 font-body text-body-md border border-light-error/25 flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
            <div>
              <p class="font-label text-label-lg">Terdapat kesalahan input:</p>
              <ul class="list-disc pl-5 mt-0.5">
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
