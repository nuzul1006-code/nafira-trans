@extends('layouts.nafira')

@section('title', $portalTitle . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex bg-soft-gray">

    <!-- Ocean Navy Sidebar -->
    <aside class="hidden lg:flex w-72 hero-ambient-glow text-pure-white flex-col justify-between p-5 border-r border-pure-white/10 lg:sticky lg:top-0 lg:h-screen shrink-0">
      <div class="flex flex-col gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3 pb-4 border-b border-pure-white/15">
          <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-10 h-10 rounded-xl bg-pure-white p-1 object-contain shadow-ocean-sm shrink-0">
          <div class="flex flex-col">
            <span class="font-headline text-label-lg text-pure-white tracking-tight whitespace-nowrap">{{ strtoupper(Auth::user()->role) }} PANEL</span>
            <span class="font-label text-[11px] text-brand-orange uppercase tracking-wider whitespace-nowrap">Portal Internal • Nafira</span>
          </div>
        </a>

        <nav aria-label="Menu Portal {{ Auth::user()->role }}" class="flex flex-col gap-1.5">
          <a href="{{ route(Auth::user()->dashboardRouteName()) }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-brand-orange text-charcoal-text shadow-sky-glow">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">dashboard</span>
            <span class="font-label text-label-sm whitespace-nowrap">Dashboard</span>
          </a>
          <a href="{{ route('armada.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-brand-orange shrink-0" aria-hidden="true">directions_bus</span>
            <span class="font-label text-label-sm whitespace-nowrap">Katalog Armada</span>
          </a>
          <a href="{{ route('kalender.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-brand-orange shrink-0" aria-hidden="true">calendar_month</span>
            <span class="font-label text-label-sm whitespace-nowrap">Kalender Jadwal</span>
          </a>
          <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-brand-orange shrink-0" aria-hidden="true">public</span>
            <span class="font-label text-label-sm whitespace-nowrap">Lihat Beranda</span>
          </a>
        </nav>
      </div>

      <div class="pt-5 border-t border-pure-white/15">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-light-error/20 hover:text-pure-white text-left transition-colors duration-state-change cursor-pointer">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
            <span class="font-label text-label-sm">Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="bg-pure-white/95 backdrop-blur-xl border-b border-light-outline-variant shadow-ocean-sm sticky top-0 z-30 px-5 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-1.5 font-label text-label-sm">
          <span class="text-muted-slate">{{ Auth::user()->role }} Panel</span>
          <span class="material-symbols-outlined text-body-md text-muted-slate" aria-hidden="true">chevron_right</span>
          <span class="text-charcoal-text">Dashboard</span>
        </div>
        <div class="flex items-center gap-3">
          <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-charcoal to-light-primary text-brand-orange flex items-center justify-center font-label text-label-sm shadow-ocean-sm shrink-0">
              {{ Auth::user()->initials() }}
            </span>
            <div class="flex flex-col leading-tight">
              <span class="font-label text-label-sm text-charcoal-text">{{ Auth::user()->name }}</span>
              <span class="font-body text-[12px] text-muted-slate">{{ Auth::user()->email }}</span>
            </div>
          </div>
          <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
            @csrf
            <button type="submit" class="px-3.5 py-2 rounded-xl border border-light-outline-variant text-charcoal-text font-label text-label-sm cursor-pointer">Keluar</button>
          </form>
        </div>
      </header>

      <main class="flex-1 p-5 sm:p-6 md:p-8 flex flex-col gap-6">
        @if (session('status'))
          <div role="status" class="rounded-2xl bg-pure-white border border-emerald-text/30 text-emerald-text px-5 py-4 font-label text-label-lg shadow-ocean-sm flex items-center gap-3">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
            <span>{{ session('status') }}</span>
          </div>
        @endif

        <section class="banner-ambient-glow text-pure-white rounded-3xl p-6 sm:p-7 shadow-ocean-md border border-brand-orange/25 flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">{{ $portalCode }}</span>
          <h1 class="font-headline text-headline-lg-mobile sm:text-[30px] text-pure-white leading-tight">{{ $portalTitle }}</h1>
          <p class="font-body text-body-md text-dark-on-surface-variant">
            Hak akses berbasis peran (RBAC) aktif untuk akun <strong class="text-pure-white">{{ Auth::user()->email }}</strong> ({{ Auth::user()->role }}).
          </p>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
          @foreach ($metrics as $metric)
            <article class="bg-pure-white rounded-2xl border border-light-outline-variant p-5 shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change flex items-center gap-4">
              <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-ice-tint text-light-primary shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $metric['icon'] }}</span>
              </span>
              <div class="flex flex-col">
                <span class="font-label text-[11px] text-muted-slate uppercase tracking-wider">{{ $metric['label'] }}</span>
                <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $metric['value'] }}</span>
              </div>
            </article>
          @endforeach
        </section>

        <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 md:p-7 flex flex-col gap-2">
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Status Sistem PO Nafira Trans</span>
          <h2 class="font-headline text-title-lg text-charcoal-text">Database MySQL, Anti Double-Booking &amp; RBAC Aktif</h2>
          <p class="font-body text-body-md text-muted-slate max-w-3xl leading-relaxed">
            Seluruh tabel operasional, autentikasi multi-peran (Pelanggan, Karyawan, Admin, Owner), katalog armada, kalender ketersediaan, pemesanan anti double-booking, pembayaran Midtrans, dan Panel Admin Operasional telah aktif.
          </p>
        </section>
      </main>
    </div>

  </div>
@endsection
