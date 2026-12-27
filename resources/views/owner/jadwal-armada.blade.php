@extends('layouts.owner')

@section('title', 'Pantau Jadwal & Armada — Owner Portal')
@section('owner_menu', 'jadwal')
@section('breadcrumb', 'Pantau Jadwal & Armada')

@section('owner_content')
  <div>
    <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">O05 • PEMANTAUAN ASET (READ-ONLY)</span>
    <h1 class="font-headline text-headline-md text-charcoal-text">Pantau Jadwal &amp; Kondisi Armada</h1>
  </div>

  <!-- Glass VIP Fleet Overview Cards (Read-Only Executive) -->
  <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
    @foreach ($buses as $bus)
      <article class="group bg-pure-white rounded-3xl border border-light-primary/25 shadow-ocean-md hover:shadow-ocean-lg hover:border-brand-orange/65 hover:-translate-y-1 transition-all duration-surface-enter overflow-hidden flex flex-col justify-between">
        <div>
          <div class="relative overflow-hidden aspect-[16/10] bg-ocean-deep">
            <img src="{{ $bus->foto }}" alt="{{ $bus->nama_bus }}" data-fallback="true" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/88 via-ocean-deep/15 to-transparent pointer-events-none" aria-hidden="true"></div>

            <span class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full backdrop-blur-md shadow-sm {{ $bus->isTersedia() ? 'bg-emerald-bg/95 text-emerald-text' : 'bg-status-amber-bg/95 text-status-amber-text' }}">
              <span class="w-1.5 h-1.5 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-text' : 'bg-status-amber-text' }}" aria-hidden="true"></span>
              <span class="font-label text-[11px]">{{ $bus->status }}</span>
            </span>

            <div class="absolute inset-x-3 bottom-3 rounded-2xl bg-ocean-deep/78 backdrop-blur-xl border border-pure-white/20 px-4 py-2.5 flex flex-col gap-0.5">
              <div class="flex items-center justify-between gap-2">
                <span class="font-nav text-[10px] font-semibold uppercase tracking-widest text-brand-orange">{{ $bus->label_kategori }}</span>
                <span class="font-mono text-[11px] text-pure-white/95 bg-pure-white/12 border border-pure-white/15 px-2 py-0.5 rounded-md">{{ $bus->plat_nomor }}</span>
              </div>
              <h2 class="font-headline text-[17px] leading-snug text-pure-white truncate">{{ $bus->nama_bus }}</h2>
            </div>
          </div>

          <div class="p-4 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2 rounded-2xl bg-ice-tint/85 border border-brand-orange/30 px-3.5 py-2.5">
              <div>
                <span class="block font-nav text-[10px] font-semibold uppercase tracking-wider text-light-primary">Tarif Harian</span>
                <span class="font-headline text-[18px] text-ocean-deep tabular-nums">{{ $bus->formattedTarif() }}<span class="font-body text-[11.5px] text-muted-slate">/hari</span></span>
              </div>
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-pure-white border border-light-outline-variant text-charcoal-text font-nav text-[12px] font-semibold shrink-0 tabular-nums">
                <span class="material-symbols-outlined text-[15px] text-light-primary" aria-hidden="true">groups</span>
                <span>{{ $bus->kapasitas }} Kursi</span>
              </span>
            </div>

            <div class="flex items-center justify-between gap-2 text-[12px] text-muted-slate px-1">
              <span class="truncate">{{ $bus->sasis ?: 'Armada Pariwisata' }}</span>
              <span class="font-nav font-semibold text-charcoal-text shrink-0">{{ $bus->konfigurasi_kursi ?: $bus->label_kapasitas }}</span>
            </div>
          </div>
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
