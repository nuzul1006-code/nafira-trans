@extends('layouts.nafira')

@section('title', 'Profil Pelanggan — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="profil" />

    <main id="profil-saya" class="flex-1 max-w-7xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-lg">

      <!-- Page Heading -->
      <div class="flex flex-col gap-gutter-xs max-w-2xl">
        <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Akun &amp; Profil Pelanggan</span>
        <h1 class="font-headline text-headline-md text-charcoal-text">Profil Saya</h1>
        <p class="font-body text-body-lg text-muted-slate">
          Kelola informasi pribadi, status koneksi Google, dan keamanan kata sandi akun Nafira Trans Anda.
        </p>
      </div>

      @if (session('status'))
        <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-5 py-3.5 font-label text-label-lg flex items-center gap-gutter-sm border border-emerald-text/20 shadow-sm">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div role="alert" class="rounded-xl bg-light-error/10 text-light-error px-5 py-3.5 font-body text-body-md border border-light-error/25">
          {{ $errors->first() }}
        </div>
      @endif

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

        <!-- Left Column: Profil Saya + Ubah Kata Sandi -->
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
          <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pb-6 border-b border-light-outline-variant">
              <div class="flex items-center gap-gutter-md">
                <div class="w-16 h-16 rounded-full bg-charcoal text-pure-white flex items-center justify-center font-headline text-title-lg shrink-0">
                  {{ $user->initials() }}
                </div>
                <div>
                  <h2 class="font-headline text-title-lg text-charcoal-text">{{ $user->name }}</h2>
                  <p class="font-body text-body-md text-muted-slate">
                    {{ $user->role }} • Bergabung sejak {{ $user->created_at?->translatedFormat('F Y') ?? '2026' }}
                  </p>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm self-start sm:self-center">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
                <span>Akun Aktif</span>
              </span>
            </div>

            <!-- Update Profile Form -->
            <form method="POST" action="{{ route('pelanggan.profil.update') }}" class="flex flex-col gap-gutter-lg">
              @csrf
              @method('PUT')

              <div class="flex flex-col gap-gutter-md">
                <h3 class="font-headline text-title-md text-charcoal-text">Informasi Pribadi</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                  <div class="flex flex-col gap-gutter-xs md:col-span-2">
                    <label for="nama-lengkap" class="font-label text-label-sm text-charcoal-text">Nama Lengkap</label>
                    <input id="nama-lengkap" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }} bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
                    @error('name')
                      <span class="text-label-sm text-light-error">{{ $message }}</span>
                    @enderror
                  </div>

                  <div class="flex flex-col gap-gutter-xs">
                    <label for="email-pelanggan" class="font-label text-label-sm text-charcoal-text">Email</label>
                    <input id="email-pelanggan" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
                    @error('email')
                      <span class="text-label-sm text-light-error">{{ $message }}</span>
                    @enderror
                  </div>

                  <div class="flex flex-col gap-gutter-xs">
                    <label for="nomor-hp" class="font-label text-label-sm text-charcoal-text">Nomor HP / WhatsApp</label>
                    <input id="nomor-hp" name="no_hp" type="tel" value="{{ old('no_hp', $user->no_hp) }}" required placeholder="081234567890" class="w-full rounded-xl border {{ $errors->has('no_hp') ? 'border-light-error' : 'border-light-outline-variant' }} bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
                    @error('no_hp')
                      <span class="text-label-sm text-light-error">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>

              <!-- Status Terhubung dengan Google -->
              <div class="pt-6 border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                <h3 class="font-headline text-title-md text-charcoal-text">Status Terhubung dengan Google</h3>
                <div class="rounded-xl border border-light-outline-variant bg-soft-gray p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                  <div class="flex items-center gap-gutter-sm">
                    <span class="w-10 h-10 rounded-full bg-pure-white border border-light-outline-variant flex items-center justify-center shrink-0">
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
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-status-amber-bg text-status-amber-text font-label text-label-sm self-start sm:self-center">
                      <span>Login Email/Sandi</span>
                    </span>
                  @endif
                </div>
              </div>

              <!-- Submit Row -->
              <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <p class="font-body text-body-md text-muted-slate">
                  Pastikan nomor WhatsApp aktif untuk menerima E-Invoice dan koordinasi penjemputan.
                </p>
                <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs bg-light-primary hover:bg-brand-orange-hover text-pure-white px-6 py-3 rounded-full shadow-sm transition-colors duration-state-change shrink-0">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                  <span class="font-label text-label-lg">Simpan Profil</span>
                </button>
              </div>
            </form>
          </section>

          <!-- Ubah Kata Sandi -->
          <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-md">
            <div>
              <h3 class="font-headline text-title-md text-charcoal-text">Ubah Kata Sandi</h3>
              <p class="font-body text-body-md text-muted-slate">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('pelanggan.profil.password') }}" class="flex flex-col gap-gutter-md">
              @csrf
              @method('PUT')

              <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                  <label for="sandi-lama" class="font-label text-label-sm text-charcoal-text">Kata Sandi Lama</label>
                  <input id="sandi-lama" name="current_password" type="password" required placeholder="••••••••" class="w-full rounded-xl border {{ $errors->has('current_password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
                  @error('current_password')
                    <span class="text-label-sm text-light-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="sandi-baru" class="font-label text-label-sm text-charcoal-text">Kata Sandi Baru</label>
                  <input id="sandi-baru" name="password" type="password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
                  @error('password')
                    <span class="text-label-sm text-light-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="konfirmasi-sandi" class="font-label text-label-sm text-charcoal-text">Konfirmasi Kata Sandi</label>
                  <input id="konfirmasi-sandi" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-light-outline-variant bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
                </div>
              </div>

              <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs bg-charcoal hover:bg-charcoal-elevated text-pure-white px-6 py-3 rounded-full shadow-sm transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock_reset</span>
                  <span class="font-label text-label-lg">Perbarui Kata Sandi</span>
                </button>
              </div>
            </form>
          </section>
        </div>

        <!-- Right Column: Quick Account Summary & Shortcuts -->
        <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
            <h3 class="font-headline text-title-md text-charcoal-text">Pintasan Akun</h3>
            <div class="flex flex-col gap-gutter-sm">
              <a href="{{ route('pelanggan.pemesanan.create') }}" class="flex items-center justify-between p-3.5 rounded-xl border border-light-primary/30 bg-light-secondary-container/40 hover:bg-light-secondary-container transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">add_circle</span>
                  <span class="font-label text-label-sm text-charcoal-text">Buat Pemesanan Baru</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">chevron_right</span>
              </a>
              <a href="{{ route('pelanggan.pemesanan.index') }}" class="flex items-center justify-between p-3.5 rounded-xl border border-light-outline-variant hover:bg-soft-gray transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">receipt_long</span>
                  <span class="font-label text-label-sm text-charcoal-text">Riwayat Pemesanan</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">chevron_right</span>
              </a>
              <a href="{{ route('pelanggan.dashboard') }}" class="flex items-center justify-between p-3.5 rounded-xl border border-light-outline-variant hover:bg-soft-gray transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">dashboard</span>
                  <span class="font-label text-label-sm text-charcoal-text">Portal Pelanggan</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">chevron_right</span>
              </a>
              <a href="{{ route('armada.index') }}" class="flex items-center justify-between p-3.5 rounded-xl border border-light-outline-variant hover:bg-soft-gray transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">directions_bus</span>
                  <span class="font-label text-label-sm text-charcoal-text">Katalog Armada (6 Unit)</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">chevron_right</span>
              </a>
              <a href="{{ route('kalender.index') }}" class="flex items-center justify-between p-3.5 rounded-xl border border-light-outline-variant hover:bg-soft-gray transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">calendar_month</span>
                  <span class="font-label text-label-sm text-charcoal-text">Kalender Ketersediaan</span>
                </div>
                <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">chevron_right</span>
              </a>
            </div>
          </div>
        </aside>

      </div>
    </main>

    <x-footer />
  </div>
@endsection
