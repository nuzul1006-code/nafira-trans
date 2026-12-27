@extends('layouts.nafira')

@section('title', 'Katalog Armada — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="armada" />

    <!-- AUTO-SLIDING PHOTO CATALOG HERO -->
    <section class="relative bg-ocean-deep text-pure-white pt-10 pb-20 overflow-hidden">
      <x-auto-photo-bg :interval="5500" variant="banner" />
      <div class="relative z-10 max-w-7xl mx-auto px-page-margin">
        <nav aria-label="Breadcrumb" class="hero-breadcrumb mb-5">
          <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">home</span>
            <span>Beranda</span>
          </a>
          <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
          <span class="text-pure-white font-semibold">Katalog Armada</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
          <div class="flex flex-col items-start gap-2.5 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-pure-white/10 border border-brand-orange/35 font-label text-label-sm text-brand-orange uppercase tracking-wider">
              <span class="w-1.5 h-1.5 rounded-full bg-brand-orange" aria-hidden="true"></span>
              <span>{{ $counts['all'] }} Unit Armada Resmi Operasional</span>
            </span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[34px] sm:leading-[42px] lg:text-[42px] lg:leading-[48px] text-pure-white text-balance">
              Katalog Armada Nafira Trans
            </h1>
            <p class="font-body text-body-lg text-dark-on-surface-variant/95 text-pretty">
              Bandingkan kapasitas kursi, sasis, fasilitas kabin, serta tarif harian transparan untuk perjalanan wisata maupun instansi Anda.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('kalender.index') }}" class="group hero-cta-pill focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
              <span class="hero-cta-icon">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
              </span>
              <span>Cek Kalender Ketersediaan</span>
              <span class="material-symbols-outlined text-[17px] text-light-primary transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <main id="katalog" class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10 flex flex-col gap-8">

      <!-- FLOATING SEARCH, CATEGORY FILTER & SORT BAR -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 sm:p-6 flex flex-col gap-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
          <!-- Category Filter Pills -->
          <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori armada">
            @php
              $filterPills = [
                ['key' => 'all', 'label' => 'Semua', 'count' => $counts['all']],
                ['key' => 'big', 'label' => 'Big Bus', 'count' => $counts['big']],
                ['key' => 'medium', 'label' => 'Medium Bus', 'count' => $counts['medium']],
                ['key' => 'elf', 'label' => 'Elf Long', 'count' => $counts['elf']],
              ];
            @endphp
            @foreach ($filterPills as $pill)
              @php $isActive = $activeKategori === $pill['key']; @endphp
              <a
                href="{{ route('armada.index', array_filter(['kategori' => $pill['key'] === 'all' ? null : $pill['key'], 'q' => $search ?: null])) }}"
                data-filter="{{ $pill['key'] }}"
                class="cat-filter inline-flex items-center gap-2 px-4 py-2.5 rounded-full font-label text-label-sm transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $isActive ? 'bg-charcoal text-pure-white shadow-ocean-sm' : 'bg-soft-gray text-charcoal-text border border-light-outline-variant hover:border-brand-orange hover:bg-pure-white' }}"
              >
                <span>{{ $pill['label'] }}</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] tabular-nums {{ $isActive ? 'bg-brand-orange text-charcoal-text' : 'bg-pure-white text-muted-slate border border-light-outline-variant' }}">
                  {{ $pill['count'] }}
                </span>
              </a>
            @endforeach
          </div>

          <!-- Search & Sort Controls -->
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
            <form method="GET" action="{{ route('armada.index') }}" class="relative flex-1 sm:w-72">
              @if ($activeKategori !== 'all')
                <input type="hidden" name="kategori" value="{{ $activeKategori }}">
              @endif
              <span class="material-symbols-outlined text-title-md text-muted-slate absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
              <input
                id="catalog-search"
                name="q"
                type="search"
                value="{{ $search }}"
                placeholder="Cari bus, kursi, atau plat..."
                aria-label="Cari armada berdasarkan nama, kapasitas, atau plat nomor"
                class="w-full rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white pl-10 pr-10 py-2.5 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
              >
              <button
                id="catalog-search-clear"
                type="button"
                aria-label="Bersihkan pencarian"
                class="{{ $search ? '' : 'hidden' }} absolute right-2.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full inline-flex items-center justify-center text-muted-slate hover:text-charcoal-text hover:bg-ice-tint transition-colors duration-state-change cursor-pointer"
              >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
              </button>
            </form>

            <label class="relative shrink-0">
              <span class="sr-only">Urutkan armada</span>
              <select
                id="catalog-sort"
                aria-label="Urutkan armada"
                class="w-full sm:w-auto rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white pl-3.5 pr-9 py-2.5 font-label text-label-sm text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 cursor-pointer"
              >
                <option value="default">Urutkan: Rekomendasi</option>
                <option value="price-asc">Tarif: Terendah</option>
                <option value="price-desc">Tarif: Tertinggi</option>
                <option value="seats-desc">Kapasitas: Terbesar</option>
              </select>
            </label>
          </div>
        </div>

        <!-- Active Filter Summary -->
        <div class="pt-3 border-t border-light-outline-variant/60 flex flex-wrap items-center justify-between gap-2">
          <p id="catalog-result-count" class="font-body text-body-md text-muted-slate tabular-nums">
            Menampilkan <strong class="text-charcoal-text">{{ $buses->count() }}</strong> armada siap jelajah
          </p>
          @if ($activeKategori !== 'all' || $search !== '')
            <a href="{{ route('armada.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-light-primary hover:text-charcoal transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
              <span>Reset Filter</span>
            </a>
          @endif
        </div>
      </section>

      @if ($buses->isEmpty())
        <section class="bg-pure-white rounded-3xl border border-light-outline-variant shadow-ocean-sm p-12 text-center flex flex-col items-center gap-4">
          <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-ice-tint text-light-primary">
            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">directions_bus</span>
          </span>
          <h2 class="font-headline text-headline-md text-charcoal-text">Armada Tidak Ditemukan</h2>
          <p class="font-body text-body-md text-muted-slate max-w-md">Tidak ada bus yang cocok dengan filter atau kata kunci pencarian Anda saat ini.</p>
          <a href="{{ route('armada.index') }}" class="mt-1 inline-flex items-center gap-2 px-6 py-3 rounded-full bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98]">
            <span>Tampilkan Semua Armada</span>
          </a>
        </section>
      @else
        <!-- Grid of Buses -->
        <section id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7 items-stretch">
          @foreach ($buses as $bus)
            @php
              $groupCat = str_starts_with($bus->kategori, 'big') ? 'big' : $bus->kategori;
            @endphp
            <x-fleet-card
              :bus="$bus"
              :delay="($loop->index % 3) * 65"
              heading-tag="h2"
              data-cat="{{ $groupCat }}"
              data-price="{{ (int) $bus->tarif_per_hari }}"
              data-seats="{{ (int) $bus->kapasitas }}"
              data-order="{{ $loop->index }}"
              class="bus-item"
            />
          @endforeach
        </section>

        <!-- Client-side Live Search Empty State -->
        <section id="catalog-live-empty" class="hidden bg-pure-white rounded-3xl border border-light-outline-variant shadow-ocean-sm p-12 text-center flex flex-col items-center gap-4">
          <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-ice-tint text-light-primary">
            <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">search_off</span>
          </span>
          <h2 class="font-headline text-headline-md text-charcoal-text">Pencarian Tidak Ditemukan</h2>
          <p class="font-body text-body-md text-muted-slate max-w-md">Coba gunakan kata kunci lain seperti jumlah kursi, nama sasis, atau nomor plat bus.</p>
          <button id="catalog-live-reset" type="button" class="mt-1 inline-flex items-center gap-2 px-6 py-3 rounded-full bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
            <span>Bersihkan Pencarian</span>
          </button>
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
      var clearBtn = document.getElementById('catalog-search-clear');
      var sortSelect = document.getElementById('catalog-sort');
      var grid = document.getElementById('catalog-grid');
      var countEl = document.getElementById('catalog-result-count');
      var liveEmpty = document.getElementById('catalog-live-empty');
      var liveReset = document.getElementById('catalog-live-reset');
      var cards = Array.prototype.slice.call(document.querySelectorAll('.bus-item'));

      if (!grid || !cards.length) return;

      function applySearchAndSort() {
        var term = input ? input.value.trim().toLowerCase() : '';
        if (clearBtn) {
          clearBtn.classList.toggle('hidden', term === '');
        }

        var visibleCount = 0;
        cards.forEach(function (card) {
          var text = card.textContent.toLowerCase();
          var hidden = term !== '' && !text.includes(term);
          card.classList.toggle('hidden', hidden);
          if (!hidden) visibleCount++;
        });

        if (sortSelect) {
          var mode = sortSelect.value;
          var sorted = cards.slice().sort(function (a, b) {
            if (mode === 'price-asc') {
              return Number(a.dataset.price) - Number(b.dataset.price);
            }
            if (mode === 'price-desc') {
              return Number(b.dataset.price) - Number(a.dataset.price);
            }
            if (mode === 'seats-desc') {
              return Number(b.dataset.seats) - Number(a.dataset.seats);
            }
            return Number(a.dataset.order) - Number(b.dataset.order);
          });
          sorted.forEach(function (card) {
            grid.appendChild(card);
          });
        }

        if (countEl) {
          countEl.innerHTML = 'Menampilkan <strong class="text-charcoal-text">' + visibleCount + '</strong> armada siap jelajah';
        }
        if (liveEmpty) {
          liveEmpty.classList.toggle('hidden', visibleCount > 0);
        }
        grid.classList.toggle('hidden', visibleCount === 0);
      }

      if (input) {
        input.addEventListener('input', applySearchAndSort);
      }
      if (sortSelect) {
        sortSelect.addEventListener('change', applySearchAndSort);
      }
      if (clearBtn && input) {
        clearBtn.addEventListener('click', function () {
          input.value = '';
          applySearchAndSort();
          input.focus();
        });
      }
      if (liveReset && input) {
        liveReset.addEventListener('click', function () {
          input.value = '';
          applySearchAndSort();
          input.focus();
        });
      }
    })();
  </script>
@endpush
