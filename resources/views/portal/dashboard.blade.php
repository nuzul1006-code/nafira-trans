@extends('layouts.nafira')

@section('title', $portalTitle . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col lg:flex-row">

    <!-- Dark Ocean Navy Sidebar -->
    <aside class="w-full lg:w-72 bg-charcoal text-pure-white flex flex-col justify-between p-6 shrink-0">
      <div class="flex flex-col gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm pb-4 border-b border-dark-outline-variant">
          <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-9 h-9 rounded-lg bg-pure-white p-0.5 object-contain shrink-0">
          <div class="flex flex-col">
            <span class="font-headline text-label-lg text-pure-white whitespace-nowrap">{{ strtoupper(Auth::user()->role) }} PANEL</span>
            <span class="font-label text-label-sm text-brand-orange whitespace-nowrap">Portal Internal • Nafira</span>
          </div>
        </a>

        <nav aria-label="Menu Portal {{ Auth::user()->role }}" class="flex flex-col gap-gutter-xs">
          <a href="{{ route(Auth::user()->dashboardRouteName()) }}" class="flex items-center gap-gutter-sm px-4 py-2.5 rounded-xl bg-light-primary text-pure-white">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">dashboard</span>
            <span class="font-label text-label-lg whitespace-nowrap">Dashboard</span>
          </a>
          <a href="{{ route('armada.index') }}" class="flex items-center gap-gutter-sm px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-charcoal-elevated">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">directions_bus</span>
            <span class="font-label text-label-lg whitespace-nowrap">Katalog Armada</span>
          </a>
          <a href="{{ route('kalender.index') }}" class="flex items-center gap-gutter-sm px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-charcoal-elevated">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">calendar_month</span>
            <span class="font-label text-label-lg whitespace-nowrap">Kalender Jadwal</span>
          </a>
          <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm px-4 py-2.5 rounded-xl text-dark-on-surface-variant hover:bg-charcoal-elevated">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">public</span>
            <span class="font-label text-label-lg whitespace-nowrap">Lihat Beranda</span>
          </a>
        </nav>
      </div>

      <div class="pt-6 border-t border-dark-outline-variant">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full flex items-center gap-gutter-sm px-4 py-2 rounded-xl text-dark-on-surface-variant hover:bg-charcoal-elevated hover:text-pure-white text-left">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
            <span class="font-label text-label-lg">Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
      <header class="bg-pure-white border-b border-light-outline-variant px-6 py-3.5 flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-xs font-label text-label-sm">
          <span class="text-muted-slate">{{ Auth::user()->role }} Panel</span>
          <span class="text-muted-slate">/</span>
          <span class="text-charcoal-text">Dashboard</span>
        </div>
        <div class="flex items-center gap-gutter-sm">
          <span class="w-9 h-9 rounded-full bg-charcoal text-pure-white flex items-center justify-center font-label text-label-sm shrink-0">
            {{ Auth::user()->initials() }}
          </span>
          <div class="flex flex-col leading-tight">
            <span class="font-label text-label-sm text-charcoal-text">{{ Auth::user()->name }}</span>
            <span class="font-body text-body-md text-muted-slate">{{ Auth::user()->email }}</span>
          </div>
        </div>
      </header>

      <main class="flex-1 p-6 md:p-8 flex flex-col gap-gutter-lg">
        @if (session('status'))
          <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-5 py-4 font-label text-label-lg border border-emerald-text/20">
            {{ session('status') }}
          </div>
        @endif

        <section class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">{{ $portalCode }}</span>
          <h1 class="font-headline text-headline-md text-charcoal-text">{{ $portalTitle }}</h1>
          <p class="font-body text-body-md text-muted-slate">
            Hak akses berbasis peran (RBAC) aktif untuk akun <strong>{{ Auth::user()->email }}</strong> ({{ Auth::user()->role }}).
          </p>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-lg">
          @foreach ($metrics as $metric)
            <article class="bg-pure-white rounded-2xl border border-light-outline-variant p-6 shadow-sm flex items-center gap-gutter-md">
              <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-light-secondary-container text-light-primary shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $metric['icon'] }}</span>
              </span>
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-muted-slate uppercase">{{ $metric['label'] }}</span>
                <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $metric['value'] }}</span>
              </div>
            </article>
          @endforeach
        </section>

        <section class="bg-charcoal banner-ambient-glow text-pure-white rounded-2xl p-6 md:p-8 flex flex-col gap-gutter-sm border border-dark-outline-variant">
          <span class="font-label text-label-sm text-brand-orange uppercase tracking-wider">Status Sistem PO Nafira Trans</span>
          <h2 class="font-headline text-title-lg text-pure-white">Database MySQL, Anti Double-Booking &amp; RBAC Aktif</h2>
          <p class="font-body text-body-md text-dark-on-surface-variant max-w-3xl">
            Seluruh tabel operasional, autentikasi multi-peran (Pelanggan, Karyawan, Admin, Owner), katalog armada, kalender ketersediaan, serta form pemesanan anti double-booking telah aktif. Modul manajemen lengkap Admin, Karyawan, dan Laporan Owner akan ditambahkan pada tahap berikutnya.
          </p>
        </section>
      </main>
    </div>

  </div>
@endsection
