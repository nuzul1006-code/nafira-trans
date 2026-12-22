@extends('layouts.owner')

@section('title', 'Pantau Jadwal & Armada — Owner Portal')
@section('owner_menu', 'jadwal')
@section('breadcrumb', 'Pantau Jadwal & Armada')

@section('owner_content')
  <div>
    <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">O05 • PEMANTAUAN ASET (READ-ONLY)</span>
    <h1 class="font-headline text-headline-md text-charcoal-text">Pantau Jadwal &amp; Kondisi Armada</h1>
  </div>

  <!-- Fleet Overview Cards -->
  <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach ($buses as $bus)
      <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-5 flex items-center gap-4">
        <img src="{{ $bus->foto }}" alt="{{ $bus->nama_bus }}" data-fallback="true" class="w-20 h-16 rounded-xl object-cover shrink-0 bg-ocean-deep">
        <div class="min-w-0 flex-1">
          <div class="flex items-center justify-between gap-2">
            <span class="font-mono text-[11px] text-light-primary font-semibold">{{ $bus->plat_nomor }}</span>
            <span class="px-2.5 py-0.5 rounded-full font-label text-[11px] {{ $bus->isTersedia() ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }}">{{ $bus->status }}</span>
          </div>
          <h2 class="font-title text-body-md text-charcoal-text truncate mt-0.5">{{ $bus->nama_bus }}</h2>
          <p class="font-body text-label-sm text-muted-slate tabular-nums">{{ $bus->label_kapasitas }} • {{ $bus->formattedTarif() }}/hari</p>
        </div>
      </article>
    @endforeach
  </section>

  <!-- Schedules Read-Only Table -->
  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-light-outline-variant flex items-center justify-between">
      <h2 class="font-headline text-title-lg text-charcoal-text">Daftar Jadwal Penugasan Armada</h2>
      <span class="font-mono text-label-sm text-muted-slate">{{ $schedules->count() }} jadwal</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant font-label text-label-sm text-muted-slate uppercase">
            <th class="py-3.5 px-5">Kode Booking</th>
            <th class="py-3.5 px-5">Armada</th>
            <th class="py-3.5 px-5">Pengemudi</th>
            <th class="py-3.5 px-5">Berangkat</th>
            <th class="py-3.5 px-5">Tujuan</th>
            <th class="py-3.5 px-5">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
          @forelse ($schedules as $s)
            <tr>
              <td class="py-3.5 px-5 font-mono text-label-sm text-charcoal-text">{{ $s->booking?->kode_booking }}</td>
              <td class="py-3.5 px-5">{{ $s->booking?->bus?->nama_bus }} ({{ $s->booking?->bus?->plat_nomor }})</td>
              <td class="py-3.5 px-5">{{ $s->driver?->nama ?? '-' }}</td>
              <td class="py-3.5 px-5 tabular-nums whitespace-nowrap">{{ $s->waktu_berangkat?->translatedFormat('d M Y H:i') }} WIB</td>
              <td class="py-3.5 px-5">{{ $s->booking?->tujuan }}</td>
              <td class="py-3.5 px-5"><span class="px-3 py-1 rounded-full {{ $s->booking?->statusBadgeClass() }} font-label text-[11px] whitespace-nowrap">{{ $s->booking?->status }}</span></td>
            </tr>
          @empty
            <tr><td colspan="6" class="py-8 text-center text-muted-slate">Belum ada jadwal penugasan tercatat.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
