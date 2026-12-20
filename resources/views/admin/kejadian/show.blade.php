@extends('layouts.admin')

@section('title', 'Detail Laporan Kejadian — Admin Nafira Trans')
@section('admin_menu', 'kejadian')
@section('breadcrumb', 'Detail Laporan Kejadian')

@section('admin_content')
  @php $code = 'LPR-' . str_pad((string) $incident->id, 3, '0', STR_PAD_LEFT); @endphp

  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-error uppercase tracking-wider">Penanganan Darurat &amp; GPS</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Detail Laporan Kejadian: {{ $code }}</h1>
    </div>
    <a href="{{ route('admin.kejadian.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
      <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
      </span>
      <span class="font-label text-label-sm">Kembali</span>
    </a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <article class="lg:col-span-6 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-4">
        <h2 class="font-title text-title-lg text-charcoal-text">Informasi Laporan</h2>
        <span class="px-3 py-1 rounded-full {{ $incident->is_panic ? 'bg-light-error text-pure-white' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">
          {{ $incident->is_panic ? 'PANIC DARURAT' : $incident->jenis }}
        </span>
      </div>
      <dl class="grid grid-cols-2 gap-y-3 gap-x-4 text-body-md">
        <div><dt class="text-muted-slate">ID Laporan</dt><dd class="font-mono text-mono-md">{{ $code }}</dd></div>
        <div><dt class="text-muted-slate">Waktu Sinyal</dt><dd class="tabular-nums">{{ $incident->created_at?->translatedFormat('d M Y, H:i') }} WIB</dd></div>
        <div><dt class="text-muted-slate">Pelapor</dt><dd class="font-title">{{ $incident->reporter?->name }} ({{ $incident->reporter?->no_hp ?: '-' }})</dd></div>
        <div><dt class="text-muted-slate">Armada &amp; Pengemudi</dt><dd class="font-title">{{ $incident->booking?->bus?->plat_nomor }} • {{ $incident->booking?->schedules->first()?->driver?->nama ?? '-' }}</dd></div>
        <div class="col-span-2"><dt class="text-muted-slate">Deskripsi</dt><dd class="font-body">{{ $incident->deskripsi ?: '-' }}</dd></div>
        <div><dt class="text-muted-slate">Ditangani Oleh</dt><dd class="font-title">{{ $incident->handler?->name ?? '-' }}</dd></div>
        <div><dt class="text-muted-slate">Status</dt><dd class="font-title">{{ $incident->status }}</dd></div>
      </dl>

      <form method="POST" action="{{ route('admin.kejadian.status', $incident) }}" class="flex flex-wrap items-center gap-gutter-sm pt-2 border-t border-light-outline-variant">
        @csrf
        @method('PATCH')
        <button type="submit" name="status" value="{{ \App\Models\IncidentReport::STATUS_DITANGANI }}" class="px-5 py-2.5 rounded-full bg-status-blue-bg text-status-blue-text hover:bg-status-blue-text hover:text-pure-white font-label text-label-sm transition-colors duration-state-change">Tandai Sedang Ditangani</button>
        <button type="submit" name="status" value="{{ \App\Models\IncidentReport::STATUS_SELESAI }}" class="px-5 py-2.5 rounded-full bg-emerald-bg text-emerald-text hover:bg-emerald-text hover:text-pure-white font-label text-label-sm transition-colors duration-state-change">Selesaikan &amp; Arsip</button>
      </form>
    </article>

    <article class="lg:col-span-6 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between">
        <h2 class="font-title text-title-lg text-charcoal-text">Lokasi GPS Kejadian</h2>
        @if ($incident->latitude && $incident->longitude)
          <span class="font-mono text-mono-md text-muted-slate">{{ $incident->latitude }}, {{ $incident->longitude }}</span>
        @endif
      </div>
      @if ($incident->latitude && $incident->longitude)
        <iframe title="Peta lokasi kejadian" class="w-full h-72 rounded-xl border border-light-outline-variant" loading="lazy"
          src="https://www.openstreetmap.org/export/embed.html?bbox={{ (float) $incident->longitude - 0.01 }}%2C{{ (float) $incident->latitude - 0.01 }}%2C{{ (float) $incident->longitude + 0.01 }}%2C{{ (float) $incident->latitude + 0.01 }}&layer=mapnik&marker={{ (float) $incident->latitude }}%2C{{ (float) $incident->longitude }}"></iframe>
        <a href="https://www.google.com/maps?q={{ $incident->latitude }},{{ $incident->longitude }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-xs px-5 py-2.5 rounded-full bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-sm">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
          <span>Buka di Google Maps</span>
        </a>
      @else
        <div class="rounded-xl bg-soft-gray p-6 text-body-md text-muted-slate">Koordinat GPS tidak tersedia pada laporan ini.</div>
      @endif
    </article>
  </div>
@endsection
