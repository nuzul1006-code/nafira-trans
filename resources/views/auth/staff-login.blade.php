@extends('layouts.nafira')

@section('title', 'Masuk Portal Internal — Nafira Trans')
@section('body_class', 'bg-charcoal text-charcoal-text font-body antialiased')

@section('content')
  @php $selectedRole = old('role', 'Admin'); @endphp

  <div class="min-h-screen flex flex-col items-center justify-center p-6 relative overflow-hidden" style="background: radial-gradient(circle at top right, rgba(88,197,254,0.20), transparent 52%), #19475F;">

    <main class="w-full max-w-md bg-pure-white rounded-3xl shadow-2xl border border-light-outline-variant p-8 flex flex-col gap-gutter-lg relative z-10">
      <!-- Brand Header -->
      <div class="flex flex-col items-center text-center gap-gutter-sm">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-soft-gray border border-light-outline-variant p-2 shadow-sm">
          <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-full h-full object-contain">
        </div>
        <div>
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">PORTAL INTERNAL RBAC</span>
          <h1 class="font-headline text-headline-md text-charcoal-text mt-1">Masuk Portal Internal</h1>
          <p class="font-body text-body-md text-muted-slate mt-1 text-pretty">Akses terpadu untuk Admin, Owner, dan Karyawan PO Nafira Trans sesuai hak akses akun.</p>
        </div>
      </div>

      @if (session('status'))
        <div role="status" class="rounded-lg bg-emerald-bg text-emerald-text px-4 py-3 font-body text-body-md border border-emerald-text/20">
          {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div role="alert" class="rounded-lg bg-light-error/10 text-light-error px-4 py-3 font-body text-body-md border border-light-error/25">
          {{ $errors->first() }}
        </div>
      @endif

      <!-- Login Form -->
      <form method="POST" action="{{ route('staff.login.submit') }}" class="flex flex-col gap-gutter-md">
        @csrf
        <input type="hidden" id="staff-role-input" name="role" value="{{ $selectedRole }}">

        <!-- 3-Option Segmented Pill Selector -->
        <div class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-charcoal-text">Peran Akses</span>
          <div class="grid grid-cols-3 gap-gutter-xs p-1 rounded-full bg-soft-gray border border-light-outline-variant" role="tablist" aria-label="Pilih Peran Akses">
            @foreach (['Admin', 'Owner', 'Karyawan'] as $roleOption)
              @php $isSelected = $selectedRole === $roleOption; @endphp
              <button
                type="button"
                role="tab"
                aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                data-role-tab="{{ $roleOption }}"
                class="role-tab px-3 py-2 rounded-full font-label text-label-sm transition-colors duration-state-change {{ $isSelected ? 'bg-light-primary text-pure-white shadow-sm' : 'text-muted-slate hover:text-charcoal-text' }}"
              >
                {{ $roleOption }}
              </button>
            @endforeach
          </div>
        </div>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-charcoal-text">Email Resmi</span>
          <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            placeholder="admin@nafiratrans.com"
            class="rounded-xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text placeholder:text-muted-slate focus:bg-pure-white focus:border-brand-orange focus:ring-brand-orange"
          >
        </label>

        <div class="flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between">
            <label for="staff-password" class="font-label text-label-sm text-charcoal-text">Kata Sandi</label>
            <a href="{{ route('staff.password.request') }}" class="font-label text-label-sm text-light-primary hover:underline">Lupa Kata Sandi?</a>
          </div>
          <input
            id="staff-password"
            type="password"
            name="password"
            required
            placeholder="Masukkan kata sandi"
            class="rounded-xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text focus:bg-pure-white focus:border-brand-orange focus:ring-brand-orange"
          >
        </div>

        <div class="flex flex-col gap-gutter-sm mt-1">
          <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change shadow-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
            <span>Masuk ke Dashboard</span>
          </button>
          <p class="font-body text-body-md text-muted-slate text-center text-pretty">Sistem akan mengarahkan Anda otomatis ke dashboard sesuai peran akun (Admin / Owner / Karyawan).</p>
        </div>
      </form>

      <div class="pt-4 border-t border-light-outline-variant flex items-center justify-between text-body-md">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 pl-1.5 pr-3.5 py-1.5 rounded-full bg-black hover:bg-neutral-800 text-pure-white font-label text-label-sm shadow-sm hover:shadow-md transition-all duration-state-change group">
          <span class="w-6 h-6 rounded-full bg-pure-white/15 group-hover:bg-pure-white/25 text-pure-white flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
          </span>
          <span>Kembali ke Beranda</span>
        </a>
        <a href="{{ route('login') }}" class="font-label text-label-sm text-light-primary hover:underline">Login Pelanggan</a>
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
            t.className = 'role-tab px-3 py-2 rounded-full text-muted-slate hover:text-charcoal-text font-label text-label-sm transition-colors duration-state-change';
          });
          tab.setAttribute('aria-selected', 'true');
          tab.className = 'role-tab px-3 py-2 rounded-full bg-light-primary text-pure-white font-label text-label-sm transition-colors duration-state-change shadow-sm';
        });
      });
    })();
  </script>
@endpush
