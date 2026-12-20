@extends('layouts.nafira')

@section('title', 'Pilih Akun Google — Nafira Trans')
@section('body_class', 'bg-ocean-deep text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  @php
    $backRoute = $source === 'register' ? route('register') : route('login');
  @endphp

  <div class="min-h-screen hero-ambient-glow relative overflow-hidden flex items-center justify-center p-5 sm:p-6 md:p-10">
    <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>

    <!-- Dimmed Login Backdrop -->
    <div class="w-full max-w-5xl flex flex-col gap-5 pointer-events-none select-none opacity-60" aria-hidden="true">
      <div class="flex items-center justify-between gap-4">
        <span class="inline-flex items-center gap-2 pl-2 pr-4 py-1.5 rounded-full bg-pure-white/10 border border-pure-white/20 text-pure-white">
          <span class="w-7 h-7 rounded-full bg-pure-white/15 text-brand-orange flex items-center justify-center">
            <span class="material-symbols-outlined text-title-md">arrow_back</span>
          </span>
          <span class="font-label text-label-sm">Kembali ke Beranda</span>
        </span>
        <span class="inline-flex items-center gap-2.5 bg-pure-white px-4 py-1.5 rounded-full">
          <img src="{{ asset('logo-nafira-trans.png') }}" alt="" class="w-8 h-8 object-contain rounded-full">
          <span class="font-headline text-title-md text-charcoal-text tracking-tight">Nafira Trans</span>
        </span>
      </div>

      <div class="w-full bg-pure-white rounded-3xl border border-pure-white/30 p-3 md:p-4 grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <x-auth-photo-panel />
        <div class="lg:col-span-6 flex flex-col justify-center p-4 md:p-8 lg:px-10 gap-6">
          <div class="flex flex-col gap-2">
            <p class="font-headline text-headline-md text-charcoal-text">Masuk Akun Pelanggan</p>
            <p class="font-body text-body-md text-muted-slate">Masuk untuk memesan armada, memantau status pembayaran, dan mengakses E-Invoice.</p>
          </div>
          <div class="flex flex-col gap-4">
            <div class="h-12 rounded-xl bg-soft-gray border border-light-outline-variant"></div>
            <div class="h-12 rounded-xl bg-soft-gray border border-light-outline-variant"></div>
            <div class="h-12 rounded-xl bg-light-primary"></div>
            <div class="h-12 rounded-xl bg-pure-white border border-light-outline-variant"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Scrim -->
    <div class="fixed inset-0 bg-ocean-deep/70 backdrop-blur-sm z-20" aria-hidden="true"></div>

    <!-- Centered Google OAuth Account Picker Modal -->
    <main class="fixed inset-0 z-30 flex items-center justify-center p-5 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="google-oauth-title">
      <div class="w-full max-w-md bg-pure-white rounded-3xl shadow-ocean-lg border border-light-outline-variant overflow-hidden flex flex-col">
        <div class="h-1.5 bg-gradient-to-r from-ocean-navy via-brand-orange to-light-primary" aria-hidden="true"></div>

        <!-- Google Header Bar -->
        <div class="px-6 py-4 border-b border-light-outline-variant flex items-center justify-between gap-4">
          <div class="flex items-center gap-2.5">
            <x-google-icon />
            <span class="font-label text-label-lg text-charcoal-text">Login dengan Google</span>
          </div>
          <a href="{{ $backRoute }}" aria-label="Tutup pilihan akun Google" class="w-9 h-9 rounded-full inline-flex items-center justify-center text-muted-slate hover:text-charcoal-text hover:bg-soft-gray transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
          </a>
        </div>

        <!-- Modal Body -->
        <div class="p-6 flex flex-col gap-5">
          <div class="flex flex-col items-center text-center gap-2">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-soft-gray border border-light-outline-variant p-1.5 shadow-ocean-sm">
              <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-full h-full object-contain">
            </div>
            <h1 id="google-oauth-title" class="font-headline text-headline-md text-charcoal-text">Pilih akun</h1>
            <p class="font-body text-body-md text-muted-slate text-pretty">
              Login dengan Google untuk melanjutkan ke <strong class="font-label text-charcoal-text">Nafira Trans</strong>
            </p>
          </div>

          @if ($errors->any())
            <div role="alert" class="rounded-xl bg-light-error/10 text-light-error px-4 py-2.5 font-body text-body-md border border-light-error/25">
              {{ $errors->first() }}
            </div>
          @endif

          <!-- Account Rows -->
          <div class="flex flex-col divide-y divide-light-outline-variant border border-light-outline-variant rounded-2xl overflow-hidden">
            @foreach ($googleAccounts as $account)
              <form method="POST" action="{{ route('auth.google.select') }}">
                @csrf
                <input type="hidden" name="name" value="{{ $account['name'] }}">
                <input type="hidden" name="email" value="{{ $account['email'] }}">
                <button type="submit" class="group w-full text-left flex items-center justify-between gap-3 px-4 py-3.5 bg-pure-white hover:bg-ice-tint/60 transition-colors duration-state-change cursor-pointer">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full {{ $account['badge_class'] }} text-pure-white font-label text-label-lg shrink-0">
                      {{ $account['initials'] }}
                    </span>
                    <div class="flex flex-col min-w-0">
                      <span class="font-headline text-title-md text-charcoal-text truncate">{{ $account['name'] }}</span>
                      <span class="font-body text-body-md text-muted-slate truncate">{{ $account['email'] }}</span>
                    </div>
                  </div>
                  <span class="material-symbols-outlined text-title-md text-muted-slate transition-transform duration-state-change group-hover:translate-x-0.5 shrink-0" aria-hidden="true">chevron_right</span>
                </button>
              </form>
            @endforeach

            <!-- Use another account toggle -->
            <button type="button" id="toggle-other-google" class="w-full text-left flex items-center gap-3 px-4 py-3.5 bg-pure-white hover:bg-soft-gray transition-colors duration-state-change cursor-pointer">
              <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-soft-gray border border-light-outline-variant text-light-primary shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
              </span>
              <span class="font-label text-label-lg text-charcoal-text">Gunakan akun lain</span>
            </button>
          </div>

          <!-- Custom Google Account Form -->
          <form id="other-google-form" method="POST" action="{{ route('auth.google.select') }}" class="hidden flex-col gap-3 p-4 rounded-2xl bg-soft-gray border border-light-outline-variant">
            @csrf
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-charcoal-text">Nama Lengkap</span>
              <input id="other-google-name" type="text" name="name" placeholder="Nama Anda" class="w-full rounded-xl border border-light-outline-variant bg-pure-white px-3.5 py-2.5 font-body text-body-md text-charcoal-text focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
            </label>
            <label class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-charcoal-text">Alamat Gmail</span>
              <input type="email" name="email" required placeholder="akun.anda@gmail.com" class="w-full rounded-xl border border-light-outline-variant bg-pure-white px-3.5 py-2.5 font-body text-body-md text-charcoal-text focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
            </label>
            <button type="submit" class="mt-1 inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg shadow-ocean-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
              <span>Lanjutkan</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </button>
          </form>

          <!-- Privacy Footer Note -->
          <p class="font-body text-label-sm text-muted-slate text-center text-pretty leading-relaxed">
            Untuk melanjutkan, Google akan membagikan nama dan alamat email Anda ke Nafira Trans untuk akses akun pelanggan.
          </p>
        </div>
      </div>
    </main>

  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var toggleBtn = document.getElementById('toggle-other-google');
      var otherForm = document.getElementById('other-google-form');
      var otherName = document.getElementById('other-google-name');
      if (toggleBtn && otherForm) {
        toggleBtn.addEventListener('click', function () {
          var isNowHidden = otherForm.classList.toggle('hidden');
          otherForm.classList.toggle('flex', !isNowHidden);
          if (!isNowHidden && otherName) {
            otherName.focus();
          }
        });
      }
    })();
  </script>
@endpush
