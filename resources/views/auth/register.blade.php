@extends('layouts.nafira')

@section('title', 'Daftar Akun Pelanggan — Nafira Trans')
@section('body_class', 'bg-charcoal text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col items-center justify-center p-6 md:p-10 relative overflow-hidden" style="background: radial-gradient(circle at top right, rgba(88,197,254,0.20), transparent 52%), radial-gradient(circle at bottom left, rgba(63,166,171,0.14), transparent 45%), #19475F;">

    <div class="w-full max-w-5xl flex flex-col gap-gutter-lg relative z-10">
      <x-auth-header />

      <!-- Main Split Card -->
      <main class="w-full bg-pure-white rounded-2xl shadow-2xl border border-light-outline-variant p-3 md:p-4 grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
        <x-auth-photo-panel
          subheadline="Reservasi Cepat & Anti Double-Booking"
          headline="Mulai Rencanakan Perjalanan Rombongan Anda"
          description="Daftar gratis untuk cek ketersediaan 6 unit armada secara real-time, pesan bus pariwisata, dan akses layanan darurat perjalanan."
          minHeight="lg:min-h-[620px]"
        />

        <!-- Right Form Panel -->
        <section class="lg:col-span-6 flex flex-col justify-center p-4 md:p-8 lg:px-10 gap-gutter-lg">
          <div class="flex flex-col gap-gutter-sm">
            <h1 class="font-headline text-headline-md text-charcoal-text">Daftar Akun Baru</h1>
            <p class="font-body text-body-md text-muted-slate text-pretty">Buat akun pelanggan Nafira Trans untuk kemudahan reservasi bus pariwisata.</p>
          </div>

          @if ($errors->any())
            <div role="alert" class="rounded-lg bg-light-error/10 text-light-error px-4 py-3 font-body text-body-md border border-light-error/25">
              {{ $errors->first() }}
            </div>
          @endif

          <form method="POST" action="{{ route('register.submit') }}" class="flex flex-col gap-gutter-md">
            @csrf

            <!-- Nama Lengkap -->
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-charcoal-text">Nama Lengkap</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-4 pointer-events-none" aria-hidden="true">person</span>
                <input
                  type="text"
                  name="name"
                  value="{{ old('name') }}"
                  required
                  autocomplete="name"
                  placeholder="Contoh: Budi Santoso"
                  class="w-full rounded-md border {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate focus:bg-pure-white focus:border-brand-orange focus:ring-brand-orange"
                >
              </div>
              @error('name')
                <span class="text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <!-- Email -->
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-charcoal-text">Email</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-4 pointer-events-none" aria-hidden="true">mail</span>
                <input
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  required
                  autocomplete="email"
                  placeholder="nama@email.com"
                  class="w-full rounded-md border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate focus:bg-pure-white focus:border-brand-orange focus:ring-brand-orange"
                >
              </div>
              @error('email')
                <span class="text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <!-- Nomor HP / WhatsApp -->
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-charcoal-text">Nomor HP / WhatsApp</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-4 pointer-events-none" aria-hidden="true">call</span>
                <input
                  type="tel"
                  name="no_hp"
                  value="{{ old('no_hp') }}"
                  required
                  autocomplete="tel"
                  placeholder="081234567890"
                  class="w-full rounded-md border {{ $errors->has('no_hp') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate tabular-nums focus:bg-pure-white focus:border-brand-orange focus:ring-brand-orange"
                >
              </div>
              @error('no_hp')
                <span class="text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <!-- Kata Sandi & Konfirmasi Kata Sandi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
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
                    class="w-full rounded-md border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray pl-10 pr-10 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate focus:bg-pure-white focus:border-brand-orange focus:ring-brand-orange"
                  >
                  <button type="button" data-toggle-target="reg-password" aria-label="Tampilkan kata sandi" class="absolute right-2.5 p-1 rounded-full text-muted-slate hover:text-charcoal-text transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <div class="flex flex-col gap-gutter-xs">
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
                    class="w-full rounded-md border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray pl-10 pr-10 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate focus:bg-pure-white focus:border-brand-orange focus:ring-brand-orange"
                  >
                  <button type="button" data-toggle-target="reg-password-confirm" aria-label="Tampilkan konfirmasi kata sandi" class="absolute right-2.5 p-1 rounded-full text-muted-slate hover:text-charcoal-text transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>
            </div>
            @error('password')
              <span class="text-label-sm text-light-error -mt-2">{{ $message }}</span>
            @enderror

            <!-- Primary CTA -->
            <button type="submit" class="w-full mt-2 inline-flex items-center justify-center gap-gutter-sm px-6 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg transition-colors duration-state-change shadow-sm">
              <span>Daftar Sekarang</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </button>

            <!-- Divider -->
            <div class="flex items-center gap-gutter-md my-1" role="separator" aria-label="atau">
              <div class="flex-1 h-px bg-light-outline-variant"></div>
              <span class="font-label text-label-sm text-muted-slate">atau</span>
              <div class="flex-1 h-px bg-light-outline-variant"></div>
            </div>

            <!-- Google OAuth Link -->
            <a href="{{ route('auth.google', ['from' => 'register']) }}" class="w-full inline-flex items-center justify-center gap-gutter-sm px-6 py-3.5 rounded-full bg-pure-white hover:bg-soft-gray border border-light-outline-variant text-charcoal-text font-label text-label-lg transition-colors duration-state-change">
              <x-google-icon />
              <span>Daftar dengan Google</span>
            </a>
          </form>

          <!-- Bottom Login Link -->
          <div class="pt-4 border-t border-light-outline-variant text-center">
            <p class="font-body text-body-md text-muted-slate">
              Sudah punya akun?
              <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:text-brand-orange-hover hover:underline ml-1">Masuk di sini</a>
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
          var icon = btn.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = isHidden ? 'visibility_off' : 'visibility';
        });
      });
    })();
  </script>
@endpush
