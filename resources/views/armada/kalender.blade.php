@extends('layouts.nafira')

@section('title', 'Kalender Ketersediaan Armada — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="kalender" />

    <main id="kalender" class="flex-1 max-w-7xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-lg">

      <!-- Page Header & Bus Selector -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
        <div>
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Jadwal Real-Time Database</span>
          <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text">Kalender Ketersediaan Armada</h1>
          <p class="font-body text-body-md text-muted-slate mt-1">Pilih unit bus untuk melihat tanggal yang sudah terisi dan memilih rentang tanggal sewa Anda.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-md">
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-muted-slate">Pilih Unit Armada</span>
            <select id="bus-selector" class="rounded-full border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text focus:border-brand-orange focus:ring-brand-orange">
              @foreach ($buses as $bus)
                <option
                  value="{{ $bus->id }}"
                  data-rate="{{ (int) $bus->tarif_per_hari }}"
                  data-name="{{ $bus->nama_bus }}"
                  data-plat="{{ $bus->plat_nomor }}"
                  @selected($selectedBus && $selectedBus->id === $bus->id)
                >
                  {{ $bus->nama_bus }} ({{ $bus->label_kapasitas }}) — {{ $bus->plat_nomor }}
                </option>
              @endforeach
            </select>
          </label>
        </div>
      </section>

      <!-- Calendar Card -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-lg">
        <!-- Toolbar & Legend -->
        <div class="flex flex-wrap items-center justify-between gap-gutter-md pb-4 border-b border-light-outline-variant">
          <div class="flex items-center gap-gutter-sm">
            <button id="prev-month" type="button" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-soft-gray hover:bg-pure-white text-charcoal-text" aria-label="Bulan sebelumnya">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
            </button>
            <h2 id="month-label" class="font-headline text-headline-md text-charcoal-text px-2"></h2>
            <button id="next-month" type="button" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-soft-gray hover:bg-pure-white text-charcoal-text" aria-label="Bulan berikutnya">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </button>
          </div>

          <div class="flex flex-wrap items-center gap-gutter-md">
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-charcoal-text">
              <span class="w-3.5 h-3.5 rounded-sm bg-emerald-bg border border-emerald-text inline-block"></span>
              <span>Tersedia (Klik untuk pilih)</span>
            </span>
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-charcoal-text">
              <span class="w-3.5 h-3.5 rounded-sm bg-light-error/15 border border-light-error inline-block"></span>
              <span>Sudah Dipesan</span>
            </span>
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-charcoal-text">
              <span class="w-3.5 h-3.5 rounded-sm bg-light-primary inline-block"></span>
              <span>Tanggal Dipilih</span>
            </span>
          </div>
        </div>

        <!-- 7-Column Calendar Month Grid -->
        <div class="grid grid-cols-7 gap-gutter-xs text-center">
          <span class="font-label text-label-sm text-muted-slate py-2 uppercase">Sen</span>
          <span class="font-label text-label-sm text-muted-slate py-2 uppercase">Sel</span>
          <span class="font-label text-label-sm text-muted-slate py-2 uppercase">Rab</span>
          <span class="font-label text-label-sm text-muted-slate py-2 uppercase">Kam</span>
          <span class="font-label text-label-sm text-muted-slate py-2 uppercase">Jum</span>
          <span class="font-label text-label-sm text-muted-slate py-2 uppercase">Sab</span>
          <span class="font-label text-label-sm text-muted-slate py-2 uppercase">Min</span>
        </div>

        <div id="calendar-grid" class="grid grid-cols-7 gap-gutter-xs"></div>

        <!-- Bottom Selection Action Bar -->
        <div class="bg-soft-gray rounded-xl border border-light-outline-variant p-4 flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-muted-slate uppercase">Jadwal Dipilih</span>
            <p id="selection-summary" class="font-title text-title-md text-charcoal-text tabular-nums">
              Klik tanggal tersedia di atas untuk menghitung estimasi biaya sewa.
            </p>
          </div>
          <div class="flex flex-wrap gap-gutter-sm">
            <a id="detail-bus-link" href="{{ $selectedBus ? route('armada.show', $selectedBus) : route('armada.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-5 py-3 rounded-full border border-light-outline-variant bg-pure-white hover:bg-soft-gray text-charcoal-text font-label text-label-sm">
              <span>Lihat Detail Bus</span>
            </a>
            @if (auth()->user()?->isStaff())
              <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="inline-flex items-center justify-center gap-gutter-xs px-6 py-3 rounded-full bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
                <span>Dashboard Staf</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            @else
              <a id="booking-cta-link" href="{{ route('pelanggan.pemesanan.create', array_filter(['bus' => $selectedBus?->id])) }}" class="inline-flex items-center justify-center gap-gutter-xs px-6 py-3 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
                <span id="booking-cta-label">Lanjut ke Form Pemesanan</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            @endif
          </div>
        </div>
      </section>

    </main>

    <x-footer />
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
      var currentYear = {{ $initialYear }};
      var currentMonth = {{ $initialMonth }}; // 1-12
      var bookedDates = new Set(@json($initialBookedDates));
      var selectedDates = new Set();

      var selector = document.getElementById('bus-selector');
      var grid = document.getElementById('calendar-grid');
      var monthLabel = document.getElementById('month-label');
      var summary = document.getElementById('selection-summary');
      var detailLink = document.getElementById('detail-bus-link');
      var bookingCtaLink = document.getElementById('booking-cta-link');
      var eventsEndpoint = @json(route('kalender.events'));
      var detailBaseUrl = @json(url('/armada'));
      var bookingBaseUrl = @json(route('pelanggan.pemesanan.create'));
      var minBookingDate = @json(now()->addDay()->toDateString());

      function formatRupiah(amount) {
        return 'Rp ' + Number(amount).toLocaleString('id-ID');
      }

      function pad2(n) {
        return n < 10 ? '0' + n : String(n);
      }

      function updateBookingLink(sortedDates) {
        if (!bookingCtaLink || !selector) return;
        var params = new URLSearchParams();
        if (selector.value) {
          params.set('bus', selector.value);
        }
        if (sortedDates.length > 0) {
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
        updateBookingLink(sorted);
        if (sorted.length === 0) {
          summary.textContent = 'Klik tanggal tersedia (minimal H-1) di atas untuk menghitung estimasi biaya sewa.';
          return;
        }
        var startDate = new Date(sorted[0] + 'T00:00:00');
        var endDate = new Date(sorted[sorted.length - 1] + 'T00:00:00');
        var rangeDays = Math.round((endDate - startDate) / 86400000) + 1;
        var total = rangeDays * rate;
        summary.textContent = rangeDays + ' Hari sewa (' + sorted[0] + (rangeDays > 1 ? ' s.d. ' + sorted[sorted.length - 1] : '') + ') • Estimasi ' + formatRupiah(total);
      }

      function renderCalendar() {
        monthLabel.textContent = monthNames[currentMonth - 1] + ' ' + currentYear;
        grid.innerHTML = '';

        var firstDay = new Date(currentYear, currentMonth - 1, 1);
        var startWeekday = (firstDay.getDay() + 6) % 7; // Monday = 0
        var daysInMonth = new Date(currentYear, currentMonth, 0).getDate();

        for (var i = 0; i < startWeekday; i++) {
          var emptyCell = document.createElement('div');
          emptyCell.className = 'h-14 rounded-xl bg-soft-gray/40';
          grid.appendChild(emptyCell);
        }

        for (var day = 1; day <= daysInMonth; day++) {
          var dateStr = currentYear + '-' + pad2(currentMonth) + '-' + pad2(day);
          var isBooked = bookedDates.has(dateStr);
          var isPastOrToday = dateStr < minBookingDate;
          var isSelected = selectedDates.has(dateStr);

          var btn = document.createElement('button');
          btn.type = 'button';
          btn.textContent = String(day);
          btn.dataset.date = dateStr;

          if (isBooked) {
            btn.disabled = true;
            btn.title = 'Sudah dipesan';
            btn.className = 'h-14 rounded-xl border border-light-error/40 bg-light-error/10 text-light-error font-label text-label-lg cursor-not-allowed line-through';
          } else if (isPastOrToday) {
            btn.disabled = true;
            btn.title = 'Pemesanan minimal H-1 sebelum keberangkatan';
            btn.className = 'h-14 rounded-xl border border-light-outline-variant/60 bg-soft-gray text-muted-slate/60 font-label text-label-lg cursor-not-allowed';
          } else if (isSelected) {
            btn.className = 'h-14 rounded-xl border border-light-primary bg-light-primary text-pure-white font-label text-label-lg shadow-sm';
          } else {
            btn.className = 'h-14 rounded-xl border border-emerald-text/30 bg-emerald-bg text-emerald-text hover:border-brand-orange font-label text-label-lg transition-colors duration-state-change';
          }

          if (!isBooked && !isPastOrToday) {
            btn.addEventListener('click', (function (d) {
              return function () {
                if (selectedDates.has(d)) {
                  selectedDates.delete(d);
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
        if (detailLink) {
          detailLink.href = detailBaseUrl + '/' + busId;
        }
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
          });
      }

      selector.addEventListener('change', function () {
        selectedDates.clear();
        fetchEvents();
      });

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

      renderCalendar();
    })();
  </script>
@endpush
