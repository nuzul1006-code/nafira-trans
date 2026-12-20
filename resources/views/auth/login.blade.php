@extends('layouts.nafira')

@section('title', 'Masuk Pelanggan — Nafira Trans')
@section('body_class', 'bg-ocean-deep text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen hero-ambient-glow flex flex-col items-center justify-center p-5 sm:p-6 md:p-10 relative overflow-hidden">
    <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>

    <div class="w-full max-w-5xl flex flex-col gap-5 relative z-10">
      <x-auth-header />

      <!-- Main Split Card -->
      <main class="w-full bg-pure-white rounded-3xl shadow-ocean-lg border border-pure-white/30 p-3 md:p-4 grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <x-auth-photo-panel />

        <!-- Right Form Panel -->
        <section class="lg:col-span-6 flex flex-col justify-center p-4 md:p-7 lg:px-9 gap-6">
          <div class="flex flex-col gap-1.5">
            <span class="font-label text-label-sm text-light-primary uppercase tracking-widest">AKSES PELANGGAN</span>
            <h1 class="font-headline text-[28px] leading-[34px] text-charcoal-text">Masuk Akun Pelanggan</h1>
            <p class="font-body text-body-md text-muted-slate text-pretty">Masuk untuk memesan armada, memantau status pembayaran, dan mengakses E-Invoice resmi Nafira Trans.</p>
          </div>

          @if (session('status'))
            <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-4 py-3 font-body text-body-md border border-emerald-text/20 flex items-center gap-2">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
              <span>{{ session('status') }}</span>
            </div>
          @endif

          @if ($errors->any())
            <div role="alert" class="rounded-xl bg-light-error/10 text-light-error px-4 py-3 font-body text-body-md border border-light-error/25 flex items-center gap-2">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
              <span>{{ $errors->first() }}</span>
            </div>
          @endif

          <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-4">
            @csrf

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

            <!-- Kata Sandi -->
            <div class="flex flex-col gap-1.5">
              <label for="login-password" class="font-label text-label-sm text-charcoal-text">Kata Sandi</label>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                <input
                  id="login-password"
                  name="password"
                  type="password"
                  required
                  autocomplete="current-password"
                  placeholder="Masukkan kata sandi"
                  class="w-full rounded-xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-12 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                >
                <button type="button" data-toggle-target="login-password" aria-label="Tampilkan kata sandi" class="absolute right-2.5 w-9 h-9 rounded-lg inline-flex items-center justify-center text-muted-slate hover:text-charcoal-text hover:bg-ice-tint transition-colors duration-state-change cursor-pointer">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                </button>
              </div>
              @error('password')
                <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </div>

            <!-- Remember me & Forgot password -->
            <div class="flex items-center justify-between gap-2 pt-0.5">
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="w-4 h-4 rounded border-light-outline-variant text-light-primary focus:ring-brand-orange cursor-pointer">
                <span class="font-body text-body-md text-charcoal-text">Ingat saya</span>
              </label>
              <a href="{{ route('password.request') }}" class="font-label text-label-sm text-light-primary hover:text-charcoal hover:underline transition-colors duration-state-change">Lupa Kata Sandi?</a>
            </div>

            <!-- Primary CTA -->
            <button type="submit" class="group w-full mt-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg transition-all duration-state-change active:scale-[0.98] shadow-ocean-md cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange focus-visible:ring-offset-2">
              <span>Masuk</span>
              <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </button>

            <!-- Divider -->
            <div class="flex items-center gap-3 my-1" role="separator" aria-label="atau">
              <div class="flex-1 h-px bg-light-outline-variant"></div>
              <span class="font-label text-label-sm text-muted-slate">atau</span>
              <div class="flex-1 h-px bg-light-outline-variant"></div>
            </div>

            <!-- Google OAuth Link -->
            <a href="{{ route('auth.google', ['from' => 'login']) }}" class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-pure-white hover:bg-soft-gray border border-light-outline-variant hover:border-light-primary text-charcoal-text font-label text-label-lg transition-all duration-state-change active:scale-[0.98]">
              <x-google-icon />
              <span>Masuk dengan Google</span>
            </a>
          </form>

          <!-- Bottom Register Link -->
          <div class="pt-4 border-t border-light-outline-variant text-center flex flex-col gap-1.5">
            <p class="font-body text-body-md text-muted-slate">
              Belum punya akun?
              <a href="{{ route('register') }}" class="font-label text-label-lg text-light-primary hover:text-charcoal hover:underline ml-1">Daftar Sekarang</a>
            </p>
            <p class="font-body text-label-sm text-muted-slate">
              Staf / Admin / Owner?
              <a href="{{ route('staff.login') }}" class="font-label text-label-sm text-charcoal-text hover:text-light-primary hover:underline ml-1">Masuk Portal Internal</a>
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
