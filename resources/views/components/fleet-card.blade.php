@props([
  'bus',
  'bookParams' => [],
  'delay' => 0,
  'headingTag' => 'h3',
])

@php
  $facilityItems = $bus->fasilitas
    ? array_values(array_filter(array_map('trim', explode(',', $bus->fasilitas))))
    : [];
  $visibleFacilities = array_slice($facilityItems, 0, 4);
  $bookUrl = route('pelanggan.pemesanan.create', $bookParams ?: ['bus' => $bus->id]);
@endphp

<article
  data-reveal
  data-reveal-delay="{{ $delay }}"
  {{ $attributes->merge(['class' => 'group bg-pure-white rounded-3xl border border-light-primary/25 shadow-ocean-md hover:shadow-ocean-lg hover:border-brand-orange/70 hover:-translate-y-1.5 transition-all duration-surface-enter overflow-hidden flex flex-col justify-between h-full']) }}
>
  <div>
    <!-- Immersive Glass VIP Media Showcase -->
    <div class="relative overflow-hidden aspect-[16/11] bg-ocean-deep">
      <img
        src="{{ $bus->foto }}"
        alt="{{ $bus->nama_bus }} Nafira Trans ({{ $bus->plat_nomor }})"
        data-fallback="true"
        loading="lazy"
        class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
      >
      <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/88 via-ocean-deep/15 to-transparent pointer-events-none" aria-hidden="true"></div>

      <!-- Status Pill -->
      <span role="status" class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full backdrop-blur-md shadow-sm {{ $bus->isTersedia() ? 'bg-emerald-bg/95 text-emerald-text' : 'bg-status-amber-bg/95 text-status-amber-text' }}">
        <span class="w-1.5 h-1.5 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-text' : 'bg-status-amber-text' }}" aria-hidden="true"></span>
        <span class="font-label text-[11px]">{{ $bus->status }}</span>
      </span>

      <!-- Frosted Ocean Glass Title Overlay -->
      <div class="absolute inset-x-3 bottom-3 rounded-2xl bg-ocean-deep/78 backdrop-blur-xl border border-pure-white/20 px-4 py-3 flex flex-col gap-1 shadow-ocean-sm">
        <div class="flex items-center justify-between gap-2">
          <span class="font-nav text-[10.5px] font-semibold uppercase tracking-widest text-brand-orange">{{ $bus->label_kategori }}</span>
          <span class="font-mono text-[11px] text-pure-white/95 bg-pure-white/12 border border-pure-white/15 px-2 py-0.5 rounded-md shrink-0">{{ $bus->plat_nomor }}</span>
        </div>
        <{{ $headingTag }} class="font-headline text-[19px] leading-snug text-pure-white truncate group-hover:text-brand-orange transition-colors duration-state-change">
          {{ $bus->nama_bus }}
        </{{ $headingTag }}>
      </div>
    </div>

    <!-- Card Body -->
    <div class="p-5 flex flex-col gap-4">
      <!-- Highlighted Ice-Blue Price & Capacity Strip -->
      <div class="flex items-center justify-between gap-3 rounded-2xl bg-ice-tint/85 border border-brand-orange/35 px-4 py-3">
        <div>
          <span class="block font-nav text-[10.5px] font-semibold uppercase tracking-wider text-light-primary">Tarif Sewa Harian</span>
          <div class="flex items-baseline gap-1">
            <span class="font-headline text-[21px] text-ocean-deep tabular-nums">{{ $bus->formattedTarif() }}</span>
            <span class="font-body text-[12.5px] text-muted-slate">/hari</span>
          </div>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-pure-white border border-light-outline-variant text-charcoal-text font-nav text-[12.5px] font-semibold shrink-0 shadow-sm tabular-nums">
          <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">groups</span>
          <span>{{ $bus->kapasitas }} Kursi</span>
        </span>
      </div>

      <!-- 2-Column Scannable Facility Checklist -->
      @if (count($visibleFacilities))
        <div class="grid grid-cols-2 gap-x-3 gap-y-2">
          @foreach ($visibleFacilities as $chip)
            <div class="flex items-center gap-1.5 text-[12.5px] text-charcoal-text">
              <span class="material-symbols-outlined text-[16px] text-light-primary shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
              <span class="truncate">{{ $chip }}</span>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  <!-- Executive Card Footer -->
  <footer class="px-5 pb-5 pt-1 flex flex-col gap-2.5">
    @if (auth()->user()?->isStaff())
      <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-nav text-[13.5px] font-semibold shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
        <span>Buka Portal Staf</span>
      </a>
    @elseif ($bus->isTersedia())
      <a href="{{ $bookUrl }}" data-bus-id="{{ $bus->id }}" class="fleet-book-link w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-gradient-to-r from-charcoal via-light-primary to-light-primary hover:brightness-110 text-pure-white font-nav text-[13.5px] font-semibold shadow-ocean-md transition-all duration-state-change active:scale-[0.98]">
        <span>Pesan Armada Ini</span>
        <span class="material-symbols-outlined text-[18px] text-brand-orange transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
      </a>
    @else
      <span class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-soft-gray text-muted-slate font-nav text-[13.5px] font-semibold cursor-not-allowed">
        Sedang Perawatan
      </span>
    @endif

    <div class="grid grid-cols-2 gap-2 pt-0.5">
      <a href="{{ route('armada.show', $bus) }}" class="inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-soft-gray hover:bg-ice-tint border border-light-outline-variant/60 text-charcoal-text font-nav text-[12.5px] font-medium transition-colors duration-state-change">
        <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">visibility</span>
        <span>Detail Unit</span>
      </a>
      <a href="{{ route('kalender.index', ['bus' => $bus->id]) }}" class="inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-soft-gray hover:bg-ice-tint border border-light-outline-variant/60 text-charcoal-text font-nav text-[12.5px] font-medium transition-colors duration-state-change">
        <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">calendar_month</span>
        <span>Cek Jadwal</span>
      </a>
    </div>
  </footer>
</article>
