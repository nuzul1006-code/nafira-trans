@extends('layouts.nafira')

@section('title', 'Daftar Akun Pelanggan — Nafira Trans')
@section('body_class', 'bg-ocean-deep text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen hero-ambient-glow flex flex-col items-center justify-center p-5 sm:p-6 md:p-10 relative overflow-hidden">
    <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>

    <div class="w-full max-w-5xl flex flex-col gap-5 relative z-10">
      <x-auth-header />

      <!-- Main Split Bento Card -->
      <main class="w-full bg-pure-white rounded-3xl shadow-ocean-lg ring-1 ring-brand-orange/25 p-3 md:p-4 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">
        <x-auth-photo-panel
          subheadline="Reservasi Cepat & Anti Double-Booking"
          headline="Mulai Rencanakan Perjalanan Rombongan Anda"
          description="Daftar gratis untuk cek ketersediaan 6 unit armada secara real-time, pesan bus pariwisata, dan akses layanan darurat perjalanan."
          minHeight="lg:min-h-[620px]"
        />

        <!-- Right Form Panel -->
        <section class="lg:col-span-6 flex flex-col justify-center p-4 sm:p-6 lg:px-9 gap-4">
          <!-- Modern Segmented Auth Switcher (Masuk | Daftar) -->
          <div class="grid grid-cols-2 gap-1.5 p-1.5 rounded-2xl bg-soft-gray border border-light-outline-variant font-nav">
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl text-muted-slate hover:text-charcoal-text hover:bg-pure-white/80 text-[13.5px] font-medium transition-all duration-state-change">
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">login</span>
              <span>Masuk</span>
            </a>
            <span aria-current="page" class="inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl bg-gradient-to-r from-charcoal to-light-primary text-pure-white text-[13.5px] font-semibold shadow-ocean-sm">
              <span class="material-symbols-outlined text-[17px] text-brand-orange" aria-hidden="true">person_add</span>
              <span>Daftar Baru</span>
            </span>
          </div>

          <div class="flex flex-col gap-1">
            <span class="font-nav text-[11px] font-semibold text-light-primary uppercase tracking-[0.18em]">REGISTRASI PELANGGAN</span>
            <h1 class="font-headline text-[26px] sm:text-[28px] leading-[34px] text-charcoal-text">Daftar Akun Baru</h1>
            <p class="font-body text-body-md text-muted-slate text-pretty">Buat akun pelanggan Nafira Trans untuk kemudahan reservasi bus pariwisata.</p>
          </div>

          @if ($errors->any())
            <div role="alert" class="rounded-xl bg-light-error/10 text-light-error px-4 py-3 font-body text-body-md border border-light-error/25 flex items-center gap-2">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
              <span>{{ $errors->first() }}</span>
            </div>
          @endif

          <form method="POST" action="{{ route('register.submit') }}" class="flex flex-col gap-3.5">
            @csrf

            <!-- Nama Lengkap -->
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-sm text-charcoal-text">Nama Lengkap</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">person</span>
                <input
                  type="text"
                  name="name"
                  value="{{ old('name') }}"
                  required
                  autocomplete="name"
                  placeholder="Contoh: Budi Santoso"
                  class="w-full rounded-xl border {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                >
              </div>
              @error('name')
                <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <!-- Email -->
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-sm text-charcoal-text">Email</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
                <input
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  required
                  autocomplete="email"
                  placeholder="nama@email.com"
                  class="w-full rounded-xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                >
              </div>
              @error('email')
                <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <!-- Nomor HP / WhatsApp -->
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-sm text-charcoal-text">Nomor HP / WhatsApp</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">call</span>
                <input
                  type="tel"
                  name="no_hp"
                  value="{{ old('no_hp') }}"
                  required
                  autocomplete="tel"
                  placeholder="081234567890"
                  class="w-full rounded-xl border {{ $errors->has('no_hp') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-4 py-3 font-mono text-mono-md text-charcoal-text placeholder:text-muted-slate/75 tabular-nums transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                >
              </div>
              @error('no_hp')
                <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <!-- Kata Sandi & Konfirmasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
              <div class="flex flex-col gap-1.5">
                <label for="reg-password" class="font-label text-label-sm text-charcoal-text">Kata Sandi</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                  <input
                    id="reg-password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Min. 8 karakter"
                    class="w-full rounded-xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-10 pr-10 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                  >
                  <button type="button" data-toggle-target="reg-password" aria-label="Tampilkan kata sandi" class="absolute right-2 w-8 h-8 rounded-lg inline-flex items-center justify-center text-muted-slate hover:text-charcoal-text hover:bg-ice-tint transition-colors duration-state-change cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="reg-password-confirm" class="font-label text-label-sm text-charcoal-text">Konfirmasi Kata Sandi</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                  <input
                    id="reg-password-confirm"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi"
                    class="w-full rounded-xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-10 pr-10 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                  >
                  <button type="button" data-toggle-target="reg-password-confirm" aria-label="Tampilkan konfirmasi kata sandi" class="absolute right-2 w-8 h-8 rounded-lg inline-flex items-center justify-center text-muted-slate hover:text-charcoal-text hover:bg-ice-tint transition-colors duration-state-change cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>
            </div>
            @error('password')
              <span class="font-label text-label-sm text-light-error -mt-1.5">{{ $message }}</span>
            @enderror

            <!-- Primary CTA -->
            <button type="submit" class="group w-full mt-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-charcoal via-light-primary to-light-primary hover:brightness-110 text-pure-white font-nav text-[14.5px] font-semibold tracking-[0.015em] transition-all duration-state-change active:scale-[0.98] shadow-ocean-md hover:shadow-sky-glow cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange focus-visible:ring-offset-2">
              <span>Daftar Sekarang</span>
              <span class="material-symbols-outlined text-[19px] text-brand-orange transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </button>

            <!-- Divider -->
            <div class="flex items-center gap-3 my-0.5" role="separator" aria-label="atau">
              <div class="flex-1 h-px bg-light-outline-variant"></div>
              <span class="font-nav text-[12px] font-medium text-muted-slate">atau daftar cepat</span>
              <div class="flex-1 h-px bg-light-outline-variant"></div>
            </div>

            <!-- Google OAuth Link -->
            <a href="{{ route('auth.google', ['from' => 'register']) }}" class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-pure-white hover:bg-soft-gray border border-light-outline-variant hover:border-light-primary text-charcoal-text font-nav text-[14px] font-semibold shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change active:scale-[0.98]">
              <x-google-icon />
              <span>Daftar dengan Google</span>
            </a>
          </form>

          <!-- Bottom Login Link -->
          <div class="pt-4 border-t border-light-outline-variant text-center">
            <p class="font-body text-body-md text-muted-slate">
              Sudah punya akun?
              <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:text-charcoal hover:underline ml-1">Masuk di sini</a>
            </p>
          </div>
        </section>
      </main>
    </div>

  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      document.querySelectorAll('[data-toggle-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var input = document.getElementById(btn.getAttribute('data-toggle-target'));
          if (!input) return;
          var isHidden = input.type === 'password';
          input.type = isHidden ? 'text' : 'password';
          btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
          var icon = btn.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = isHidden ? 'visibility_off' : 'visibility';
        });
      });
    })();
  </script>
@endpush
