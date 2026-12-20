@extends('layouts.admin')

@section('title', 'Detail Pengemudi ' . $driver->nama . ' — Admin Nafira Trans')
@section('admin_menu', 'pengemudi')
@section('breadcrumb', 'Detail Pengemudi')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Profil Kru &amp; Riwayat Penugasan</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">{{ $driver->nama }}</h1>
    </div>
    <div class="flex items-center gap-gutter-sm">
      <a href="{{ route('admin.pengemudi.edit', $driver) }}" class="px-5 py-2 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm">Edit Pengemudi</a>
      <a href="{{ route('admin.pengemudi.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
        <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
        </span>
        <span class="font-label text-label-sm">Kembali</span>
      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <article class="lg:col-span-5 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-4">
        <h2 class="font-title text-title-lg text-charcoal-text">Informasi Pengemudi</h2>
        <span class="px-3 py-1 rounded-full {{ $driver->status === \App\Models\Driver::STATUS_AKTIF ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">{{ $driver->status }}</span>
      </div>
      <dl class="flex flex-col gap-3 text-body-md">
        <div class="flex justify-between"><dt class="text-muted-slate">Nama Lengkap</dt><dd class="font-title">{{ $driver->nama }}</dd></div>
        <div class="flex justify-between"><dt class="text-muted-slate">Nomor SIM</dt><dd class="font-mono">{{ $driver->no_sim }}</dd></div>
        <div class="flex justify-between"><dt class="text-muted-slate">Nomor WhatsApp</dt><dd class="font-mono">{{ $driver->no_hp ?: '-' }}</dd></div>
        <div class="flex justify-between"><dt class="text-muted-slate">Total Trip</dt><dd class="font-title">{{ $driver->schedules->count() }} Jadwal</dd></div>
      </dl>

      <form method="POST" action="{{ route('admin.pengemudi.destroy', $driver) }}" class="pt-4 border-t border-light-outline-variant" onsubmit="return confirm('Hapus data pengemudi {{ $driver->nama }}?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full py-2.5 rounded-full border border-light-error text-light-error hover:bg-light-error hover:text-pure-white font-label text-label-sm transition-colors duration-state-change">
          Hapus Data Pengemudi
        </button>
      </form>
    </article>

    <article class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
      <h2 class="font-title text-title-lg text-charcoal-text border-b border-light-outline-variant pb-4">Riwayat Jadwal Keberangkatan</h2>
      @if ($driver->schedules->isEmpty())
        <p class="font-body text-body-md text-muted-slate">Belum ada jadwal penugasan untuk pengemudi ini.</p>
      @else
        <div class="divide-y divide-light-outline-variant">
          @foreach ($driver->schedules as $sch)
            <div class="py-3 flex flex-wrap items-center justify-between gap-2 text-body-md">
              <div>
                <a href="{{ route('admin.jadwal.show', $sch) }}" class="font-mono font-semibold text-light-primary hover:underline">{{ $sch->booking?->kode_booking }}</a>
                <span class="font-title text-charcoal-text"> • {{ $sch->booking?->bus?->nama_bus }} — {{ $sch->booking?->tujuan }}</span>
                <span class="block text-muted-slate tabular-nums">{{ $sch->waktu_berangkat?->translatedFormat('d M Y H:i') }} s.d. {{ $sch->waktu_kembali?->translatedFormat('d M Y H:i') }} WIB</span>
              </div>
              <span class="px-3 py-1 rounded-full {{ $sch->booking?->statusBadgeClass() ?? 'bg-soft-gray' }} font-label text-label-sm">{{ $sch->booking?->status }}</span>
            </div>
          @endforeach
        </div>
      @endif
    </article>
  </div>
@endsection
