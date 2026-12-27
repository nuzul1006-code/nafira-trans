@extends('layouts.nafira')

@section('title', 'Kalender Ketersediaan Armada — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="kalender" />

    <!-- AUTO-SLIDING PHOTO CALENDAR HERO -->
    <section class="relative bg-ocean-deep text-pure-white pt-10 pb-20 overflow-hidden">
      <x-auto-photo-bg :interval="5500" variant="banner" />
      <div class="relative z-10 max-w-7xl mx-auto px-page-margin">
        <nav aria-label="Breadcrumb" class="hero-breadcrumb mb-5">
          <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">home</span>
            <span>Beranda</span>
          </a>
          <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
          <span class="text-pure-white font-semibold">Kalender Ketersediaan</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
          <div class="flex flex-col items-start gap-2.5 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-pure-white/10 border border-brand-orange/35 font-label text-label-sm text-brand-orange uppercase tracking-wider">
              <span class="w-1.5 h-1.5 rounded-full bg-brand-orange animate-pulse" aria-hidden="true"></span>
              <span>Jadwal Real-Time Anti Double-Booking</span>
            </span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[34px] sm:leading-[42px] lg:text-[42px] lg:leading-[48px] text-pure-white text-balance">
              Kalender Ketersediaan Armada
            </h1>
            <p class="font-body text-body-lg text-dark-on-surface-variant/95 text-pretty">
              Pilih unit bus untuk memantau jadwal terisi secara real-time, lalu klik tanggal tersedia (minimal H-1) untuk menghitung estimasi biaya sewa.
            </p>
          </div>

          <a href="{{ route('armada.index') }}" class="group hero-cta-pill shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
            <span class="hero-cta-icon">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">directions_bus</span>
            </span>
            <span>Lihat Semua Armada</span>
            <span class="material-symbols-outlined text-[17px] text-light-primary transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </div>
    </section>

    <main id="kalender" class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        <!-- LEFT: INTERACTIVE CALENDAR PANEL (8 cols) -->
        <section class="lg:col-span-8 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-5 sm:p-6 flex flex-col gap-5">

          <!-- Unit Selector Row -->
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-light-outline-variant">
            <label class="flex-1 flex flex-col gap-1.5">
              <span class="font-label text-label-sm text-charcoal-text uppercase tracking-wider flex items-center gap-1.5">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">directions_bus</span>
                <span>Pilih Unit Armada</span>
              </span>
              <select id="bus-selector" class="w-full rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 cursor-pointer">
                @foreach ($buses as $bus)
                  <option
                    value="{{ $bus->id }}"
                    data-rate="{{ (int) $bus->tarif_per_hari }}"
                    data-name="{{ $bus->nama_bus }}"
                    data-plat="{{ $bus->plat_nomor }}"
                    data-kapasitas="{{ $bus->label_kapasitas }}"
                    data-kategori="{{ $bus->label_kategori }}"
                    data-foto="{{ $bus->foto }}"
                    data-status="{{ $bus->status }}"
                    @selected($selectedBus && $selectedBus->id === $bus->id)
                  >
                    {{ $bus->nama_bus }} ({{ $bus->label_kapasitas }}) — {{ $bus->plat_nomor }}
                  </option>
                @endforeach
              </select>
            </label>

            <button
              id="reset-selection-btn"
              type="button"
              class="inline-flex w-full sm:w-auto items-center justify-center gap-1.5 px-4 py-3 rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white hover:border-light-primary text-charcoal-text font-label text-label-sm transition-all duration-state-change cursor-pointer shrink-0"
            >
              <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">restart_alt</span>
              <span>Reset Tanggal</span>
            </button>
          </div>

          <!-- Month Toolbar & Status Indicator -->
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 sm:gap-2">
              <button id="prev-month" type="button" class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white hover:border-light-primary text-charcoal-text transition-all duration-state-change active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange" aria-label="Bulan sebelumnya">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
              </button>
              <h2 id="month-label" class="font-headline text-[18px] sm:text-headline-md text-charcoal-text px-1.5 sm:px-2 min-w-[138px] sm:min-w-[170px] text-center"></h2>
              <button id="next-month" type="button" class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white hover:border-light-primary text-charcoal-text transition-all duration-state-change active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange" aria-label="Bulan berikutnya">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
              </button>
            </div>

            <div class="flex items-center gap-2">
              <span id="calendar-loading" class="hidden inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-ice-tint text-light-primary font-label text-label-sm">
                <span class="w-2 h-2 rounded-full bg-light-primary animate-ping" aria-hidden="true"></span>
                <span>Memuat...</span>
              </span>
              <button id="today-month" type="button" class="px-3.5 py-2.5 rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white hover:border-light-primary text-charcoal-text font-label text-label-sm transition-all duration-state-change cursor-pointer">
                Bulan Ini
              </button>
            </div>
          </div>

          <!-- Legend -->
          <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-x-4 sm:gap-x-5 gap-y-2 px-3.5 sm:px-4 py-3 rounded-xl bg-soft-gray border border-light-outline-variant/70">
            <span class="inline-flex items-center gap-2 font-label text-label-sm text-charcoal-text">
              <span class="w-3.5 h-3.5 rounded-md bg-emerald-bg border border-emerald-text/50 inline-block"></span>
              <span>Tersedia</span>
            </span>
            <span class="inline-flex items-center gap-2 font-label text-label-sm text-charcoal-text">
              <span class="w-3.5 h-3.5 rounded-md bg-light-primary inline-block"></span>
              <span>Dipilih</span>
            </span>
            <span class="inline-flex items-center gap-2 font-label text-label-sm text-charcoal-text">
              <span class="w-3.5 h-3.5 rounded-md bg-light-error/15 border border-light-error/60 inline-block"></span>
              <span>Sudah Dipesan</span>
            </span>
            <span class="inline-flex items-center gap-2 font-label text-label-sm text-muted-slate">
              <span class="w-3.5 h-3.5 rounded-md bg-pure-white border border-light-outline-variant inline-block"></span>
              <span>H-0 / Lampau</span>
            </span>
          </div>

          <!-- 7-Column Weekday Header -->
          <div class="grid grid-cols-7 gap-1 sm:gap-2 text-center">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
              <span class="font-label text-[11px] sm:text-label-sm text-muted-slate py-1.5 uppercase tracking-wider">{{ $dayName }}</span>
            @endforeach
          </div>

          <!-- Calendar Dates Grid -->
          <div id="calendar-grid" class="grid grid-cols-7 gap-1 sm:gap-2 transition-opacity duration-200"></div>

          <!-- Helpful Hint Footer -->
          <p class="font-body text-body-md text-muted-slate flex items-center gap-2 pt-2 border-t border-light-outline-variant/60">
            <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">tips_and_updates</span>
            <span>Tips: Klik tanggal mulai lalu klik tanggal selesai untuk memilih rentang beberapa hari sekaligus.</span>
          </p>
        </section>

        <!-- RIGHT: STICKY GLASS VIP UNIT PREVIEW & LIVE ESTIMATOR (4 cols) -->
        <aside class="lg:col-span-4 lg:sticky lg:top-24 flex flex-col gap-5">
          <div class="bg-pure-white rounded-3xl border border-light-primary/25 shadow-ocean-md overflow-hidden">

            <!-- Selected Bus Glass VIP Showcase -->
            <div class="relative aspect-[16/10] bg-ocean-deep overflow-hidden">
              <img
                id="preview-bus-photo"
                src="{{ $selectedBus?->foto }}"
                alt="{{ $selectedBus?->nama_bus ?? 'Armada Nafira Trans' }}"
                data-fallback="true"
                class="w-full h-full object-cover"
              >
              <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/90 via-ocean-deep/15 to-transparent" aria-hidden="true"></div>

              <div class="absolute inset-x-3 bottom-3 rounded-2xl bg-ocean-deep/78 backdrop-blur-xl border border-pure-white/20 px-4 py-3 flex flex-col gap-1 shadow-ocean-sm">
                <div class="flex items-center justify-between gap-2">
                  <span id="preview-bus-kategori" class="font-nav text-[10.5px] font-semibold uppercase tracking-widest text-brand-orange">
                    {{ $selectedBus?->label_kategori }}
                  </span>
                  <span id="preview-bus-plat" class="font-mono text-[11px] text-pure-white/95 bg-pure-white/12 border border-pure-white/15 px-2 py-0.5 rounded-md shrink-0">
                    {{ $selectedBus?->plat_nomor }}
                  </span>
                </div>
                <h3 id="preview-bus-name" class="font-headline text-[19px] leading-snug text-pure-white truncate">{{ $selectedBus?->nama_bus }}</h3>
                <p id="preview-bus-meta" class="font-body text-[12.5px] text-dark-on-surface-variant tabular-nums">
                  {{ $selectedBus?->label_kapasitas }} • {{ $selectedBus?->formattedTarif() }}/hari
                </p>
              </div>
            </div>

            <!-- Live Selection Breakdown -->
            <div class="p-5 sm:p-6 flex flex-col gap-4">
              <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Ringkasan Jadwal</span>
                <button id="mobile-reset-btn" type="button" class="hidden font-label text-label-sm text-light-primary hover:text-charcoal cursor-pointer">
                  Reset
                </button>
              </div>

              <div id="selection-summary" class="rounded-xl bg-soft-gray border border-light-outline-variant p-4 font-body text-body-md text-muted-slate leading-relaxed">
                Klik tanggal tersedia (minimal H-1) di kalender untuk menghitung estimasi biaya sewa.
              </div>

              <!-- Conflict Alert (hidden by default) -->
              <div id="conflict-alert" role="alert" class="hidden rounded-xl bg-status-amber-bg border border-status-amber-text/25 text-status-amber-text px-4 py-3 font-label text-label-sm flex items-start gap-2">
                <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">warning</span>
                <span>Rentang tanggal yang dipilih melewati hari yang sudah dipesan. Silakan pilih rentang kosong tanpa jeda terisi.</span>
              </div>

              <!-- Price Estimate Row -->
              <div id="estimate-box" class="hidden rounded-2xl bg-ice-tint border border-brand-orange/30 p-4 flex flex-col gap-1">
                <div class="flex items-center justify-between text-body-md text-muted-slate">
                  <span id="estimate-duration" class="tabular-nums">0 Hari Sewa</span>
                  <span id="estimate-rate" class="font-mono text-label-sm tabular-nums"></span>
                </div>
                <div class="flex items-baseline justify-between pt-1.5 border-t border-brand-orange/25">
                  <span class="font-label text-label-sm text-charcoal-text uppercase">Estimasi Total</span>
                  <span id="estimate-total" class="font-headline text-headline-md text-ocean-navy tabular-nums">Rp 0</span>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="flex flex-col gap-2.5 pt-1">
                @if (auth()->user()?->isStaff())
                  <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-lg transition-all duration-state-change active:scale-[0.98]">
                    <span>Dashboard Staf</span>
                    <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                  </a>
                @else
                  <a id="booking-cta-link" href="{{ route('pelanggan.pemesanan.create', array_filter(['bus' => $selectedBus?->id])) }}" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg shadow-ocean-md transition-all duration-state-change active:scale-[0.98]">
                    <span id="booking-cta-label">Lanjut ke Form Pemesanan</span>
                    <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                  </a>
                @endif

                <a id="detail-bus-link" href="{{ $selectedBus ? route('armada.show', $selectedBus) : route('armada.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-light-outline-variant bg-pure-white hover:border-light-primary hover:bg-soft-gray text-charcoal-text font-label text-label-sm transition-all duration-state-change active:scale-[0.98]">
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">info</span>
                  <span>Lihat Detail Bus</span>
                </a>
              </div>
            </div>
          </div>
        </aside>

      </div>
    </main>

    <x-footer />
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
      var shortMonthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      var initialYear = {{ $initialYear }};
      var initialMonth = {{ $initialMonth }};
      var currentYear = initialYear;
      var currentMonth = initialMonth; // 1-12
      var bookedDates = new Set(@json($initialBookedDates));
      var selectedDates = new Set();

      var selector = document.getElementById('bus-selector');
      var grid = document.getElementById('calendar-grid');
      var monthLabel = document.getElementById('month-label');
      var loadingBadge = document.getElementById('calendar-loading');
      var summary = document.getElementById('selection-summary');
      var conflictAlert = document.getElementById('conflict-alert');
      var estimateBox = document.getElementById('estimate-box');
      var estimateDuration = document.getElementById('estimate-duration');
      var estimateRate = document.getElementById('estimate-rate');
      var estimateTotal = document.getElementById('estimate-total');
      var resetBtn = document.getElementById('reset-selection-btn');
      var mobileResetBtn = document.getElementById('mobile-reset-btn');
      var detailLink = document.getElementById('detail-bus-link');
      var bookingCtaLink = document.getElementById('booking-cta-link');

      var previewPhoto = document.getElementById('preview-bus-photo');
      var previewPlat = document.getElementById('preview-bus-plat');
      var previewKategori = document.getElementById('preview-bus-kategori');
      var previewName = document.getElementById('preview-bus-name');
      var previewMeta = document.getElementById('preview-bus-meta');

      var eventsEndpoint = @json(route('kalender.events'));
      var detailBaseUrl = @json(url('/armada'));
      var bookingBaseUrl = @json(route('pelanggan.pemesanan.create'));
      var todayStr = @json(now()->toDateString());
      var minBookingDate = @json(now()->addDay()->toDateString());

      function formatRupiah(amount) {
        return 'Rp ' + Number(amount).toLocaleString('id-ID');
      }

      function pad2(n) {
        return n < 10 ? '0' + n : String(n);
      }

      function formatIndoDate(isoStr) {
        var parts = isoStr.split('-');
        return Number(parts[2]) + ' ' + shortMonthNames[Number(parts[1]) - 1] + ' ' + parts[0];
      }

      function syncBusPreview() {
        var opt = selector ? selector.options[selector.selectedIndex] : null;
        if (!opt) return;
        if (previewPhoto && opt.dataset.foto) {
          delete previewPhoto.dataset.fallbackApplied;
          previewPhoto.src = opt.dataset.foto;
          previewPhoto.alt = opt.dataset.name || 'Armada Nafira Trans';
        }
        if (previewPlat) previewPlat.textContent = opt.dataset.plat || '';
        if (previewKategori) previewKategori.textContent = opt.dataset.kategori || '';
        if (previewName) previewName.textContent = opt.dataset.name || '';
        if (previewMeta) {
          previewMeta.textContent = (opt.dataset.kapasitas || '') + ' • ' + formatRupiah(opt.dataset.rate || 0) + '/hari';
        }
        if (detailLink) {
          detailLink.href = detailBaseUrl + '/' + opt.value;
        }
      }

      function hasBookedInRange(startIso, endIso) {
        var cursor = new Date(startIso + 'T00:00:00');
        var end = new Date(endIso + 'T00:00:00');
        while (cursor <= end) {
          var iso = cursor.getFullYear() + '-' + pad2(cursor.getMonth() + 1) + '-' + pad2(cursor.getDate());
          if (bookedDates.has(iso)) return true;
          cursor.setDate(cursor.getDate() + 1);
        }
        return false;
      }

      function updateBookingLink(sortedDates, hasConflict) {
        if (!bookingCtaLink || !selector) return;
        var params = new URLSearchParams();
        if (selector.value) {
          params.set('bus', selector.value);
        }
        if (sortedDates.length > 0 && !hasConflict) {
          params.set('tgl_mulai', sortedDates[0]);
          params.set('tgl_selesai', sortedDates[sortedDates.length - 1]);
        }
        var qs = params.toString();
        bookingCtaLink.href = bookingBaseUrl + (qs ? '?' + qs : '');
      }

      function updateSummary() {
        var opt = selector.options[selector.selectedIndex];
        var rate = Number(opt ? opt.dataset.rate : 0);
        var sorted = Array.from(selectedDates).sort();
        var hasSelection = sorted.length > 0;

        if (mobileResetBtn) mobileResetBtn.classList.toggle('hidden', !hasSelection);

        if (!hasSelection) {
          if (conflictAlert) conflictAlert.classList.add('hidden');
          if (estimateBox) estimateBox.classList.add('hidden');
          summary.className = 'rounded-xl bg-soft-gray border border-light-outline-variant p-4 font-body text-body-md text-muted-slate leading-relaxed';
          summary.textContent = 'Klik tanggal tersedia (minimal H-1) di kalender untuk menghitung estimasi biaya sewa.';
          updateBookingLink(sorted, false);
          return;
        }

        var startIso = sorted[0];
        var endIso = sorted[sorted.length - 1];
        var conflict = hasBookedInRange(startIso, endIso);
        updateBookingLink(sorted, conflict);

        var startDate = new Date(startIso + 'T00:00:00');
        var endDate = new Date(endIso + 'T00:00:00');
        var rangeDays = Math.round((endDate - startDate) / 86400000) + 1;
        var total = rangeDays * rate;

        if (conflictAlert) conflictAlert.classList.toggle('hidden', !conflict);
        if (estimateBox) estimateBox.classList.toggle('hidden', conflict);

        summary.className = 'rounded-xl bg-soft-gray border border-light-outline-variant p-4 flex flex-col gap-1.5';
        summary.innerHTML =
          '<div class="flex items-center justify-between text-body-md"><span class="text-muted-slate">Berangkat</span><strong class="font-label text-charcoal-text tabular-nums">' + formatIndoDate(startIso) + '</strong></div>' +
          '<div class="flex items-center justify-between text-body-md"><span class="text-muted-slate">Selesai</span><strong class="font-label text-charcoal-text tabular-nums">' + formatIndoDate(endIso) + '</strong></div>';

        if (!conflict) {
          if (estimateDuration) estimateDuration.textContent = rangeDays + ' Hari Sewa';
          if (estimateRate) estimateRate.textContent = formatRupiah(rate) + ' × ' + rangeDays;
          if (estimateTotal) estimateTotal.textContent = formatRupiah(total);
        }
      }

      function renderCalendar() {
        monthLabel.textContent = monthNames[currentMonth - 1] + ' ' + currentYear;
        grid.innerHTML = '';

        var sorted = Array.from(selectedDates).sort();
        var rangeStart = sorted.length ? sorted[0] : null;
        var rangeEnd = sorted.length ? sorted[sorted.length - 1] : null;

        var firstDay = new Date(currentYear, currentMonth - 1, 1);
        var startWeekday = (firstDay.getDay() + 6) % 7; // Monday = 0
        var daysInMonth = new Date(currentYear, currentMonth, 0).getDate();

        for (var i = 0; i < startWeekday; i++) {
          var emptyCell = document.createElement('div');
          emptyCell.className = 'min-h-[48px] sm:min-h-[56px] rounded-xl bg-soft-gray/40';
          emptyCell.setAttribute('aria-hidden', 'true');
          grid.appendChild(emptyCell);
        }

        for (var day = 1; day <= daysInMonth; day++) {
          var dateStr = currentYear + '-' + pad2(currentMonth) + '-' + pad2(day);
          var isBooked = bookedDates.has(dateStr);
          var isPastOrToday = dateStr < minBookingDate;
          var isToday = dateStr === todayStr;
          var isEndpoint = selectedDates.has(dateStr) && (dateStr === rangeStart || dateStr === rangeEnd);
          var isInRange = rangeStart && rangeEnd && dateStr > rangeStart && dateStr < rangeEnd && !isBooked && !isPastOrToday;

          var btn = document.createElement('button');
          btn.type = 'button';
          btn.dataset.date = dateStr;
          btn.setAttribute('aria-label', formatIndoDate(dateStr) + (isBooked ? ' (Sudah dipesan)' : isPastOrToday ? ' (Tidak tersedia)' : ' (Tersedia)'));
          btn.setAttribute('aria-pressed', String(isEndpoint || isInRange));

          var contentHtml = '<span class="tabular-nums">' + day + '</span>';
          if (isToday) {
            contentHtml += '<span class="block text-[9px] leading-none uppercase tracking-wider mt-0.5 opacity-80">Hari ini</span>';
          }
          btn.innerHTML = contentHtml;

          if (isBooked) {
            btn.disabled = true;
            btn.title = 'Sudah dipesan';
            btn.className = 'min-h-[48px] sm:min-h-[56px] rounded-xl border border-light-error/35 bg-light-error/10 text-light-error font-label text-label-lg cursor-not-allowed line-through flex flex-col items-center justify-center';
          } else if (isPastOrToday) {
            btn.disabled = true;
            btn.title = 'Pemesanan minimal H-1 sebelum keberangkatan';
            btn.className = 'min-h-[48px] sm:min-h-[56px] rounded-xl border border-light-outline-variant/60 bg-soft-gray text-muted-slate/55 font-label text-label-lg cursor-not-allowed flex flex-col items-center justify-center';
          } else if (isEndpoint) {
            btn.className = 'min-h-[48px] sm:min-h-[56px] rounded-xl border border-light-primary bg-light-primary text-pure-white font-label text-label-lg shadow-ocean-sm transition-all duration-state-change active:scale-95 cursor-pointer flex flex-col items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange';
          } else if (isInRange) {
            btn.className = 'min-h-[48px] sm:min-h-[56px] rounded-xl border border-brand-orange/60 bg-ice-tint text-ocean-navy font-label text-label-lg transition-all duration-state-change active:scale-95 cursor-pointer flex flex-col items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange';
          } else {
            btn.className = 'min-h-[48px] sm:min-h-[56px] rounded-xl border border-emerald-text/25 bg-emerald-bg/85 text-emerald-text hover:border-brand-orange hover:bg-emerald-bg hover:-translate-y-0.5 font-label text-label-lg transition-all duration-state-change active:scale-95 cursor-pointer flex flex-col items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange';
          }

          if (!isBooked && !isPastOrToday) {
            btn.addEventListener('click', (function (d) {
              return function () {
                if (selectedDates.has(d)) {
                  selectedDates.delete(d);
                } else if (selectedDates.size >= 2) {
                  selectedDates.clear();
                  selectedDates.add(d);
                } else {
                  selectedDates.add(d);
                }
                renderCalendar();
                updateSummary();
              };
            })(dateStr));
          }

          grid.appendChild(btn);
        }

        updateSummary();
      }

      function fetchEvents() {
        var busId = selector.value;
        syncBusPreview();
        if (loadingBadge) loadingBadge.classList.remove('hidden');
        grid.classList.add('opacity-55');

        fetch(eventsEndpoint + '?bus_id=' + encodeURIComponent(busId) + '&year=' + currentYear + '&month=' + currentMonth, {
          headers: { 'Accept': 'application/json' }
        })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            bookedDates = new Set(data.booked_dates || []);
            Array.from(selectedDates).forEach(function (d) {
              if (bookedDates.has(d)) selectedDates.delete(d);
            });
            renderCalendar();
          })
          .catch(function () {
            renderCalendar();
          })
          .finally(function () {
            if (loadingBadge) loadingBadge.classList.add('hidden');
            grid.classList.remove('opacity-55');
          });
      }

      function clearSelection() {
        selectedDates.clear();
        renderCalendar();
      }

      selector.addEventListener('change', function () {
        selectedDates.clear();
        fetchEvents();
      });

      if (resetBtn) resetBtn.addEventListener('click', clearSelection);
      if (mobileResetBtn) mobileResetBtn.addEventListener('click', clearSelection);

      document.getElementById('prev-month').addEventListener('click', function () {
        currentMonth -= 1;
        if (currentMonth < 1) {
          currentMonth = 12;
          currentYear -= 1;
        }
        fetchEvents();
      });

      document.getElementById('next-month').addEventListener('click', function () {
        currentMonth += 1;
        if (currentMonth > 12) {
          currentMonth = 1;
          currentYear += 1;
        }
        fetchEvents();
      });

      document.getElementById('today-month').addEventListener('click', function () {
        currentYear = initialYear;
        currentMonth = initialMonth;
        fetchEvents();
      });

      syncBusPreview();
      renderCalendar();
    })();
  </script>
@endpush
