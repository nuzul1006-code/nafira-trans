@extends('layouts.nafira')

@section('title', 'Portal Pelanggan — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <!-- Top Navbar -->
    <header class="bg-charcoal text-pure-white border-b border-dark-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin py-4 flex flex-wrap items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}">
          <x-brand-badge subtitle="PORTAL PELANGGAN" size="sm" />
        </a>

        <div class="flex items-center gap-gutter-sm">
          <a href="{{ route('home') }}#armada" class="px-4 py-2 rounded-full bg-charcoal-elevated hover:bg-brand-orange text-pure-white font-label text-label-sm transition-colors duration-state-change">
            Lihat Katalog Bus
          </a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-pure-white text-charcoal-text hover:bg-soft-gray font-label text-label-sm transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
              <span>Keluar</span>
            </button>
          </form>
        </div>
      </div>
    </header>

    <main class="max-w-7xl w-full mx-auto px-page-margin py-10 flex flex-col gap-gutter-xl">
      @if (session('status'))
        <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-5 py-4 font-label text-label-lg flex items-center gap-gutter-sm border border-emerald-text/20 shadow-sm">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      <!-- Customer Profile Summary -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant p-6 md:p-8 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-md">
          <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-orange text-pure-white font-headline text-headline-md shrink-0">
            {{ $user->initials() }}
          </span>
          <div class="flex flex-col gap-gutter-xs">
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <h1 class="font-headline text-headline-md text-charcoal-text">Halo, {{ $user->name }}</h1>
              <span class="px-3 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm">{{ $user->role }}</span>
            </div>
            <p class="font-body text-body-md text-muted-slate">
              {{ $user->email }}
              @if ($user->no_hp)
                • {{ $user->no_hp }}
              @endif
            </p>
          </div>
        </div>

        <a href="https://wa.me/6287842877707" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-sm px-6 py-3 rounded-full bg-whatsapp hover:bg-emerald-text text-pure-white font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
          <span>Konsultasi via WhatsApp</span>
        </a>
      </section>

      <!-- Stage Progress Info -->
      <section class="bg-charcoal text-pure-white rounded-2xl p-6 md:p-8 flex flex-col gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-brand-orange text-title-lg" aria-hidden="true">directions_bus</span>
          <span class="font-label text-label-sm text-dark-primary uppercase tracking-wider">Progres Pengembangan Tahap 1</span>
        </div>
        <h2 class="font-headline text-title-lg text-pure-white">Akun Pelanggan Aktif &amp; Siap untuk Modul Pemesanan Berikutnya</h2>
        <p class="font-body text-body-md text-dark-on-surface-variant max-w-3xl">
          Landing page, katalog 6 unit armada, registrasi, login, dan autentikasi akun Google telah aktif. Modul lanjutan sesuai rancangan SRS (Form Pemesanan Anti Double-Booking, Pembayaran Midtrans Snap, E-Invoice PDF Gmail, dan Panic Button GPS) akan ditambahkan pada tahap pengembangan berikutnya.
        </p>
      </section>

      <!-- Quick Fleet Overview -->
      <section class="flex flex-col gap-gutter-md">
        <h2 class="font-headline text-title-lg text-charcoal-text">Armada Tersedia ({{ $buses->count() }} Unit)</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
          @foreach ($buses as $bus)
            <article class="bg-pure-white rounded-xl border border-light-outline-variant p-5 flex flex-col justify-between gap-gutter-md shadow-sm">
              <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-primary font-label text-label-sm">{{ $bus->label_kategori }}</span>
                  <span class="font-mono text-label-sm text-muted-slate">{{ $bus->plat_nomor }}</span>
                </div>
                <h3 class="font-headline text-title-md text-charcoal-text mt-2">{{ $bus->nama_bus }}</h3>
                <p class="font-body text-body-md text-muted-slate">{{ $bus->label_kapasitas }}</p>
              </div>
              <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-title text-title-md text-charcoal-text tabular-nums">{{ $bus->formattedTarif() }}<span class="text-body-md text-muted-slate font-body">/hari</span></span>
                <span class="px-2.5 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm">{{ $bus->status }}</span>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    </main>
  </div>
@endsection
