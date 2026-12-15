@extends('layouts.nafira')

@section('title', 'Lupa Kata Sandi — Nafira Trans')
@section('body_class', 'bg-charcoal text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col items-center justify-center p-6 md:p-10 relative overflow-hidden" style="background: radial-gradient(circle at top right, rgba(88,197,254,0.20), transparent 52%), radial-gradient(circle at bottom left, rgba(63,166,171,0.14), transparent 45%), #19475F;">

    <div class="w-full max-w-lg flex flex-col gap-gutter-lg relative z-10">
      <x-auth-header />

      <main class="w-full bg-pure-white rounded-2xl shadow-2xl border border-light-outline-variant p-6 md:p-8 flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-light-secondary-container text-light-primary">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">lock_reset</span>
          </span>
          <h1 class="font-headline text-headline-md text-charcoal-text">Reset Kata Sandi</h1>
          <p class="font-body text-body-md text-muted-slate text-pretty">
            Masukkan alamat email yang terdaftar di Nafira Trans untuk menerima instruksi pemulihan kata sandi.
          </p>
        </div>

        @if (session('status'))
          <div role="status" class="rounded-lg bg-emerald-bg text-emerald-text px-4 py-3 font-body text-body-md border border-emerald-text/20">
            {{ session('status') }}
          </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-gutter-md">
          @csrf
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-charcoal-text">Email Terdaftar</span>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-4 pointer-events-none" aria-hidden="true">mail</span>
              <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                placeholder="nama@email.com"
                class="w-full rounded-md border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray pl-11 pr-4 py-3 font-body text-body-md text-charcoal-text focus:bg-pure-white focus:border-brand-orange focus:ring-brand-orange"
              >
            </div>
            @error('email')
              <span class="text-label-sm text-light-error">{{ $message }}</span>
            @enderror
          </label>

          <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-6 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg transition-colors duration-state-change shadow-sm">
            <span>Kirim Instruksi Reset</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
          </button>
        </form>

        <div class="pt-4 border-t border-light-outline-variant text-center">
          <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:text-brand-orange-hover hover:underline">
            Kembali ke Halaman Masuk
          </a>
        </div>
      </main>
    </div>

  </div>
@endsection
