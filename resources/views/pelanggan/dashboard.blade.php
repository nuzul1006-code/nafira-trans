@extends('layouts.nafira')

@section('title', 'Portal Pelanggan — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="dashboard" />

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-10 flex flex-col gap-gutter-xl">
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

        <div class="flex flex-wrap gap-gutter-sm">
          <a href="{{ route('pelanggan.profil') }}" class="inline-flex items-center gap-gutter-xs px-5 py-3 rounded-full border border-light-outline-variant bg-soft-gray hover:border-brand-orange text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">manage_accounts</span>
            <span>Kelola Profil</span>
          </a>
          <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-sm px-6 py-3 rounded-full bg-whatsapp hover:bg-emerald-text text-pure-white font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
            <span>Konsultasi via WhatsApp</span>
          </a>
        </div>
      </section>

      <!-- Stage Progress Info -->
      <section class="bg-charcoal text-pure-white rounded-2xl p-6 md:p-8 flex flex-col gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-brand-orange text-title-lg" aria-hidden="true">directions_bus</span>
          <span class="font-label text-label-sm text-dark-primary uppercase tracking-wider">RPL Sprint 1 &amp; MPTI Implementasi Tahap 3</span>
        </div>
        <h2 class="font-headline text-title-lg text-pure-white">Katalog, Detail Armada, Kalender Ketersediaan &amp; Profil Akun Aktif</h2>
        <p class="font-body text-body-md text-dark-on-surface-variant max-w-3xl">
          Basis data 10 tabel ERD, katalog 6 armada, detail unit, kalender jadwal real-time, serta profil &amp; autentikasi multi-role sudah siap. Pada Sprint 2 berikutnya akan ditambahkan Form Pemesanan Online (anti double-booking) dan Riwayat Pemesanan.
        </p>
        <div class="flex flex-wrap gap-gutter-sm pt-1">
          <a href="{{ route('armada.index') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-brand-orange hover:bg-brand-orange-hover text-pure-white font-label text-label-sm">
            <span>Jelajahi Katalog Armada</span>
          </a>
          <a href="{{ route('kalender.index') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-pure-white text-charcoal-text hover:bg-soft-gray font-label text-label-sm">
            <span>Cek Kalender Ketersediaan</span>
          </a>
        </div>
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
              <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <span class="font-title text-title-md text-charcoal-text tabular-nums">{{ $bus->formattedTarif() }}<span class="text-body-md text-muted-slate font-body">/hari</span></span>
                <a href="{{ route('armada.show', $bus) }}" class="px-3.5 py-1.5 rounded-full bg-soft-gray hover:bg-brand-orange hover:text-pure-white text-charcoal-text font-label text-label-sm transition-colors duration-state-change">Detail</a>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    </main>

    <x-footer />
  </div>
@endsection
