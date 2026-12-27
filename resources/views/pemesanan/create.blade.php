@extends('layouts.nafira')

@section('title', 'Form Pemesanan Armada — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  @php
    $user = Auth::user();
    $busData = $buses->mapWithKeys(fn ($b) => [$b->id => [
      'nama' => $b->nama_bus,
      'plat' => $b->plat_nomor,
      'kapasitas' => $b->kapasitas,
      'label' => $b->label_kapasitas,
      'kategori' => $b->label_kategori,
      'tarif' => (int) $b->tarif_per_hari,
      'foto' => $b->foto,
      'tersedia' => $b->isTersedia(),
    ]]);
    $busId = (int) old('bus_id', $selectedBus?->id);
  @endphp

  <div class="min-h-screen flex flex-col">
    <x-customer-header active="pesan" />

    <!-- COMPACT OCEAN NAVY HERO + BOOKING STEPPER -->
    <section class="relative hero-ambient-glow text-pure-white pt-9 pb-20 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-7xl mx-auto px-page-margin">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
          <nav aria-label="Breadcrumb" class="hero-breadcrumb">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">home</span>
              <span>Beranda</span>
            </a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
            <span class="text-pure-white font-semibold">Form Pemesanan</span>
          </nav>

          <a href="{{ route('kalender.index', ['bus' => $busId]) }}" class="group hero-cta-pill focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
            <span class="hero-cta-icon">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
            </span>
            <span>Ubah Tanggal di Kalender</span>
          </a>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
          <div class="flex flex-col items-start gap-2 max-w-2xl">
            <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">FORMULIR RESERVASI RESMI</span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[34px] sm:leading-[42px] lg:text-[40px] lg:leading-[46px] text-pure-white text-balance">
              Form Pemesanan Armada
            </h1>
            <p class="font-body text-body-lg text-dark-on-surface-variant/95 text-pretty">
              Lengkapi rincian perjalanan Anda. Jadwal bus akan dikunci otomatis untuk mencegah bentrok pesanan.
            </p>
          </div>

          <!-- 3-Step Visual Progress -->
          <ol aria-label="Tahapan Pemesanan" class="flex flex-wrap items-center gap-2 sm:gap-3 shrink-0">
            <li class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-brand-orange text-charcoal-text font-label text-label-sm shadow-sky-glow">
              <span class="w-5 h-5 rounded-full bg-charcoal text-pure-white inline-flex items-center justify-center text-[11px] font-mono">1</span>
              <span>Isi Detail</span>
            </li>
            <li class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-pure-white/10 border border-pure-white/20 text-dark-on-surface-variant font-label text-label-sm">
              <span class="w-5 h-5 rounded-full bg-pure-white/15 text-pure-white inline-flex items-center justify-center text-[11px] font-mono">2</span>
              <span>Bayar Midtrans</span>
            </li>
            <li class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-pure-white/10 border border-pure-white/20 text-dark-on-surface-variant font-label text-label-sm">
              <span class="w-5 h-5 rounded-full bg-pure-white/15 text-pure-white inline-flex items-center justify-center text-[11px] font-mono">3</span>
              <span>E-Invoice</span>
            </li>
          </ol>
        </div>
      </div>
    </section>

    <main id="form-c05" class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10 flex flex-col gap-6">

      <!-- Focusable Accessible Error Summary -->
      @if ($errors->any())
        <div id="form-error-summary" role="alert" tabindex="-1" aria-labelledby="error-summary-title" class="bg-pure-white border-2 border-light-error/40 text-light-error rounded-2xl p-5 shadow-ocean-md flex items-start gap-3.5 focus:outline-none focus:ring-2 focus:ring-light-error">
          <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-light-error/10 text-light-error shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">error</span>
          </span>
          <div class="flex flex-col gap-1.5">
            <h2 id="error-summary-title" class="font-title text-title-md text-light-error">Pesanan belum dapat diproses</h2>
            <ul class="list-disc pl-5 font-body text-body-md text-charcoal-text flex flex-col gap-0.5">
              @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      <!-- Notice Anti Double-Booking (Dinamis) -->
      <div id="availability-notice" role="status" class="bg-pure-white border border-emerald-text/30 rounded-2xl p-4 sm:p-5 shadow-ocean-sm flex items-start gap-3.5 transition-colors duration-state-change">
        <span id="availability-icon-wrap" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-bg text-emerald-text shrink-0">
          <span id="availability-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">verified_user</span>
        </span>
        <div class="flex flex-col gap-0.5">
          <span id="availability-title" class="font-title text-title-md text-emerald-text">Validasi Anti Double-Booking Aktif</span>
          <p id="availability-text" class="font-body text-body-md text-muted-slate">Sistem memeriksa ketersediaan bus pada tanggal terpilih secara otomatis sebelum pesanan disimpan.</p>
        </div>
      </div>

      <form id="booking-form" method="POST" action="{{ route('pelanggan.pemesanan.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start" novalidate>
        @csrf

        <!-- Left: Booking Form (7 cols) -->
        <div class="lg:col-span-7 flex flex-col gap-6">

          <!-- Section 1: Detail Perjalanan -->
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 md:p-8 flex flex-col gap-5">
            <div class="flex items-center gap-3 pb-4 border-b border-light-outline-variant">
              <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-charcoal text-brand-orange font-mono text-label-lg shrink-0">01</span>
              <div>
                <h2 class="font-headline text-title-lg text-charcoal-text">Detail Perjalanan</h2>
                <p class="font-body text-body-md text-muted-slate">Tentukan unit bus, tanggal keberangkatan (minimal H-1), dan tujuan.</p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="font-label text-label-sm text-charcoal-text">Armada Dipilih</span>
                <select id="bus_id" name="bus_id" required @if($errors->has('bus_id')) aria-describedby="bus_id-error" @endif class="w-full rounded-xl border {{ $errors->has('bus_id') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40 cursor-pointer">
                  @foreach ($buses as $bus)
                    <option value="{{ $bus->id }}" @selected($busId === $bus->id) @disabled(! $bus->isTersedia())>
                      {{ $bus->nama_bus }} ({{ $bus->label_kapasitas }}) — {{ $bus->formattedTarif() }}/hari{{ $bus->isTersedia() ? '' : ' • Tidak tersedia' }}
                    </option>
                  @endforeach
                </select>
                @error('bus_id') <span id="bus_id-error" class="font-label text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-sm text-charcoal-text">Tanggal Berangkat</span>
                <input id="tgl_mulai" type="date" name="tgl_mulai" required min="{{ $minDate }}" value="{{ old('tgl_mulai', $tglMulai) }}" @if($errors->has('tgl_mulai')) aria-describedby="tgl_mulai-error" @endif class="w-full rounded-xl border {{ $errors->has('tgl_mulai') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-mono text-mono-md text-charcoal-text tabular-nums transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
                @error('tgl_mulai') <span id="tgl_mulai-error" class="font-label text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-sm text-charcoal-text">Tanggal Selesai</span>
                <input id="tgl_selesai" type="date" name="tgl_selesai" required min="{{ $minDate }}" value="{{ old('tgl_selesai', $tglSelesai) }}" @if($errors->has('tgl_selesai')) aria-describedby="tgl_selesai-error" @endif class="w-full rounded-xl border {{ $errors->has('tgl_selesai') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-mono text-mono-md text-charcoal-text tabular-nums transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
                @error('tgl_selesai') <span id="tgl_selesai-error" class="font-label text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-sm text-charcoal-text">Kota Tujuan Wisata</span>
                <input id="tujuan" type="text" name="tujuan" required maxlength="150" value="{{ old('tujuan') }}" placeholder="Contoh: Malang & Batu, Jawa Timur" @if($errors->has('tujuan')) aria-describedby="tujuan-error" @endif class="w-full rounded-xl border {{ $errors->has('tujuan') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
                @error('tujuan') <span id="tujuan-error" class="font-label text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-sm text-charcoal-text">Jumlah Penumpang <span id="kapasitas-hint" class="text-light-primary font-label"></span></span>
                <input id="jumlah_penumpang" type="number" name="jumlah_penumpang" required min="1" value="{{ old('jumlah_penumpang') }}" placeholder="Contoh: 30" @if($errors->has('jumlah_penumpang')) aria-describedby="jumlah_penumpang-error" @endif class="w-full rounded-xl border {{ $errors->has('jumlah_penumpang') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-mono text-mono-md text-charcoal-text tabular-nums placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
                <span id="capacity-live-warning" class="hidden font-label text-label-sm text-light-error"></span>
                @error('jumlah_penumpang') <span id="jumlah_penumpang-error" class="font-label text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>

              <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="font-label text-label-sm text-charcoal-text">Alamat Titik Penjemputan</span>
                <input id="titik_jemput" type="text" name="titik_jemput" required maxlength="150" value="{{ old('titik_jemput') }}" placeholder="Contoh: Jl. Raya Ibu Tin, Pekandangan, Indramayu" @if($errors->has('titik_jemput')) aria-describedby="titik_jemput-error" @endif class="w-full rounded-xl border {{ $errors->has('titik_jemput') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">
                @error('titik_jemput') <span id="titik_jemput-error" class="font-label text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>
            </div>
          </div>

          <!-- Section 2: Data Pemesan & E-Invoice -->
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 md:p-8 flex flex-col gap-5">
            <div class="flex items-center gap-3 pb-4 border-b border-light-outline-variant">
              <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-charcoal text-brand-orange font-mono text-label-lg shrink-0">02</span>
              <div>
                <h2 class="font-headline text-title-lg text-charcoal-text">Data Pemesan &amp; E-Invoice</h2>
                <p class="font-body text-body-md text-muted-slate">E-Invoice PDF resmi akan dikirim ke email akun Anda setelah pembayaran lunas.</p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-sm text-charcoal-text">Nama Lengkap Pemesan</span>
                <input type="text" value="{{ $user->name }}" readonly class="w-full rounded-xl border border-light-outline-variant/80 bg-soft-gray/70 px-4 py-3 font-body text-body-md text-muted-slate cursor-default">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-sm text-charcoal-text">Nomor WhatsApp Aktif</span>
                <input type="text" value="{{ $user->no_hp ?: '-' }}" readonly class="w-full rounded-xl border border-light-outline-variant/80 bg-soft-gray/70 px-4 py-3 font-mono text-mono-md text-muted-slate cursor-default">
              </label>
              <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="font-label text-label-sm text-charcoal-text">Email (Pengiriman Invoice PDF)</span>
                <input type="email" value="{{ $user->email }}" readonly class="w-full rounded-xl border border-light-outline-variant/80 bg-soft-gray/70 px-4 py-3 font-body text-body-md text-muted-slate cursor-default">
                <span class="font-body text-label-sm text-muted-slate">Data diambil dari akun Anda. Ingin memperbarui? <a href="{{ route('pelanggan.profil') }}" class="text-light-primary font-label hover:underline">Buka Profil Saya</a>.</span>
              </label>
              <label class="flex flex-col gap-1.5 sm:col-span-2">
                <span class="font-label text-label-sm text-charcoal-text">Catatan Tambahan (Opsional)</span>
                <textarea name="catatan" rows="3" maxlength="500" placeholder="Contoh: Berangkat pukul 06.00 WIB tepat, butuh bagasi untuk koper besar." class="w-full rounded-xl border {{ $errors->has('catatan') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white px-4 py-3 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/75 transition-colors duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40">{{ old('catatan') }}</textarea>
                @error('catatan') <span class="font-label text-label-sm text-light-error">{{ $message }}</span> @enderror
              </label>
            </div>

            <!-- Terms Agreement Box -->
            <div class="rounded-2xl bg-soft-gray border {{ $errors->has('setuju') ? 'border-light-error' : 'border-light-outline-variant' }} p-4 flex flex-col gap-1.5">
              <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="setuju" value="1" @checked(old('setuju')) class="mt-0.5 w-5 h-5 rounded border-light-outline-variant text-light-primary focus:ring-brand-orange cursor-pointer">
                <span class="font-body text-body-md text-charcoal-text leading-relaxed">
                  Saya menyetujui <strong>Syarat &amp; Ketentuan</strong> sewa bus pariwisata Nafira Trans serta kebijakan batas pembayaran {{ \App\Models\Booking::BATAS_BAYAR_JAM }} jam dan pembatalan.
                </span>
              </label>
              @error('setuju') <span class="font-label text-label-sm text-light-error pl-8">{{ $message }}</span> @enderror
            </div>
          </div>
        </div>

        <!-- Right: Sticky Ringkasan Biaya (5 cols) -->
        <aside class="lg:col-span-5 lg:sticky lg:top-24">
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md overflow-hidden">

            <!-- Ocean Navy Header -->
            <div class="banner-ambient-glow text-pure-white p-5 sm:p-6 flex items-center justify-between gap-3">
              <div>
                <span class="font-label text-label-sm text-brand-orange uppercase tracking-wider">Ringkasan Biaya</span>
                <h2 class="font-headline text-title-lg text-pure-white">Draf Pesanan Anda</h2>
              </div>
              <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-pure-white/10 border border-brand-orange/35 font-mono text-label-sm text-brand-orange">
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">lock</span>
                <span>Server Verified</span>
              </span>
            </div>

            <div class="p-5 sm:p-6 flex flex-col gap-5">
              <!-- Selected Bus Glass VIP Preview Card -->
              <div class="relative overflow-hidden rounded-2xl aspect-[16/9] bg-ocean-deep border border-light-primary/20 shadow-ocean-sm">
                <img id="sum-foto" src="{{ $selectedBus?->foto }}" alt="Armada terpilih" data-fallback="true" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/90 via-ocean-deep/20 to-transparent pointer-events-none" aria-hidden="true"></div>
                <div class="absolute inset-x-2.5 bottom-2.5 rounded-xl bg-ocean-deep/78 backdrop-blur-xl border border-pure-white/20 px-3.5 py-2.5 flex flex-col gap-0.5">
                  <span id="sum-kategori" class="font-nav text-[10px] font-semibold uppercase tracking-widest text-brand-orange">{{ $selectedBus?->label_kategori }}</span>
                  <span id="sum-nama" class="font-headline text-[16px] leading-snug text-pure-white truncate">{{ $selectedBus?->nama_bus }}</span>
                  <span id="sum-meta" class="font-body text-[12px] text-dark-on-surface-variant tabular-nums">{{ $selectedBus?->label_kapasitas }} • {{ $selectedBus?->plat_nomor }}</span>
                </div>
              </div>

              <!-- Breakdown -->
              <dl class="flex flex-col gap-3 text-body-md border-b border-light-outline-variant pb-4">
                <div class="flex items-center justify-between gap-4">
                  <dt class="text-muted-slate">Tanggal Sewa</dt>
                  <dd id="sum-tanggal" class="font-title text-charcoal-text tabular-nums text-right">-</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                  <dt id="sum-tarif-label" class="text-muted-slate">Tarif Harian</dt>
                  <dd id="sum-subtotal" class="font-title text-charcoal-text tabular-nums">Rp 0</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                  <dt class="text-muted-slate">BBM &amp; Kru Pengemudi</dt>
                  <dd class="inline-flex items-center gap-1 font-label text-label-sm text-emerald-text">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">check_circle</span>
                    <span>Termasuk</span>
                  </dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                  <dt class="text-muted-slate">Biaya Administrasi</dt>
                  <dd class="font-label text-label-sm text-emerald-text">Gratis</dd>
                </div>
              </dl>

              <!-- Total Highlight -->
              <div class="rounded-2xl bg-ice-tint border border-brand-orange/30 px-4 py-3.5 flex items-baseline justify-between gap-3">
                <span class="font-title text-title-md text-charcoal-text">Total Pembayaran</span>
                <span id="sum-total" class="font-headline text-headline-md text-ocean-navy tabular-nums">Rp 0</span>
              </div>

              <!-- Submit Action -->
              <div class="flex flex-col gap-3">
                <button id="submit-btn" type="submit" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg shadow-ocean-md transition-all duration-state-change active:scale-[0.98] cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange focus-visible:ring-offset-2">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
                  <span>Kirim Pesanan</span>
                  <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                </button>
                <p class="text-center font-body text-label-sm text-muted-slate leading-relaxed">
                  Pesanan disimpan dengan status <strong>Menunggu pembayaran</strong> (batas bayar {{ \App\Models\Booking::BATAS_BAYAR_JAM }} jam) lalu dilanjutkan ke <strong>Midtrans Snap</strong> (VA, QRIS, E-Wallet) untuk E-Invoice PDF otomatis.
                </p>
              </div>
            </div>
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
      var errorSummary = document.getElementById('form-error-summary');
      if (errorSummary) {
        errorSummary.focus();
      }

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
          ok: ['bg-pure-white border-emerald-text/30', 'bg-emerald-bg text-emerald-text', 'text-emerald-text', 'verified_user'],
          bad: ['bg-pure-white border-light-error/40', 'bg-light-error/10 text-light-error', 'text-light-error', 'event_busy'],
          idle: ['bg-pure-white border-brand-orange/40', 'bg-ice-tint text-light-primary', 'text-ocean-navy', 'info']
        };
        var s = map[state];
        box.className = s[0] + ' border rounded-2xl p-4 sm:p-5 shadow-ocean-sm flex items-start gap-3.5 transition-colors duration-state-change';
        el('availability-icon-wrap').className = 'inline-flex items-center justify-center w-10 h-10 rounded-xl shrink-0 ' + s[1];
        el('availability-icon').textContent = s[3];
        el('availability-title').className = 'font-title text-title-md ' + s[2];
        el('availability-title').textContent = title;
        el('availability-text').textContent = text;
      }

      function checkCapacityLive() {
        var bus = buses[el('bus_id').value];
        var paxInput = el('jumlah_penumpang');
        var warn = el('capacity-live-warning');
        if (!bus || !paxInput || !warn) return;
        var val = parseInt(paxInput.value, 10);
        if (val > bus.kapasitas) {
          warn.textContent = 'Jumlah penumpang melebihi kapasitas maksimal bus (' + bus.kapasitas + ' kursi).';
          warn.classList.remove('hidden');
        } else {
          warn.classList.add('hidden');
        }
      }

      function recalc() {
        var bus = buses[el('bus_id').value];
        var mulai = el('tgl_mulai').value;
        var selesai = el('tgl_selesai').value;
        if (!bus) return;

        el('sum-nama').textContent = bus.nama;
        el('sum-meta').textContent = bus.label + ' • ' + bus.plat;
        if (el('sum-kategori')) el('sum-kategori').textContent = bus.kategori || '';
        if (bus.foto) el('sum-foto').src = bus.foto;
        el('kapasitas-hint').textContent = '(maks. ' + bus.kapasitas + ' kursi)';
        el('jumlah_penumpang').max = bus.kapasitas;
        checkCapacityLive();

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
        el('sum-tarif-label').textContent = 'Tarif Harian (' + hari + ' × ' + fmt(bus.tarif) + ')';
        el('sum-subtotal').textContent = fmt(total);
        el('sum-total').textContent = fmt(total);

        clearTimeout(timer);
        timer = setTimeout(checkAvailability, 220);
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

      if (el('jumlah_penumpang')) {
        el('jumlah_penumpang').addEventListener('input', checkCapacityLive);
      }

      recalc();
    })();
  </script>
@endpush
