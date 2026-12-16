@extends('layouts.nafira')

@section('title', 'Form Pemesanan Armada — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  @php
    $user = Auth::user();
    $busData = $buses->mapWithKeys(fn ($b) => [$b->id => [
      'nama' => $b->nama_bus,
      'plat' => $b->plat_nomor,
      'kapasitas' => $b->kapasitas,
      'label' => $b->label_kapasitas,
      'tarif' => (int) $b->tarif_per_hari,
      'foto' => $b->foto,
      'tersedia' => $b->isTersedia(),
    ]]);
    $busId = (int) old('bus_id', $selectedBus?->id);
  @endphp

  <div class="min-h-screen flex flex-col">
    <x-customer-header active="pesan" />

    <main id="form-c05" class="flex-1 max-w-7xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-lg">

      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <div>
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Formulir Reservasi Resmi</span>
          <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-charcoal-text">Form Pemesanan Armada</h1>
        </div>
        <a href="{{ route('kalender.index', ['bus' => $busId]) }}" class="inline-flex items-center gap-gutter-xs text-light-primary font-label text-label-sm hover:underline">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
          <span>Ubah Tanggal di Kalender</span>
        </a>
      </div>

      <!-- Alert validasi (merah) -->
      @if ($errors->any())
        <div role="alert" class="bg-light-error/10 border border-light-error/30 text-light-error rounded-2xl p-4 flex items-start gap-gutter-sm">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-lg">Pesanan belum dapat diproses</span>
            <ul class="list-disc pl-5 font-body text-body-md">
              @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      <!-- Notice anti double-booking (dinamis) -->
      <div id="availability-notice" class="bg-emerald-bg border border-emerald-text/30 rounded-2xl p-4 flex items-start gap-gutter-sm">
        <span id="availability-icon" class="material-symbols-outlined text-title-lg text-emerald-text shrink-0" aria-hidden="true">verified_user</span>
        <div class="flex flex-col gap-0.5">
          <span id="availability-title" class="font-label text-label-lg text-emerald-text">Validasi Anti Double-Booking Aktif</span>
          <p id="availability-text" class="font-body text-body-md text-charcoal-text">Sistem memeriksa ketersediaan bus pada tanggal terpilih secara otomatis sebelum pesanan disimpan.</p>
        </div>
      </div>

      <form id="booking-form" method="POST" action="{{ route('pelanggan.pemesanan.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start" novalidate>
        @csrf

        <!-- Left: Form -->
        <div class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-md">
            <h2 class="font-title text-title-lg text-charcoal-text pb-2 border-b border-light-outline-variant">1. Detail Perjalanan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                <span class="font-label text-label-sm text-charcoal-text">Armada Dipilih</span>
                <select id="bus_id" name="bus_id" required class="rounded-xl border {{ $errors->has('bus_id') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text focus:border-brand-orange focus:ring-brand-orange">
                  @foreach ($buses as $bus)
                    <option value="{{ $bus->id }}" @selected($busId === $bus->id) @disabled(! $bus->isTersedia())>
                      {{ $bus->nama_bus }} ({{ $bus->label_kapasitas }}) — {{ $bus->formattedTarif() }}/hari{{ $bus->isTersedia() ? '' : ' • Tidak tersedia' }}
                    </option>
                  @endforeach
                </select>
                @error('bus_id') <span class="text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-charcoal-text">Tanggal Berangkat</span>
                <input id="tgl_mulai" type="date" name="tgl_mulai" required min="{{ $minDate }}" value="{{ old('tgl_mulai', $tglMulai) }}" class="rounded-xl border {{ $errors->has('tgl_mulai') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text focus:border-brand-orange focus:ring-brand-orange">
                @error('tgl_mulai') <span class="text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-charcoal-text">Tanggal Selesai</span>
                <input id="tgl_selesai" type="date" name="tgl_selesai" required min="{{ $minDate }}" value="{{ old('tgl_selesai', $tglSelesai) }}" class="rounded-xl border {{ $errors->has('tgl_selesai') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text focus:border-brand-orange focus:ring-brand-orange">
                @error('tgl_selesai') <span class="text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-charcoal-text">Kota Tujuan Wisata</span>
                <input type="text" name="tujuan" required maxlength="150" value="{{ old('tujuan') }}" placeholder="Contoh: Malang & Batu, Jawa Timur" class="rounded-xl border {{ $errors->has('tujuan') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text placeholder:text-muted-slate focus:border-brand-orange focus:ring-brand-orange">
                @error('tujuan') <span class="text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-charcoal-text">Jumlah Penumpang <span id="kapasitas-hint" class="text-muted-slate font-body"></span></span>
                <input id="jumlah_penumpang" type="number" name="jumlah_penumpang" required min="1" value="{{ old('jumlah_penumpang') }}" placeholder="Contoh: 30" class="rounded-xl border {{ $errors->has('jumlah_penumpang') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text tabular-nums placeholder:text-muted-slate focus:border-brand-orange focus:ring-brand-orange">
                @error('jumlah_penumpang') <span class="text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                <span class="font-label text-label-sm text-charcoal-text">Alamat Titik Penjemputan</span>
                <input type="text" name="titik_jemput" required maxlength="150" value="{{ old('titik_jemput') }}" placeholder="Contoh: Jl. Raya Ibu Tin, Pekandangan, Indramayu" class="rounded-xl border {{ $errors->has('titik_jemput') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text placeholder:text-muted-slate focus:border-brand-orange focus:ring-brand-orange">
                @error('titik_jemput') <span class="text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>
            </div>
          </div>

          <div class="flex flex-col gap-gutter-md">
            <h2 class="font-title text-title-lg text-charcoal-text pb-2 border-b border-light-outline-variant">2. Data Pemesan &amp; E-Invoice</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-charcoal-text">Nama Lengkap Pemesan</span>
                <input type="text" value="{{ $user->name }}" readonly class="rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-body text-body-md text-muted-slate">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-charcoal-text">Nomor WhatsApp Aktif</span>
                <input type="text" value="{{ $user->no_hp ?: '-' }}" readonly class="rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-mono text-mono-md text-muted-slate">
              </label>
              <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                <span class="font-label text-label-sm text-charcoal-text">Email (Untuk Pengiriman Invoice PDF)</span>
                <input type="email" value="{{ $user->email }}" readonly class="rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-body text-body-md text-muted-slate">
                <span class="text-label-sm text-muted-slate">Data diambil dari akun Anda. Ubah di <a href="{{ route('pelanggan.profil') }}" class="text-light-primary hover:underline">Profil Saya</a>.</span>
              </label>
              <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                <span class="font-label text-label-sm text-charcoal-text">Catatan Tambahan (Opsional)</span>
                <textarea name="catatan" rows="3" maxlength="500" placeholder="Contoh: Berangkat pukul 06.00 WIB tepat, butuh bagasi untuk koper besar." class="rounded-xl border {{ $errors->has('catatan') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray px-4 py-2.5 font-body text-body-md text-charcoal-text placeholder:text-muted-slate focus:border-brand-orange focus:ring-brand-orange">{{ old('catatan') }}</textarea>
                @error('catatan') <span class="text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>
            </div>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <label class="flex items-start gap-gutter-sm cursor-pointer">
              <input type="checkbox" name="setuju" value="1" @checked(old('setuju')) class="mt-1 rounded border-light-outline-variant text-light-primary focus:ring-brand-orange">
              <span class="font-body text-body-md text-muted-slate">Saya menyetujui Syarat &amp; Ketentuan sewa bus pariwisata Nafira Trans serta kebijakan pembatalan.</span>
            </label>
            @error('setuju') <span class="text-label-sm text-light-error">{{ $message }}</span> @enderror
          </div>
        </div>

        <!-- Right: Ringkasan Biaya -->
        <aside class="lg:col-span-5 lg:sticky lg:top-28 bg-pure-white rounded-2xl border border-light-outline-variant shadow-md p-6 flex flex-col gap-gutter-lg">
          <div class="flex items-center justify-between border-b border-light-outline-variant pb-4">
            <h2 class="font-title text-title-lg text-charcoal-text">Ringkasan Biaya</h2>
            <span class="px-3 py-1 rounded-full bg-soft-gray font-mono text-mono-md text-charcoal-text">Draf Pesanan</span>
          </div>

          <div class="flex items-center gap-gutter-md bg-soft-gray rounded-xl p-3">
            <img id="sum-foto" src="{{ $selectedBus?->foto }}" alt="Armada terpilih" data-fallback="true" class="w-20 h-16 rounded-lg object-cover shrink-0">
            <div class="flex flex-col">
              <span id="sum-nama" class="font-title text-title-md text-charcoal-text">{{ $selectedBus?->nama_bus }}</span>
              <span id="sum-meta" class="font-body text-body-md text-muted-slate">{{ $selectedBus?->label_kapasitas }} • {{ $selectedBus?->plat_nomor }}</span>
            </div>
          </div>

          <dl class="flex flex-col gap-gutter-sm text-body-md border-b border-light-outline-variant pb-4">
            <div class="flex items-center justify-between gap-gutter-md">
              <dt class="text-muted-slate">Tanggal Sewa</dt>
              <dd id="sum-tanggal" class="font-title text-charcoal-text tabular-nums text-right">-</dd>
            </div>
            <div class="flex items-center justify-between gap-gutter-md">
              <dt id="sum-tarif-label" class="text-muted-slate">Tarif Harian</dt>
              <dd id="sum-subtotal" class="font-title text-charcoal-text tabular-nums">Rp 0</dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-muted-slate">BBM &amp; Kru Pengemudi</dt>
              <dd class="font-label text-label-sm text-emerald-text">Termasuk</dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-muted-slate">Biaya Administrasi</dt>
              <dd class="font-label text-label-sm text-emerald-text">Gratis</dd>
            </div>
          </dl>

          <div class="flex items-center justify-between">
            <span class="font-title text-title-md text-charcoal-text">Total Pembayaran</span>
            <span id="sum-total" class="font-headline text-headline-md text-light-primary tabular-nums">Rp 0</span>
          </div>

          <div class="flex flex-col gap-gutter-sm">
            <button id="submit-btn" type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change disabled:opacity-50 disabled:cursor-not-allowed">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
              <span>Kirim Pesanan</span>
            </button>
            <p class="text-center font-body text-body-md text-muted-slate">Pesanan disimpan dengan status <strong>Menunggu pembayaran</strong> (batas bayar {{ \App\Models\Booking::BATAS_BAYAR_JAM }} jam) dan dilanjutkan ke pembayaran <strong>Midtrans Snap</strong> (VA, QRIS, E-Wallet) untuk penerbitan E-Invoice PDF otomatis.</p>
          </div>
        </aside>
      </form>
    </main>

    <x-footer />
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var buses = @json($busData);
      var endpoint = @json(route('pelanggan.pemesanan.availability'));
      var el = function (id) { return document.getElementById(id); };
      var fmt = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };
      var bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      var timer = null;

      function fmtDate(s) {
        var p = s.split('-');
        return parseInt(p[2], 10) + ' ' + bulan[parseInt(p[1], 10) - 1] + ' ' + p[0];
      }

      function setNotice(state, title, text) {
        var box = el('availability-notice');
        var map = {
          ok: ['bg-emerald-bg border-emerald-text/30', 'text-emerald-text', 'verified_user'],
          bad: ['bg-light-error/10 border-light-error/30', 'text-light-error', 'event_busy'],
          idle: ['bg-status-blue-bg border-status-blue-text/20', 'text-status-blue-text', 'info']
        };
        var s = map[state];
        box.className = s[0] + ' border rounded-2xl p-4 flex items-start gap-gutter-sm';
        el('availability-icon').className = 'material-symbols-outlined text-title-lg shrink-0 ' + s[1];
        el('availability-icon').textContent = s[2];
        el('availability-title').className = 'font-label text-label-lg ' + s[1];
        el('availability-title').textContent = title;
        el('availability-text').textContent = text;
      }

      function recalc() {
        var bus = buses[el('bus_id').value];
        var mulai = el('tgl_mulai').value;
        var selesai = el('tgl_selesai').value;
        if (!bus) return;

        el('sum-nama').textContent = bus.nama;
        el('sum-meta').textContent = bus.label + ' • ' + bus.plat;
        if (bus.foto) el('sum-foto').src = bus.foto;
        el('kapasitas-hint').textContent = '(maks. ' + bus.kapasitas + ')';
        el('jumlah_penumpang').max = bus.kapasitas;

        if (!mulai || !selesai || selesai < mulai) {
          el('sum-tanggal').textContent = '-';
          el('sum-subtotal').textContent = 'Rp 0';
          el('sum-total').textContent = 'Rp 0';
          el('sum-tarif-label').textContent = 'Tarif Harian';
          if (mulai && selesai && selesai < mulai) {
            setNotice('bad', 'Rentang tanggal tidak valid', 'Tanggal selesai tidak boleh lebih awal dari tanggal berangkat.');
          }
          return;
        }

        var hari = Math.round((new Date(selesai) - new Date(mulai)) / 86400000) + 1;
        var total = hari * bus.tarif;
        el('sum-tanggal').textContent = (mulai === selesai ? fmtDate(mulai) : fmtDate(mulai) + ' – ' + fmtDate(selesai)) + ' (' + hari + ' Hari)';
        el('sum-tarif-label').textContent = 'Tarif Harian (' + hari + ' x ' + fmt(bus.tarif) + ')';
        el('sum-subtotal').textContent = fmt(total);
        el('sum-total').textContent = fmt(total);

        clearTimeout(timer);
        timer = setTimeout(checkAvailability, 250);
      }

      function checkAvailability() {
        var bus = buses[el('bus_id').value];
        var q = '?bus_id=' + encodeURIComponent(el('bus_id').value) + '&tgl_mulai=' + el('tgl_mulai').value + '&tgl_selesai=' + el('tgl_selesai').value;
        if (!bus || !bus.tersedia) {
          setNotice('bad', 'Bus tidak tersedia', 'Unit ini sedang tidak tersedia. Silakan pilih armada lain.');
          el('submit-btn').disabled = true;
          return;
        }
        fetch(endpoint + q, { headers: { 'Accept': 'application/json' } })
          .then(function (r) { return r.json(); })
          .then(function (d) {
            if (d.tersedia) {
              setNotice('ok', 'Jadwal tersedia', 'Bus ' + bus.nama + ' (' + bus.plat + ') kosong pada tanggal terpilih. Jadwal dikunci saat pesanan dikirim.');
              el('submit-btn').disabled = false;
            } else {
              setNotice('bad', 'Bus tidak tersedia pada tanggal tersebut', 'Bus tidak tersedia pada rentang tanggal tersebut, silakan pilih tanggal atau bus lain.');
              el('submit-btn').disabled = true;
            }
          })
          .catch(function () {
            setNotice('idle', 'Validasi dilakukan saat pesanan dikirim', 'Pengecekan otomatis sementara tidak tersedia; sistem tetap memvalidasi ketersediaan di server.');
            el('submit-btn').disabled = false;
          });
      }

      ['bus_id', 'tgl_mulai', 'tgl_selesai'].forEach(function (id) {
        el(id).addEventListener('change', function () {
          if (id === 'tgl_mulai' && (!el('tgl_selesai').value || el('tgl_selesai').value < el('tgl_mulai').value)) {
            el('tgl_selesai').value = el('tgl_mulai').value;
          }
          el('tgl_selesai').min = el('tgl_mulai').value || el('tgl_selesai').min;
          recalc();
        });
      });

      recalc();
    })();
  </script>
@endpush
