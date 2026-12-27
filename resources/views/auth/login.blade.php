@extends('layouts.nafira')

@section('title', 'Masuk Pelanggan — Nafira Trans')
@section('body_class', 'bg-ocean-deep text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen hero-ambient-glow flex flex-col items-center justify-center p-5 sm:p-6 md:p-10 relative overflow-hidden">
    <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>

    <div class="w-full max-w-5xl flex flex-col gap-5 relative z-10">
      <x-auth-header />

      <!-- Main Split Bento Card -->
      <main class="w-full bg-pure-white rounded-3xl shadow-ocean-lg ring-1 ring-brand-orange/25 p-3 md:p-4 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">
        <x-auth-photo-panel />

        <!-- Right Form Panel -->
        <section class="lg:col-span-6 flex flex-col justify-center p-4 sm:p-6 lg:px-9 gap-5">
          <!-- Modern Segmented Auth Switcher (Masuk | Daftar) -->
          <div class="grid grid-cols-2 gap-1.5 p-1.5 rounded-2xl bg-soft-gray border border-light-outline-variant font-nav">
            <span aria-current="page" class="inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl bg-gradient-to-r from-charcoal to-light-primary text-pure-white text-[13.5px] font-semibold shadow-ocean-sm">
              <span class="material-symbols-outlined text-[17px] text-brand-orange" aria-hidden="true">login</span>
              <span>Masuk</span>
            </span>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl text-muted-slate hover:text-charcoal-text hover:bg-pure-white/80 text-[13.5px] font-medium transition-all duration-state-change">
              <span class="material-symbols-outlined text-[17px]" aria-hidden="true">person_add</span>
              <span>Daftar Baru</span>
            </a>
          </div>

          <div class="flex flex-col gap-1">
            <span class="font-nav text-[11px] font-semibold text-light-primary uppercase tracking-[0.18em]">PORTAL PELANGGAN</span>
            <h1 class="font-headline text-[26px] sm:text-[28px] leading-[34px] text-charcoal-text">Masuk Akun Pelanggan</h1>
            <p class="font-body text-body-md text-muted-slate text-pretty">Pesan armada, pantau pembayaran Midtrans, dan akses E-Invoice resmi Anda.</p>
          </div>

          @if (session('status'))
            <div role="status" class="rounded-2xl bg-emerald-bg text-emerald-text px-4 py-3 font-body text-body-md border border-emerald-text/25 flex items-center gap-2.5">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
              <span>{{ session('status') }}</span>
            </div>
          @endif

          @if ($errors->any())
            <div role="alert" class="rounded-2xl bg-light-error/10 text-light-error px-4 py-3 font-body text-body-md border border-light-error/25 flex items-center gap-2.5">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
              <span>{{ $errors->first() }}</span>
            </div>
          @endif

          <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-4">
            @csrf

            <!-- Email -->
            <label class="group flex flex-col gap-1.5">
              <span class="font-nav text-[13px] font-semibold text-charcoal-text">Alamat Email</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-[20px] text-muted-slate group-focus-within:text-light-primary absolute left-3.5 pointer-events-none transition-colors" aria-hidden="true">mail</span>
                <input
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  required
                  autocomplete="email"
                  placeholder="nama@email.com"
                  class="w-full rounded-2xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-4 py-3.5 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/70 transition-all duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                >
              </div>
              @error('email')
                <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <!-- Kata Sandi -->
            <div class="group flex flex-col gap-1.5">
              <div class="flex items-center justify-between gap-2">
                <label for="login-password" class="font-nav text-[13px] font-semibold text-charcoal-text">Kata Sandi</label>
                <a href="{{ route('password.request') }}" class="font-nav text-[12.5px] font-semibold text-light-primary hover:text-ocean-deep hover:underline transition-colors">Lupa Kata Sandi?</a>
              </div>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-[20px] text-muted-slate group-focus-within:text-light-primary absolute left-3.5 pointer-events-none transition-colors" aria-hidden="true">lock</span>
                <input
                  id="login-password"
                  name="password"
                  type="password"
                  required
                  autocomplete="current-password"
                  placeholder="Masukkan kata sandi"
                  class="w-full rounded-2xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-12 py-3.5 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/70 transition-all duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                >
                <button type="button" data-toggle-target="login-password" aria-label="Tampilkan kata sandi" class="absolute right-1.5 w-11 h-11 rounded-xl inline-flex items-center justify-center text-muted-slate hover:text-charcoal-text hover:bg-ice-tint transition-colors duration-state-change cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                </button>
              </div>
              @error('password')
                <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
              @enderror
            </div>

            <!-- Remember me -->
            <label class="inline-flex items-center gap-2.5 cursor-pointer w-fit">
              <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="w-4 h-4 rounded border-light-outline-variant text-light-primary focus:ring-brand-orange cursor-pointer">
              <span class="font-body text-body-md text-charcoal-text">Ingat sesi saya di perangkat ini</span>
            </label>

            <!-- Primary CTA -->
            <button type="submit" class="group w-full mt-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-charcoal via-light-primary to-light-primary hover:brightness-110 text-pure-white font-nav text-[14.5px] font-semibold tracking-[0.015em] transition-all duration-state-change active:scale-[0.98] shadow-ocean-md hover:shadow-sky-glow cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange focus-visible:ring-offset-2">
              <span>Masuk Sekarang</span>
              <span class="material-symbols-outlined text-[19px] text-brand-orange transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </button>

            <!-- Divider -->
            <div class="flex items-center gap-3 my-0.5" role="separator" aria-label="atau">
              <div class="flex-1 h-px bg-light-outline-variant"></div>
              <span class="font-nav text-[12px] font-medium text-muted-slate">atau masuk cepat</span>
              <div class="flex-1 h-px bg-light-outline-variant"></div>
            </div>

            <!-- Google OAuth Button -->
            <a href="{{ route('auth.google', ['from' => 'login']) }}" class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-pure-white hover:bg-soft-gray border border-light-outline-variant hover:border-light-primary text-charcoal-text font-nav text-[14px] font-semibold shadow-ocean-sm hover:shadow-ocean-md hover:-translate-y-0.5 transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
              <x-google-icon />
              <span>Masuk dengan Google</span>
            </a>
          </form>

          <!-- Clean Staff Portal Pill Shortcut -->
          <div class="pt-3 border-t border-light-outline-variant">
            <a href="{{ route('staff.login') }}" class="group w-full flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-soft-gray hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary/40 transition-all duration-state-change">
              <span class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-ocean-navy text-brand-orange inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">shield_person</span>
                </span>
                <span class="flex flex-col text-left leading-tight">
                  <span class="font-nav text-[13px] font-semibold text-charcoal-text">Admin, Owner, atau Karyawan?</span>
                  <span class="font-body text-[11.5px] text-muted-slate">Masuk melalui Portal Internal RBAC</span>
                </span>
              </span>
              <span class="material-symbols-outlined text-[18px] text-light-primary group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true">arrow_forward</span>
            </a>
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
