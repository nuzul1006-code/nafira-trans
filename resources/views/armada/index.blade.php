@extends('layouts.nafira')

@section('title', 'Katalog Armada — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="armada" />

    <main id="katalog" class="flex-1 max-w-7xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-xl">

      <!-- Search & Filter Bar -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">G02 • {{ $counts['all'] }} Unit Armada Resmi</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text">Katalog Armada Nafira Trans</h1>
          </div>
          <form method="GET" action="{{ route('armada.index') }}" class="relative w-full md:w-80">
            @if ($activeKategori !== 'all')
              <input type="hidden" name="kategori" value="{{ $activeKategori }}">
            @endif
            <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 top-3 pointer-events-none" aria-hidden="true">search</span>
            <input
              id="catalog-search"
              name="q"
              type="search"
              value="{{ $search }}"
              placeholder="Cari bus, kapasitas, atau plat..."
              class="w-full rounded-full border border-light-outline-variant bg-soft-gray pl-10 pr-4 py-2.5 font-body text-body-md text-charcoal-text focus:border-brand-orange focus:ring-brand-orange"
            >
          </form>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
          @php
            $filterPills = [
              ['key' => 'all', 'label' => 'Semua (' . $counts['all'] . ' Unit)'],
              ['key' => 'big', 'label' => 'Big Bus (' . $counts['big'] . ' Unit)'],
              ['key' => 'medium', 'label' => 'Medium Bus (' . $counts['medium'] . ' Unit)'],
              ['key' => 'elf', 'label' => 'Elf Long (' . $counts['elf'] . ' Unit)'],
            ];
          @endphp
          @foreach ($filterPills as $pill)
            @php $isActive = $activeKategori === $pill['key']; @endphp
            <a
              href="{{ route('armada.index', array_filter(['kategori' => $pill['key'] === 'all' ? null : $pill['key'], 'q' => $search ?: null])) }}"
              data-filter="{{ $pill['key'] }}"
              class="cat-filter px-4 py-2 rounded-full font-label text-label-sm transition-colors duration-state-change {{ $isActive ? 'bg-charcoal text-pure-white' : 'bg-soft-gray text-charcoal-text border border-light-outline-variant hover:border-brand-orange' }}"
            >
              {{ $pill['label'] }}
            </a>
          @endforeach
        </div>
      </section>

      @if ($buses->isEmpty())
        <section class="bg-pure-white rounded-2xl border border-light-outline-variant p-10 text-center flex flex-col items-center gap-gutter-md">
          <span class="material-symbols-outlined text-display-xl text-muted-slate" aria-hidden="true">directions_bus</span>
          <h2 class="font-headline text-headline-md text-charcoal-text">Armada Tidak Ditemukan</h2>
          <p class="font-body text-body-md text-muted-slate">Tidak ada bus yang cocok dengan filter atau pencarian Anda.</p>
          <a href="{{ route('armada.index') }}" class="px-6 py-2.5 rounded-full bg-light-primary text-pure-white font-label text-label-sm">Tampilkan Semua Armada</a>
        </section>
      @else
        <!-- Grid of Buses -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
          @foreach ($buses as $bus)
            @php
              $groupCat = str_starts_with($bus->kategori, 'big') ? 'big' : $bus->kategori;
            @endphp
            <article
              data-cat="{{ $groupCat }}"
              class="bus-item bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm hover:shadow-md transition-shadow duration-surface-enter overflow-hidden flex flex-col justify-between h-full"
            >
              <div>
                <div class="relative">
                  <img
                    src="{{ $bus->foto }}"
                    alt="{{ $bus->nama_bus }} ({{ $bus->plat_nomor }})"
                    data-fallback="true"
                    class="w-full h-48 object-cover"
                  >
                  <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-charcoal/85 text-pure-white font-mono text-label-sm">
                    {{ $bus->plat_nomor }}
                  </span>
                </div>
                <div class="p-5 flex flex-col gap-gutter-sm">
                  <div class="flex items-center justify-between gap-gutter-xs">
                    <span class="px-3 py-1 rounded-full bg-light-primary text-pure-white font-label text-label-sm">{{ $bus->label_kategori }}</span>
                    <span class="px-2.5 py-1 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">
                      {{ $bus->status }}
                    </span>
                  </div>
                  <h2 class="font-title text-title-lg text-charcoal-text">{{ $bus->nama_bus }}</h2>
                  <p class="font-body text-body-md text-muted-slate tabular-nums">
                    Kapasitas: {{ $bus->label_kapasitas }}
                    @if ($bus->sasis)
                      • {{ $bus->sasis }}
                    @endif
                  </p>
                  @if ($bus->fasilitas)
                    <p class="font-body text-label-sm text-muted-slate line-clamp-2">{{ $bus->fasilitas }}</p>
                  @endif
                </div>
              </div>
              <div class="px-5 pb-5 pt-3 border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-xs">
                  <span class="font-title text-title-md text-charcoal-text tabular-nums">
                    {{ $bus->formattedTarif() }} <span class="font-body text-body-md text-muted-slate">/hari</span>
                  </span>
                  <a href="{{ route('kalender.index', ['bus' => $bus->id]) }}" class="inline-flex items-center gap-1 text-light-primary hover:underline font-label text-label-sm">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                    <span>Cek Jadwal</span>
                  </a>
                </div>
                <div class="grid grid-cols-2 gap-gutter-xs">
                  <a href="{{ route('armada.show', $bus) }}" class="text-center py-2.5 rounded-full border border-light-outline-variant font-label text-label-sm text-charcoal-text hover:border-brand-orange transition-colors duration-state-change">Detail</a>
                  @if (auth()->user()?->isStaff())
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="text-center py-2.5 rounded-full bg-charcoal text-pure-white font-label text-label-sm hover:bg-brand-orange transition-colors duration-state-change">Portal Staf</a>
                  @elseif ($bus->isTersedia())
                    <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $bus->id]) }}" class="text-center py-2.5 rounded-full bg-light-primary text-pure-white font-label text-label-sm hover:bg-brand-orange-hover transition-colors duration-state-change">Pesan Sekarang</a>
                  @else
                    <span class="text-center py-2.5 rounded-full bg-soft-gray text-muted-slate font-label text-label-sm cursor-not-allowed">Tidak Tersedia</span>
                  @endif
                </div>
              </div>
            </article>
          @endforeach
        </section>
      @endif

    </main>

    <x-footer />
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var input = document.getElementById('catalog-search');
      var cards = document.querySelectorAll('.bus-item');
      if (!input || !cards.length) return;
      input.addEventListener('input', function () {
        var term = input.value.trim().toLowerCase();
        cards.forEach(function (card) {
          var text = card.textContent.toLowerCase();
          card.classList.toggle('hidden', term !== '' && !text.includes(term));
        });
      });
    })();
  </script>
@endpush
