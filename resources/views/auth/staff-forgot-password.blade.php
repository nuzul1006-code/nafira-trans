@extends('layouts.nafira')

@section('title', 'Atur Ulang Kata Sandi Staf — Nafira Trans')
@section('body_class', 'bg-charcoal text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col items-center justify-center p-6 relative overflow-hidden" style="background: radial-gradient(circle at top right, rgba(88,197,254,0.20), transparent 52%), #19475F;">

    <main class="w-full max-w-md bg-pure-white rounded-3xl shadow-2xl border border-light-outline-variant p-8 flex flex-col gap-gutter-lg relative z-10">
      <div class="flex flex-col items-center text-center gap-gutter-sm">
        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-status-amber-bg text-status-amber-text">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">lock_reset</span>
        </span>
        <div>
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Pemulihan Akses Akun</span>
          <h1 class="font-headline text-headline-md text-charcoal-text mt-1">Atur Ulang Kata Sandi</h1>
          <p class="font-body text-body-md text-muted-slate mt-1">Masukkan email terdaftar untuk menerima tautan reset kata sandi resmi via Gmail.</p>
        </div>
      </div>

      @if (session('status'))
        <div role="status" class="rounded-xl bg-emerald-bg border border-emerald-text/20 p-3.5 flex items-center gap-gutter-xs text-emerald-text font-body text-body-md">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">mark_email_read</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('staff.password.email') }}" class="flex flex-col gap-gutter-md">
        @csrf
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-charcoal-text">Email Akun Terdaftar</span>
          <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            placeholder="admin@nafiratrans.com"
            class="rounded-xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text focus:border-brand-orange focus:ring-brand-orange"
          >
          @error('email')
            <span class="text-label-sm text-light-error">{{ $message }}</span>
          @enderror
        </label>

        <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
          <span>Kirim Tautan Reset</span>
        </button>
      </form>

      <div class="pt-4 border-t border-light-outline-variant flex items-center justify-center">
        <a href="{{ route('staff.login') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-black hover:bg-neutral-800 text-pure-white font-label text-label-sm shadow-sm hover:shadow-md transition-all duration-state-change group">
          <span class="w-7 h-7 rounded-full bg-pure-white/15 group-hover:bg-pure-white/25 text-pure-white flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
          </span>
          <span>Kembali ke Halaman Login</span>
        </a>
      </div>
    </main>

  </div>
@endsection
