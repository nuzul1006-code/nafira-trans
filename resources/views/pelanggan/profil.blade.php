@extends('layouts.nafira')

@section('title', 'Profil Pelanggan — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="profil" />

    <!-- COMPACT OCEAN NAVY PROFILE HERO -->
    <section class="relative hero-ambient-glow text-pure-white pt-9 pb-20 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-7xl mx-auto px-page-margin">
        <nav aria-label="Breadcrumb" class="hero-breadcrumb mb-5">
          <a href="{{ route('pelanggan.dashboard') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">dashboard</span>
            <span>Portal Pelanggan</span>
          </a>
          <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
          <span class="text-pure-white font-semibold">Profil Saya</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-orange to-light-primary text-charcoal-text flex items-center justify-center font-headline text-headline-md shadow-sky-glow shrink-0">
              {{ $user->initials() }}
            </div>
            <div>
              <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">AKUN &amp; KEAMANAN</span>
              <h1 class="font-headline text-headline-lg-mobile sm:text-[32px] text-pure-white leading-tight">Profil Saya</h1>
              <p class="font-body text-body-md text-dark-on-surface-variant">
                {{ $user->role }} • Bergabung sejak {{ $user->created_at?->translatedFormat('F Y') ?? '2026' }}
              </p>
            </div>
          </div>

          <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm self-start sm:self-center shadow-ocean-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
            <span>Akun Aktif</span>
          </span>
        </div>
      </div>
    </section>

    <main id="profil-saya" class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10 flex flex-col gap-6">

      @if (session('status'))
        <div role="status" class="rounded-2xl bg-pure-white border border-emerald-text/30 text-emerald-text px-5 py-4 font-label text-label-lg flex items-center gap-3 shadow-ocean-sm">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div role="alert" class="rounded-2xl bg-pure-white border border-light-error/35 text-light-error px-5 py-4 font-body text-body-md shadow-ocean-sm flex items-center gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        <!-- Left Column: Profil Saya + Ubah Kata Sandi (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
          <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-6 md:p-8 flex flex-col gap-6">
            <div class="pb-4 border-b border-light-outline-variant">
              <h2 class="font-headline text-title-lg text-charcoal-text">Informasi Pribadi</h2>
              <p class="font-body text-body-md text-muted-slate">Pastikan email dan nomor WhatsApp aktif untuk pengiriman E-Invoice PDF serta koordinasi penjemputan.</p>
            </div>

            <!-- Update Profile Form -->
            <form method="POST" action="{{ route('pelanggan.profil.update') }}" class="flex flex-col gap-6">
              @csrf
              @method('PUT')

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5 md:col-span-2">
                  <label for="nama-lengkap" class="font-label text-label-sm text-charcoal-text">Nama Lengkap</label>
                  <input id="nama-lengkap" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 outline-none">
                  @error('name')
                    <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                  <label for="email-pelanggan" class="font-label text-label-sm text-charcoal-text">Email</label>
                  <input id="email-pelanggan" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 outline-none">
                  @error('email')
                    <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                  <label for="nomor-hp" class="font-label text-label-sm text-charcoal-text">Nomor HP / WhatsApp</label>
                  <input id="nomor-hp" name="no_hp" type="tel" value="{{ old('no_hp', $user->no_hp) }}" required placeholder="081234567890" class="w-full rounded-xl border {{ $errors->has('no_hp') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-mono text-mono-md text-charcoal-text tabular-nums transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 outline-none">
                  @error('no_hp')
                    <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <!-- Status Terhubung dengan Google -->
              <div class="pt-5 border-t border-light-outline-variant flex flex-col gap-3">
                <h3 class="font-title text-title-md text-charcoal-text">Koneksi Akun Google</h3>
                <div class="rounded-2xl border border-light-outline-variant bg-soft-gray p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                  <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-pure-white border border-light-outline-variant flex items-center justify-center shrink-0 shadow-ocean-sm">
                      <x-google-icon />
                    </span>
                    <div>
                      <p class="font-label text-label-lg text-charcoal-text">
                        {{ $user->google_id ? 'Akun Google Terhubung' : 'Belum Terhubung ke Google' }}
                      </p>
                      <p class="font-body text-body-md text-muted-slate">{{ $user->email }}</p>
                    </div>
                  </div>
                  @if ($user->google_id)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm self-start sm:self-center">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                      <span>Terhubung</span>
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-ice-tint text-ocean-navy font-label text-label-sm self-start sm:self-center">
                      <span>Login Email/Sandi</span>
                    </span>
                  @endif
                </div>
              </div>

              <!-- Submit Row -->
              <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center gap-2 bg-light-primary hover:bg-ocean-teal-hover text-pure-white px-6 py-3 rounded-xl shadow-ocean-md transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                  <span class="font-label text-label-lg">Simpan Profil</span>
                </button>
              </div>
            </form>
          </section>

          <!-- Ubah Kata Sandi -->
          <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 md:p-8 flex flex-col gap-5">
            <div class="pb-4 border-b border-light-outline-variant">
              <h2 class="font-headline text-title-lg text-charcoal-text">Ubah Kata Sandi</h2>
              <p class="font-body text-body-md text-muted-slate">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('pelanggan.profil.password') }}" class="flex flex-col gap-5">
              @csrf
              @method('PUT')

              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                  <label for="sandi-lama" class="font-label text-label-sm text-charcoal-text">Kata Sandi Lama</label>
                  <input id="sandi-lama" name="current_password" type="password" required placeholder="••••••••" class="w-full rounded-xl border {{ $errors->has('current_password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 outline-none">
                  @error('current_password')
                    <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                  <label for="sandi-baru" class="font-label text-label-sm text-charcoal-text">Kata Sandi Baru</label>
                  <input id="sandi-baru" name="password" type="password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 outline-none">
                  @error('password')
                    <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                  <label for="konfirmasi-sandi" class="font-label text-label-sm text-charcoal-text">Konfirmasi Kata Sandi</label>
                  <input id="konfirmasi-sandi" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 outline-none">
                </div>
              </div>

              <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center gap-2 bg-charcoal hover:bg-charcoal-elevated text-pure-white px-6 py-3 rounded-xl shadow-ocean-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                  <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">lock_reset</span>
                  <span class="font-label text-label-lg">Perbarui Kata Sandi</span>
                </button>
              </div>
            </form>
          </section>
        </div>

        <!-- Right Column: Sticky Quick Account Shortcuts (4 cols) -->
        <aside class="lg:col-span-4 lg:sticky lg:top-24">
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-title-md text-charcoal-text">Pintasan Akun</h2>
            <div class="flex flex-col gap-2.5">
              <a href="{{ route('pelanggan.pemesanan.create') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-brand-orange/45 bg-ice-tint hover:bg-brand-orange/20 transition-all duration-state-change">
                <div class="flex items-center gap-3">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">add_circle</span>
                  <span class="font-label text-label-sm text-ocean-navy">Buat Pemesanan Baru</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-light-primary transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">chevron_right</span>
              </a>
              <a href="{{ route('pelanggan.pemesanan.index') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-light-outline-variant hover:border-light-primary hover:bg-soft-gray transition-all duration-state-change">
                <div class="flex items-center gap-3">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">receipt_long</span>
                  <span class="font-label text-label-sm text-charcoal-text">Riwayat Pemesanan</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-muted-slate transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">chevron_right</span>
              </a>
              <a href="{{ route('pelanggan.dashboard') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-light-outline-variant hover:border-light-primary hover:bg-soft-gray transition-all duration-state-change">
                <div class="flex items-center gap-3">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">dashboard</span>
                  <span class="font-label text-label-sm text-charcoal-text">Portal Pelanggan</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-muted-slate transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">chevron_right</span>
              </a>
              <a href="{{ route('armada.index') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-light-outline-variant hover:border-light-primary hover:bg-soft-gray transition-all duration-state-change">
                <div class="flex items-center gap-3">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">directions_bus</span>
                  <span class="font-label text-label-sm text-charcoal-text">Katalog Armada (6 Unit)</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-muted-slate transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">chevron_right</span>
              </a>
              <a href="{{ route('kalender.index') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-light-outline-variant hover:border-light-primary hover:bg-soft-gray transition-all duration-state-change">
                <div class="flex items-center gap-3">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">calendar_month</span>
                  <span class="font-label text-label-sm text-charcoal-text">Kalender Ketersediaan</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-muted-slate transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">chevron_right</span>
              </a>
            </div>
          </div>
        </aside>

      </div>
    </main>

    <x-footer />
  </div>
@endsection
