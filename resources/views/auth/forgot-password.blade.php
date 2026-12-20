@extends('layouts.nafira')

@section('title', 'Lupa Kata Sandi — Nafira Trans')
@section('body_class', 'bg-ocean-deep text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen hero-ambient-glow flex flex-col items-center justify-center p-5 sm:p-6 md:p-10 relative overflow-hidden">
    <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>

    <div class="w-full max-w-lg flex flex-col gap-5 relative z-10">
      <x-auth-header />

      <main class="w-full bg-pure-white rounded-3xl shadow-ocean-lg border border-pure-white/30 p-6 md:p-8 flex flex-col gap-6">
        <div class="flex flex-col gap-2">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-ice-tint text-light-primary mb-1">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">lock_reset</span>
          </span>
          <span class="font-label text-label-sm text-light-primary uppercase tracking-widest">PEMULIHAN AKUN</span>
          <h1 class="font-headline text-headline-md text-charcoal-text">Reset Kata Sandi</h1>
          <p class="font-body text-body-md text-muted-slate text-pretty">
            Masukkan alamat email yang terdaftar di Nafira Trans untuk menerima instruksi pemulihan kata sandi.
          </p>
        </div>

        @if (session('status'))
          <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-4 py-3 font-body text-body-md border border-emerald-text/20 flex items-center gap-2">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
            <span>{{ session('status') }}</span>
          </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4">
          @csrf
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-sm text-charcoal-text">Email Terdaftar</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
              <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="nama@email.com"
                class="w-full rounded-xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
              >
            </div>
            @error('email')
              <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
            @enderror
          </label>

          <button type="submit" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg transition-all duration-state-change active:scale-[0.98] shadow-ocean-md cursor-pointer">
            <span>Kirim Instruksi Reset</span>
            <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">send</span>
          </button>
        </form>

        <div class="pt-4 border-t border-light-outline-variant text-center">
          <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:text-charcoal hover:underline">
            Kembali ke Halaman Masuk
          </a>
        </div>
      </main>
    </div>

  </div>
@endsection
