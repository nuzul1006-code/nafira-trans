@extends('layouts.nafira')

@section('title', 'Pembayaran Midtrans ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-lg">

      @if (session('status'))
        <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-5 py-3.5 font-label text-label-lg flex items-center gap-gutter-sm border border-emerald-text/20">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif
      @if ($errors->any())
        <div role="alert" class="rounded-xl bg-light-error/10 text-light-error px-5 py-3.5 font-body text-body-md border border-light-error/25">{{ $errors->first() }}</div>
      @endif

      <!-- Top Status & Countdown Banner -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
          <div class="flex flex-wrap items-center gap-gutter-sm">
            <span class="px-3 py-1 rounded-full bg-status-amber-bg text-status-amber-text font-label text-label-sm">Menunggu Pembayaran</span>
            <span class="font-mono text-mono-md text-muted-slate">Kode Booking: {{ $booking->kode_booking }} • Order: {{ $payment->order_id }}</span>
          </div>
          <h1 class="font-headline text-headline-md text-charcoal-text mt-1">Selesaikan Pembayaran via Midtrans Snap</h1>
        </div>

        <div class="bg-status-amber-bg border border-status-amber-text/20 rounded-xl px-5 py-3 flex items-center gap-gutter-sm shrink-0">
          <span class="material-symbols-outlined text-title-lg text-status-amber-text" aria-hidden="true">timer</span>
          <div class="flex flex-col">
            <span class="font-label text-label-sm text-status-amber-text uppercase">Batas Waktu Bayar</span>
            <span id="countdown-timer" data-deadline="{{ $booking->batas_bayar?->toIso8601String() }}" class="font-headline text-headline-md text-status-amber-text tabular-nums">
              {{ $booking->batas_bayar?->translatedFormat('d M H:i') }} WIB
            </span>
          </div>
        </div>
      </section>

      <!-- Two-Column Midtrans Snap View -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

        <!-- Left: Payment Method Selector (7 cols) -->
        <section class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-lg">
          <div class="flex items-center justify-between border-b border-light-outline-variant pb-4">
            <h2 class="font-title text-title-lg text-charcoal-text">Pilih Metode Pembayaran Midtrans</h2>
            <span class="px-3 py-1 rounded-full bg-soft-gray font-label text-label-sm text-charcoal-text">
              {{ $isMidtransLive ? 'Midtrans Snap Live' : 'Midtrans Snap Sandbox' }}
            </span>
          </div>

          <!-- Method Tabs -->
          <div class="grid grid-cols-3 gap-gutter-sm">
            <button type="button" data-method="va" data-channel="BCA Virtual Account" class="pay-tab px-4 py-3 rounded-xl bg-light-primary text-pure-white font-label text-label-sm text-center transition-colors duration-state-change">Virtual Account</button>
            <button type="button" data-method="qris" data-channel="QRIS Instan" class="pay-tab px-4 py-3 rounded-xl bg-soft-gray text-charcoal-text border border-light-outline-variant font-label text-label-sm text-center transition-colors duration-state-change">QRIS Instan</button>
            <button type="button" data-method="ewallet" data-channel="GoPay" class="pay-tab px-4 py-3 rounded-xl bg-soft-gray text-charcoal-text border border-light-outline-variant font-label text-label-sm text-center transition-colors duration-state-change">E-Wallet</button>
          </div>

          <!-- Panel VA -->
          <div id="panel-va" class="pay-panel flex flex-col gap-gutter-md bg-soft-gray rounded-xl p-5 border border-light-outline-variant">
            <div class="flex items-center justify-between">
              <span class="font-title text-title-md text-charcoal-text">BCA Virtual Account</span>
              <span class="px-2.5 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm">Verifikasi Otomatis</span>
            </div>
            <div class="bg-pure-white rounded-xl p-4 border border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
              <div>
                <span class="font-label text-label-sm text-muted-slate block">Nomor Virtual Account</span>
                <span id="va-number" class="font-headline text-headline-md text-charcoal-text tracking-wider tabular-nums">{{ $booking->virtualAccountNumber() }}</span>
              </div>
              <button id="copy-va-btn" type="button" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-sm transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">content_copy</span>
                <span id="copy-va-label">Salin Nomor</span>
              </button>
            </div>
            <ol class="list-decimal list-inside font-body text-body-md text-muted-slate flex flex-col gap-1">
              <li>Buka aplikasi BCA Mobile atau KlikBCA.</li>
              <li>Pilih menu <strong>m-Transfer &gt; BCA Virtual Account</strong>.</li>
              <li>Masukkan nomor VA di atas dan konfirmasi nominal <strong>{{ $booking->formattedTotal() }}</strong>.</li>
            </ol>
          </div>

          <!-- Panel QRIS -->
          <div id="panel-qris" class="pay-panel hidden flex-col items-center gap-gutter-md bg-soft-gray rounded-xl p-6 border border-light-outline-variant text-center">
            <span class="font-title text-title-md text-charcoal-text">Pindai QRIS Nasional (GPN / Bank / E-Wallet)</span>
            <div class="w-44 h-44 bg-pure-white rounded-2xl border border-light-outline-variant flex flex-col items-center justify-center gap-1 shadow-sm">
              <span class="material-symbols-outlined text-display-xl text-charcoal-text" aria-hidden="true">qr_code_2</span>
              <span class="font-mono text-label-sm text-muted-slate">{{ $booking->kode_booking }}</span>
            </div>
            <p class="font-body text-body-md text-muted-slate">Nominal terisi otomatis sebesar <strong>{{ $booking->formattedTotal() }}</strong>. Status pembayaran diperbarui otomatis oleh webhook Midtrans.</p>
          </div>

          <!-- Panel E-Wallet -->
          <div id="panel-ewallet" class="pay-panel hidden flex-col gap-gutter-md bg-soft-gray rounded-xl p-5 border border-light-outline-variant">
            <span class="font-title text-title-md text-charcoal-text">Pilih Aplikasi E-Wallet</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm">
              @foreach (['GoPay', 'OVO', 'ShopeePay'] as $idx => $wallet)
                <button type="button" data-wallet="{{ $wallet }}" class="wallet-option bg-pure-white rounded-xl p-4 border {{ $idx === 0 ? 'border-2 border-light-primary' : 'border-light-outline-variant' }} text-center font-title text-title-md text-charcoal-text transition-colors duration-state-change">
                  {{ $wallet }}
                </button>
              @endforeach
            </div>
            <p class="font-body text-body-md text-muted-slate">Anda akan diarahkan ke aplikasi e-wallet pilihan untuk menyelesaikan otorisasi pembayaran.</p>
          </div>
        </section>

        <!-- Right: Order Summary (5 cols) -->
        <aside class="lg:col-span-5 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-lg">
          <h2 class="font-title text-title-lg text-charcoal-text border-b border-light-outline-variant pb-4">Rincian Tagihan</h2>
          <dl class="flex flex-col gap-gutter-sm text-body-md">
            <div class="flex justify-between gap-2"><dt class="text-muted-slate">Armada</dt><dd class="font-title text-charcoal-text text-right">{{ $booking->bus?->nama_bus }} ({{ $booking->bus?->label_kapasitas }})</dd></div>
            <div class="flex justify-between gap-2"><dt class="text-muted-slate">Tujuan</dt><dd class="font-title text-charcoal-text text-right">{{ $booking->tujuan }}</dd></div>
            <div class="flex justify-between gap-2"><dt class="text-muted-slate">Jadwal</dt><dd class="font-title text-charcoal-text tabular-nums text-right">{{ $booking->rentangTanggal() }} ({{ $booking->jumlahHari() }} Hari)</dd></div>
            <div class="flex justify-between gap-2"><dt class="text-muted-slate">Pemesan</dt><dd class="font-title text-charcoal-text text-right">{{ $booking->user?->name }}</dd></div>
            <div class="flex justify-between pt-3 border-t border-light-outline-variant">
              <dt class="font-title text-title-md text-charcoal-text">Total Tagihan</dt>
              <dd class="font-headline text-headline-md text-light-primary tabular-nums">{{ $booking->formattedTotal() }}</dd>
            </div>
          </dl>

          <div class="flex flex-col gap-gutter-sm">
            @if ($isMidtransLive)
              <button id="snap-pay-button" type="button" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">payments</span>
                <span>Buka Popup Midtrans Snap</span>
              </button>
            @endif

            <form method="POST" action="{{ route('pelanggan.pembayaran.simulasi', $booking) }}">
              @csrf
              <input type="hidden" id="selected-payment-channel" name="metode" value="BCA Virtual Account">
              <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3.5 rounded-full {{ $isMidtransLive ? 'bg-charcoal hover:bg-charcoal-elevated' : 'bg-light-primary hover:bg-brand-orange-hover' }} text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
                <span>Konfirmasi / Simulasi Bayar Lunas</span>
              </button>
            </form>

            <a href="{{ route('pelanggan.pembayaran.show', $booking) }}" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3 rounded-full border border-light-outline-variant bg-soft-gray hover:bg-pure-white text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">refresh</span>
              <span>Cek Status Pembayaran</span>
            </a>
            <a href="{{ route('pelanggan.pemesanan.index') }}" class="w-full inline-flex items-center justify-center px-6 py-3 rounded-full border border-light-outline-variant bg-pure-white hover:bg-soft-gray text-charcoal-text font-label text-label-sm">
              Lihat Riwayat Pemesanan
            </a>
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
            t.classList.remove('bg-light-primary', 'text-pure-white');
            t.classList.add('bg-soft-gray', 'text-charcoal-text', 'border', 'border-light-outline-variant');
          });
          btn.classList.add('bg-light-primary', 'text-pure-white');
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
            el.classList.remove('border-2', 'border-light-primary');
            el.classList.add('border-light-outline-variant');
          });
          opt.classList.remove('border-light-outline-variant');
          opt.classList.add('border-2', 'border-light-primary');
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
