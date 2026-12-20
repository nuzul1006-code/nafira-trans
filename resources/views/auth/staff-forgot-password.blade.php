@extends('layouts.nafira')

@section('title', 'Atur Ulang Kata Sandi Staf — Nafira Trans')
@section('body_class', 'bg-ocean-deep text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen hero-ambient-glow flex flex-col items-center justify-center p-5 sm:p-6 relative overflow-hidden">
    <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>

    <main class="w-full max-w-md bg-pure-white rounded-3xl shadow-ocean-lg border border-pure-white/30 overflow-hidden relative z-10">
      <div class="h-1.5 bg-gradient-to-r from-ocean-navy via-brand-orange to-light-primary" aria-hidden="true"></div>

      <div class="p-7 sm:p-8 flex flex-col gap-6">
        <div class="flex flex-col items-center text-center gap-2.5">
          <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-ice-tint text-light-primary">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">lock_reset</span>
          </span>
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-widest">PEMULIHAN AKSES STAF</span>
            <h1 class="font-headline text-headline-md text-charcoal-text mt-1">Atur Ulang Kata Sandi</h1>
            <p class="font-body text-body-md text-muted-slate mt-1">Masukkan email terdaftar untuk menerima tautan reset kata sandi resmi via email.</p>
          </div>
        </div>

        @if (session('status'))
          <div role="status" class="rounded-xl bg-emerald-bg border border-emerald-text/20 p-3.5 flex items-center gap-2 text-emerald-text font-body text-body-md">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">mark_email_read</span>
            <span>{{ session('status') }}</span>
          </div>
        @endif

        <form method="POST" action="{{ route('staff.password.email') }}" class="flex flex-col gap-4">
          @csrf
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-sm text-charcoal-text">Email Akun Terdaftar</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
              <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="admin@nafiratrans.com"
                class="w-full rounded-xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
              >
            </div>
            @error('email')
              <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
            @enderror
          </label>

          <button type="submit" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg transition-all duration-state-change active:scale-[0.98] shadow-ocean-md cursor-pointer">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
            <span>Kirim Tautan Reset</span>
          </button>
        </form>

        <div class="pt-4 border-t border-light-outline-variant flex items-center justify-center">
          <a href="{{ route('staff.login') }}" class="group inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-soft-gray hover:bg-ice-tint border border-light-outline-variant text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-light-primary transition-transform duration-state-change group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Halaman Login</span>
          </a>
        </div>
      </div>
    </main>

  </div>
@endsection
