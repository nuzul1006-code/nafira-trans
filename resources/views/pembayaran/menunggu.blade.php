@extends('layouts.nafira')

@section('title', 'Pembayaran Midtrans ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <!-- COMPACT OCEAN NAVY PAYMENT HERO + LIVE COUNTDOWN -->
    <section class="relative hero-ambient-glow text-pure-white pt-9 pb-20 overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-7xl mx-auto px-page-margin">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
          <nav aria-label="Breadcrumb" class="hero-breadcrumb">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[15px] text-brand-orange" aria-hidden="true">home</span>
              <span>Beranda</span>
            </a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
            <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change font-mono">{{ $booking->kode_booking }}</a>
            <span class="material-symbols-outlined text-[15px] text-brand-orange/80" aria-hidden="true">chevron_right</span>
            <span class="text-pure-white font-semibold">Pembayaran</span>
          </nav>

          <!-- 3-Step Visual Progress -->
          <ol aria-label="Tahapan Pemesanan" class="flex flex-wrap items-center gap-2 shrink-0">
            <li class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-pure-white/10 border border-pure-white/20 text-dark-on-surface-variant font-label text-[11px]">
              <span class="material-symbols-outlined text-[14px] text-brand-orange" aria-hidden="true">check_circle</span>
              <span>Isi Detail</span>
            </li>
            <li class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-brand-orange text-charcoal-text font-label text-[11px] shadow-sky-glow">
              <span class="w-4 h-4 rounded-full bg-charcoal text-pure-white inline-flex items-center justify-center text-[10px] font-mono">2</span>
              <span>Bayar Midtrans</span>
            </li>
            <li class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-pure-white/10 border border-pure-white/20 text-dark-on-surface-variant font-label text-[11px]">
              <span class="w-4 h-4 rounded-full bg-pure-white/15 text-pure-white inline-flex items-center justify-center text-[10px] font-mono">3</span>
              <span>E-Invoice</span>
            </li>
          </ol>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div class="flex flex-col items-start gap-2">
            <div class="flex flex-wrap items-center gap-2.5">
              <span class="px-3 py-1 rounded-full bg-status-amber-bg text-status-amber-text font-label text-label-sm">Menunggu Pembayaran</span>
              <span class="font-mono text-label-sm text-dark-on-surface-variant bg-pure-white/10 border border-pure-white/15 px-3 py-1 rounded-full">
                {{ $booking->kode_booking }} • {{ $payment->order_id }}
              </span>
            </div>
            <h1 class="font-headline text-headline-lg-mobile sm:text-[32px] sm:leading-[40px] text-pure-white">
              Selesaikan Pembayaran via Midtrans Snap
            </h1>
          </div>

          <!-- Live Countdown Pill -->
          <div class="bg-pure-white/10 backdrop-blur-md border border-brand-orange/40 rounded-2xl px-5 py-3.5 flex items-center gap-3.5 shrink-0 shadow-ocean-md">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-status-amber-bg text-status-amber-text shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">timer</span>
            </span>
            <div class="flex flex-col">
              <span class="font-label text-[11px] text-brand-orange uppercase tracking-wider">Batas Waktu Bayar</span>
              <span id="countdown-timer" data-deadline="{{ $booking->batas_bayar?->toIso8601String() }}" class="font-mono text-headline-md text-pure-white tabular-nums leading-tight">
                {{ $booking->batas_bayar?->translatedFormat('d M H:i') }} WIB
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin -mt-10 pb-24 relative z-10 flex flex-col gap-6">

      @if (session('status'))
        <div role="status" class="rounded-2xl bg-pure-white border border-emerald-text/30 text-emerald-text px-5 py-4 shadow-ocean-sm font-label text-label-lg flex items-center gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif
      @if ($errors->any())
        <div role="alert" class="rounded-2xl bg-pure-white border border-light-error/35 text-light-error px-5 py-4 shadow-ocean-sm font-body text-body-md flex items-center gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <!-- Two-Column Midtrans Snap View -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        <!-- Left: Payment Method Selector (7 cols) -->
        <section class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-6 sm:p-7 flex flex-col gap-6">
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant pb-4">
            <div>
              <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">METODE VERIFIKASI OTOMATIS</span>
              <h2 class="font-headline text-title-lg text-charcoal-text">Pilih Metode Pembayaran Midtrans</h2>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-ice-tint text-ocean-navy font-label text-label-sm">
              <span class="w-1.5 h-1.5 rounded-full bg-light-primary" aria-hidden="true"></span>
              <span>{{ $isMidtransLive ? 'Midtrans Snap Live' : 'Midtrans Snap Sandbox' }}</span>
            </span>
          </div>

          <!-- Method Tabs -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5" role="tablist" aria-label="Kategori metode pembayaran">
            <button type="button" role="tab" aria-selected="true" data-method="va" data-channel="BCA Virtual Account" class="pay-tab inline-flex items-center justify-center gap-2 px-4 py-3.5 rounded-xl bg-charcoal text-pure-white shadow-ocean-sm font-label text-label-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">account_balance</span>
              <span>Virtual Account</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-method="qris" data-channel="QRIS Instan" class="pay-tab inline-flex items-center justify-center gap-2 px-4 py-3.5 rounded-xl bg-soft-gray text-charcoal-text border border-light-outline-variant hover:border-brand-orange font-label text-label-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">qr_code_2</span>
              <span>QRIS Instan</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-method="ewallet" data-channel="GoPay" class="pay-tab inline-flex items-center justify-center gap-2 px-4 py-3.5 rounded-xl bg-soft-gray text-charcoal-text border border-light-outline-variant hover:border-brand-orange font-label text-label-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">account_balance_wallet</span>
              <span>E-Wallet</span>
            </button>
          </div>

          <!-- Panel VA -->
          <div id="panel-va" class="pay-panel flex flex-col gap-4 bg-soft-gray rounded-2xl p-5 border border-light-outline-variant">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <span class="font-title text-title-md text-charcoal-text">BCA Virtual Account</span>
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm">
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">bolt</span>
                <span>Verifikasi Otomatis</span>
              </span>
            </div>

            <div class="bg-pure-white rounded-xl p-4 border border-light-outline-variant shadow-ocean-sm flex flex-wrap items-center justify-between gap-3">
              <div>
                <span class="font-label text-[11px] uppercase tracking-wider text-muted-slate block">Nomor Virtual Account</span>
                <span id="va-number" class="font-mono text-headline-md text-ocean-navy tracking-wider tabular-nums">{{ $booking->virtualAccountNumber() }}</span>
              </div>
              <button id="copy-va-btn" type="button" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-sm transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">content_copy</span>
                <span id="copy-va-label">Salin Nomor</span>
              </button>
            </div>

            <ol class="list-decimal list-inside font-body text-body-md text-muted-slate flex flex-col gap-1.5">
              <li>Buka aplikasi BCA Mobile, myBCA, atau KlikBCA.</li>
              <li>Pilih menu <strong class="text-charcoal-text">m-Transfer &gt; BCA Virtual Account</strong>.</li>
              <li>Masukkan nomor VA di atas dan konfirmasi nominal <strong class="text-charcoal-text tabular-nums">{{ $booking->formattedTotal() }}</strong>.</li>
            </ol>
          </div>

          <!-- Panel QRIS -->
          <div id="panel-qris" class="pay-panel hidden flex-col items-center gap-4 bg-soft-gray rounded-2xl p-6 border border-light-outline-variant text-center">
            <span class="font-title text-title-md text-charcoal-text">Pindai QRIS Nasional (GPN / Bank / E-Wallet)</span>
            <div class="w-48 h-48 bg-pure-white rounded-2xl border-2 border-brand-orange/40 flex flex-col items-center justify-center gap-1.5 shadow-ocean-sm">
              <span class="material-symbols-outlined text-[64px] text-ocean-navy" aria-hidden="true">qr_code_2</span>
              <span class="font-mono text-label-sm text-muted-slate">{{ $booking->kode_booking }}</span>
            </div>
            <p class="font-body text-body-md text-muted-slate max-w-md">
              Nominal terisi otomatis sebesar <strong class="text-charcoal-text tabular-nums">{{ $booking->formattedTotal() }}</strong>. Status pembayaran diperbarui otomatis oleh webhook Midtrans.
            </p>
          </div>

          <!-- Panel E-Wallet -->
          <div id="panel-ewallet" class="pay-panel hidden flex-col gap-4 bg-soft-gray rounded-2xl p-5 border border-light-outline-variant">
            <span class="font-title text-title-md text-charcoal-text">Pilih Aplikasi E-Wallet</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              @foreach (['GoPay', 'OVO', 'ShopeePay'] as $idx => $wallet)
                <button type="button" data-wallet="{{ $wallet }}" class="wallet-option bg-pure-white rounded-xl p-4 {{ $idx === 0 ? 'ring-2 ring-light-primary border border-light-primary shadow-ocean-sm' : 'border border-light-outline-variant hover:border-brand-orange' }} text-center font-title text-title-md text-charcoal-text transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                  {{ $wallet }}
                </button>
              @endforeach
            </div>
            <p class="font-body text-body-md text-muted-slate">Anda akan diarahkan ke aplikasi e-wallet pilihan untuk menyelesaikan otorisasi pembayaran.</p>
          </div>
        </section>

        <!-- Right: Sticky Order Summary (5 cols) -->
        <aside class="lg:col-span-5 lg:sticky lg:top-24">
          <div class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md overflow-hidden">
            <div class="banner-ambient-glow text-pure-white p-5 sm:p-6">
              <span class="font-label text-label-sm text-brand-orange uppercase tracking-wider">Total Tagihan</span>
              <p class="font-headline text-[30px] leading-tight text-pure-white tabular-nums mt-0.5">{{ $booking->formattedTotal() }}</p>
            </div>

            <div class="p-5 sm:p-6 flex flex-col gap-5">
              <dl class="flex flex-col gap-3 text-body-md border-b border-light-outline-variant pb-4">
                <div class="flex justify-between gap-3"><dt class="text-muted-slate">Armada</dt><dd class="font-title text-charcoal-text text-right">{{ $booking->bus?->nama_bus }} ({{ $booking->bus?->label_kapasitas }})</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted-slate">Tujuan</dt><dd class="font-title text-charcoal-text text-right">{{ $booking->tujuan }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted-slate">Jadwal</dt><dd class="font-title text-charcoal-text tabular-nums text-right">{{ $booking->rentangTanggal() }} ({{ $booking->jumlahHari() }} Hari)</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted-slate">Pemesan</dt><dd class="font-title text-charcoal-text text-right">{{ $booking->user?->name }}</dd></div>
              </dl>

              <div class="flex flex-col gap-2.5">
                @if ($isMidtransLive)
                  <button id="snap-pay-button" type="button" class="group w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-lg shadow-ocean-md transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">payments</span>
                    <span>Buka Popup Midtrans Snap</span>
                  </button>
                @endif

                <form method="POST" action="{{ route('pelanggan.pembayaran.simulasi', $booking) }}">
                  @csrf
                  <input type="hidden" id="selected-payment-channel" name="metode" value="BCA Virtual Account">
                  <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl {{ $isMidtransLive ? 'bg-charcoal hover:bg-charcoal-elevated' : 'bg-light-primary hover:bg-ocean-teal-hover shadow-ocean-md' }} text-pure-white font-label text-label-lg transition-all duration-state-change active:scale-[0.98] cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
                    <span>Konfirmasi / Simulasi Bayar Lunas</span>
                  </button>
                </form>

                <div class="grid grid-cols-2 gap-2 pt-1">
                  <a href="{{ route('pelanggan.pembayaran.show', $booking) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-light-outline-variant bg-soft-gray hover:bg-pure-white hover:border-light-primary text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">refresh</span>
                    <span>Cek Status</span>
                  </a>
                  <a href="{{ route('pelanggan.pemesanan.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-light-outline-variant bg-pure-white hover:bg-soft-gray hover:border-light-primary text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
                    Riwayat
                  </a>
                </div>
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
  @if ($isMidtransLive)
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
  @endif
  <script>
    (function () {
      var tabs = document.querySelectorAll('.pay-tab');
      var panels = document.querySelectorAll('.pay-panel');
      var channelInput = document.getElementById('selected-payment-channel');
      var activeWallet = 'GoPay';

      tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
          tabs.forEach(function (t) {
            t.setAttribute('aria-selected', 'false');
            t.classList.remove('bg-charcoal', 'text-pure-white', 'shadow-ocean-sm');
            t.classList.add('bg-soft-gray', 'text-charcoal-text', 'border', 'border-light-outline-variant');
          });
          btn.setAttribute('aria-selected', 'true');
          btn.classList.add('bg-charcoal', 'text-pure-white', 'shadow-ocean-sm');
          btn.classList.remove('bg-soft-gray', 'text-charcoal-text', 'border', 'border-light-outline-variant');

          var method = btn.dataset.method;
          panels.forEach(function (p) {
            var show = p.id === 'panel-' + method;
            p.classList.toggle('hidden', !show);
            p.classList.toggle('flex', show);
          });

          if (channelInput) {
            channelInput.value = method === 'ewallet' ? activeWallet : btn.dataset.channel;
          }
        });
      });

      document.querySelectorAll('.wallet-option').forEach(function (opt) {
        opt.addEventListener('click', function () {
          activeWallet = opt.dataset.wallet;
          if (channelInput) channelInput.value = activeWallet;
          document.querySelectorAll('.wallet-option').forEach(function (el) {
            el.classList.remove('ring-2', 'ring-light-primary', 'border-light-primary', 'shadow-ocean-sm');
            el.classList.add('border-light-outline-variant');
          });
          opt.classList.remove('border-light-outline-variant');
          opt.classList.add('ring-2', 'ring-light-primary', 'border-light-primary', 'shadow-ocean-sm');
        });
      });

      var copyBtn = document.getElementById('copy-va-btn');
      var vaEl = document.getElementById('va-number');
      var copyLabel = document.getElementById('copy-va-label');
      if (copyBtn && vaEl && copyLabel) {
        copyBtn.addEventListener('click', function () {
          var raw = vaEl.textContent.replace(/\s+/g, '');
          if (navigator.clipboard) {
            navigator.clipboard.writeText(raw);
          }
          copyLabel.textContent = 'Tersalin!';
          setTimeout(function () { copyLabel.textContent = 'Salin Nomor'; }, 1800);
        });
      }

      var timerEl = document.getElementById('countdown-timer');
      if (timerEl && timerEl.dataset.deadline) {
        var deadlineMs = new Date(timerEl.dataset.deadline).getTime();
        function tick() {
          var diff = Math.max(0, Math.floor((deadlineMs - Date.now()) / 1000));
          var hrs = Math.floor(diff / 3600);
          var mins = Math.floor((diff % 3600) / 60);
          var secs = diff % 60;
          var pad = function (n) { return n < 10 ? '0' + n : String(n); };
          timerEl.textContent = pad(hrs) + ':' + pad(mins) + ':' + pad(secs);
        }
        tick();
        setInterval(tick, 1000);
      }

      @if ($isMidtransLive)
        var snapBtn = document.getElementById('snap-pay-button');
        if (snapBtn && window.snap) {
          snapBtn.addEventListener('click', function () {
            window.snap.pay(@json($snapToken), {
              onSuccess: function () { window.location.reload(); },
              onPending: function () { window.location.reload(); }
            });
          });
        }
      @endif
    })();
  </script>
@endpush
