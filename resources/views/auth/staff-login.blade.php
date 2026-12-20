@extends('layouts.nafira')

@section('title', 'Masuk Portal Internal — Nafira Trans')
@section('body_class', 'bg-ocean-deep text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  @php $selectedRole = old('role', 'Admin'); @endphp

  <div class="min-h-screen hero-ambient-glow flex flex-col items-center justify-center p-5 sm:p-6 relative overflow-hidden">
    <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>

    <main class="w-full max-w-md bg-pure-white rounded-3xl shadow-ocean-lg border border-pure-white/30 overflow-hidden relative z-10">
      <div class="h-1.5 bg-gradient-to-r from-ocean-navy via-brand-orange to-light-primary" aria-hidden="true"></div>

      <div class="p-7 sm:p-8 flex flex-col gap-6">
        <!-- Brand Header -->
        <div class="flex flex-col items-center text-center gap-2.5">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-soft-gray border border-light-outline-variant p-2 shadow-ocean-sm">
            <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-full h-full object-contain">
          </div>
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-widest">PORTAL INTERNAL RBAC</span>
            <h1 class="font-headline text-headline-md text-charcoal-text mt-1">Masuk Portal Internal</h1>
            <p class="font-body text-body-md text-muted-slate mt-1 text-pretty">Akses terpadu untuk Admin, Owner, dan Karyawan PO Nafira Trans sesuai hak akses akun.</p>
          </div>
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

        <!-- Login Form -->
        <form method="POST" action="{{ route('staff.login.submit') }}" class="flex flex-col gap-4">
          @csrf
          <input type="hidden" id="staff-role-input" name="role" value="{{ $selectedRole }}">

          <!-- 3-Option Segmented Pill Selector -->
          <div class="flex flex-col gap-1.5">
            <span class="font-label text-label-sm text-charcoal-text">Peran Akses</span>
            <div class="grid grid-cols-3 gap-1 p-1 rounded-xl bg-soft-gray border border-light-outline-variant" role="tablist" aria-label="Pilih Peran Akses">
              @foreach (['Admin', 'Owner', 'Karyawan'] as $roleOption)
                @php $isSelected = $selectedRole === $roleOption; @endphp
                <button
                  type="button"
                  role="tab"
                  aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                  data-role-tab="{{ $roleOption }}"
                  class="role-tab px-3 py-2.5 rounded-lg font-label text-label-sm transition-all duration-state-change cursor-pointer {{ $isSelected ? 'bg-charcoal text-pure-white shadow-ocean-sm' : 'text-muted-slate hover:text-charcoal-text' }}"
                >
                  {{ $roleOption }}
                </button>
              @endforeach
            </div>
          </div>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-sm text-charcoal-text">Email Resmi</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
              <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="admin@nafiratrans.com"
                class="w-full rounded-xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
              >
            </div>
          </label>

          <div class="flex flex-col gap-1.5">
            <div class="flex items-center justify-between">
              <label for="staff-password" class="font-label text-label-sm text-charcoal-text">Kata Sandi</label>
              <a href="{{ route('staff.password.request') }}" class="font-label text-label-sm text-light-primary hover:underline">Lupa Kata Sandi?</a>
            </div>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
              <input
                id="staff-password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="w-full rounded-xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-12 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
              >
              <button type="button" data-toggle-target="staff-password" aria-label="Tampilkan kata sandi" class="absolute right-2.5 w-9 h-9 rounded-lg inline-flex items-center justify-center text-muted-slate hover:text-charcoal-text hover:bg-ice-tint transition-colors duration-state-change cursor-pointer">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
              </button>
            </div>
          </div>

          <div class="flex flex-col gap-2.5 mt-1">
            <button type="submit" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg transition-all duration-state-change active:scale-[0.98] shadow-ocean-md cursor-pointer">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
              <span>Masuk ke Dashboard</span>
              <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </button>
            <p class="font-body text-label-sm text-muted-slate text-center text-pretty">Sistem akan mengarahkan Anda otomatis ke dashboard sesuai peran akun (Admin / Owner / Karyawan).</p>
          </div>
        </form>

        <div class="pt-4 border-t border-light-outline-variant flex items-center justify-between text-body-md">
          <a href="{{ route('home') }}" class="group inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-soft-gray hover:bg-ice-tint border border-light-outline-variant text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-light-primary transition-transform duration-state-change group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
            <span>Beranda</span>
          </a>
          <a href="{{ route('login') }}" class="font-label text-label-sm text-light-primary hover:text-charcoal hover:underline">Login Pelanggan</a>
        </div>
      </div>
    </main>

  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var tabs = document.querySelectorAll('.role-tab');
      var roleInput = document.getElementById('staff-role-input');
      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          if (roleInput) {
            roleInput.value = tab.getAttribute('data-role-tab');
          }
          tabs.forEach(function (t) {
            t.setAttribute('aria-selected', 'false');
            t.className = 'role-tab px-3 py-2.5 rounded-lg text-muted-slate hover:text-charcoal-text font-label text-label-sm transition-all duration-state-change cursor-pointer';
          });
          tab.setAttribute('aria-selected', 'true');
          tab.className = 'role-tab px-3 py-2.5 rounded-lg bg-charcoal text-pure-white font-label text-label-sm transition-all duration-state-change shadow-ocean-sm cursor-pointer';
        });
      });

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
