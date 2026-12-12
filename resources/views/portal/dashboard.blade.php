@extends('layouts.nafira')

@section('title', $portalTitle . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <header class="bg-charcoal text-pure-white border-b border-dark-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin py-4 flex flex-wrap items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}">
          <x-brand-badge subtitle="PORTAL INTERNAL • {{ strtoupper(Auth::user()->role) }}" size="sm" />
        </a>
        <div class="flex items-center gap-gutter-sm">
          <span class="px-3.5 py-1.5 rounded-full bg-charcoal-elevated border border-dark-outline-variant font-label text-label-sm text-pure-white">
            {{ Auth::user()->name }} ({{ Auth::user()->role }})
          </span>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-pure-white text-charcoal-text hover:bg-soft-gray font-label text-label-sm">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
              <span>Keluar</span>
            </button>
          </form>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-10 flex flex-col gap-gutter-xl">
      @if (session('status'))
        <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-5 py-4 font-label text-label-lg border border-emerald-text/20">
          {{ session('status') }}
        </div>
      @endif

      <section class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">{{ $portalCode }}</span>
        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text">{{ $portalTitle }}</h1>
        <p class="font-body text-body-lg text-muted-slate">
          Hak akses berbasis peran (RBAC) aktif untuk akun <strong>{{ Auth::user()->email }}</strong>.
        </p>
      </section>

      <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        @foreach ($metrics as $metric)
          <article class="bg-pure-white rounded-2xl border border-light-outline-variant p-5 shadow-sm flex items-center gap-gutter-md">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-light-secondary-container text-light-primary shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $metric['icon'] }}</span>
            </span>
            <div class="flex flex-col">
              <span class="font-body text-body-md text-muted-slate">{{ $metric['label'] }}</span>
              <span class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $metric['value'] }}</span>
            </div>
          </article>
        @endforeach
      </section>

      <section class="bg-charcoal text-pure-white rounded-2xl p-6 md:p-8 flex flex-col gap-gutter-sm">
        <span class="font-label text-label-sm text-dark-primary uppercase tracking-wider">RPL Sprint 1 &amp; MPTI Tahap 3</span>
        <h2 class="font-headline text-title-lg text-pure-white">Fondasi Database 10 Tabel &amp; RBAC Sudah Aktif</h2>
        <p class="font-body text-body-md text-dark-on-surface-variant max-w-3xl">
          Seluruh tabel ERD, autentikasi multi-peran (Pelanggan, Karyawan, Admin, Owner), katalog armada, detail bus, dan kalender ketersediaan telah berjalan. Modul manajemen lengkap Admin, Karyawan, dan Laporan Owner akan ditambahkan pada tahap implementasi berikutnya.
        </p>
      </section>
    </main>

    <x-footer />
  </div>
@endsection
