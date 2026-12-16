@extends('layouts.nafira')

@section('title', 'Detail Pesanan ' . $booking->kode_booking . ' — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="riwayat" />

    <main class="flex-1 max-w-5xl w-full mx-auto px-page-margin pt-section-sm pb-24 flex flex-col gap-gutter-lg">

      @if (session('status'))
        <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-5 py-3.5 font-label text-label-lg flex items-center gap-gutter-sm border border-emerald-text/20">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif
      @if ($errors->any())
        <div role="alert" class="rounded-xl bg-light-error/10 text-light-error px-5 py-3.5 font-body text-body-md border border-light-error/25">{{ $errors->first() }}</div>
      @endif

      <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <a href="{{ route('pelanggan.pemesanan.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-black hover:bg-neutral-800 text-pure-white shadow-sm hover:shadow-md transition-all duration-state-change group">
          <span class="w-7 h-7 rounded-full bg-pure-white/15 group-hover:bg-pure-white/25 text-pure-white flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
          </span>
          <span class="font-label text-label-sm">Kembali ke Riwayat Pemesanan</span>
        </a>
        <span class="px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-label-sm">{{ $booking->status }}</span>
      </div>

      <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-start justify-between gap-gutter-md pb-4 border-b border-light-outline-variant">
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Ringkasan Pesanan</span>
            <h1 class="font-headline text-headline-md text-charcoal-text font-mono">{{ $booking->kode_booking }}</h1>
          </div>
          <div class="text-right">
            <span class="font-label text-label-sm text-muted-slate uppercase">Total Pembayaran</span>
            <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $booking->formattedTotal() }}</p>
          </div>
        </div>

        <div class="flex items-center gap-gutter-md bg-soft-gray rounded-xl p-3">
          <img src="{{ $booking->bus->foto }}" alt="{{ $booking->bus->nama_bus }}" data-fallback="true" class="w-24 h-20 rounded-lg object-cover shrink-0">
          <div class="flex flex-col">
            <span class="font-title text-title-md text-charcoal-text">{{ $booking->bus->nama_bus }}</span>
            <span class="font-body text-body-md text-muted-slate">{{ $booking->bus->label_kapasitas }} • {{ $booking->bus->plat_nomor }}</span>
            <a href="{{ route('armada.show', $booking->bus) }}" class="font-label text-label-sm text-light-primary hover:underline mt-1">Lihat detail armada</a>
          </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8 font-body text-body-md">
          <div><dt class="text-muted-slate">Tanggal Sewa</dt><dd class="font-title text-charcoal-text tabular-nums">{{ $booking->rentangTanggal() }} ({{ $booking->jumlahHari() }} hari)</dd></div>
          <div><dt class="text-muted-slate">Tarif Harian</dt><dd class="font-title text-charcoal-text tabular-nums">{{ $booking->bus->formattedTarif() }}</dd></div>
          <div><dt class="text-muted-slate">Kota Tujuan</dt><dd class="font-title text-charcoal-text">{{ $booking->tujuan }}</dd></div>
          <div><dt class="text-muted-slate">Jumlah Penumpang</dt><dd class="font-title text-charcoal-text tabular-nums">{{ $booking->jumlah_penumpang }} orang</dd></div>
          <div class="sm:col-span-2"><dt class="text-muted-slate">Titik Penjemputan</dt><dd class="font-title text-charcoal-text">{{ $booking->titik_jemput }}</dd></div>
          @if ($booking->catatan)
            <div class="sm:col-span-2"><dt class="text-muted-slate">Catatan</dt><dd class="font-title text-charcoal-text">{{ $booking->catatan }}</dd></div>
          @endif
          <div><dt class="text-muted-slate">Pemesan</dt><dd class="font-title text-charcoal-text">{{ $booking->user->name }}</dd></div>
          <div><dt class="text-muted-slate">Dibuat Pada</dt><dd class="font-title text-charcoal-text tabular-nums">{{ $booking->created_at->translatedFormat('d M Y H:i') }} WIB</dd></div>
        </dl>

        @if ($booking->status === \App\Models\Booking::STATUS_MENUNGGU_PEMBAYARAN)
          <div class="rounded-xl bg-status-amber-bg text-status-amber-text p-4 flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">schedule</span>
            <div class="flex flex-col gap-0.5">
              <span class="font-label text-label-lg">Menunggu Pembayaran</span>
              <p class="font-body text-body-md">Selesaikan pembayaran sebelum <strong>{{ $booking->batas_bayar->translatedFormat('d M Y H:i') }} WIB</strong>. Jika terlewat, pesanan otomatis dibatalkan dan jadwal bus kembali tersedia.</p>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row gap-gutter-sm">
            <a href="{{ route('pelanggan.pembayaran.show', $booking) }}" class="inline-flex items-center justify-center gap-gutter-xs px-6 py-3 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-lg uppercase transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">payments</span>
              <span>Bayar Sekarang via Midtrans</span>
            </a>
            <form method="POST" action="{{ route('pelanggan.pemesanan.cancel', $booking) }}" onsubmit="return confirm('Batalkan pesanan {{ $booking->kode_booking }}?');">
              @csrf
              <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-6 py-3 rounded-full border border-light-error text-light-error hover:bg-light-error hover:text-pure-white font-label text-label-lg transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">cancel</span>
                <span>Batalkan Pesanan</span>
              </button>
            </form>
          </div>
        @elseif ($booking->status === \App\Models\Booking::STATUS_DIBATALKAN)
          <div class="rounded-xl bg-light-error/10 text-light-error p-4 font-body text-body-md">Pesanan ini telah dibatalkan. Jadwal bus sudah tersedia kembali untuk pelanggan lain.</div>
        @else
          <div class="rounded-xl bg-status-blue-bg text-status-blue-text p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <span class="font-body text-body-md">Pembayaran telah terverifikasi lunas. Pembatalan setelah lunas hanya dapat dilakukan melalui pengajuan ke Admin.</span>
            <div class="flex flex-wrap items-center gap-gutter-xs shrink-0">
              <a href="{{ route('pelanggan.pemesanan.invoice', $booking) }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
                <span>Lihat E-Invoice</span>
              </a>
              <a href="{{ route('pelanggan.pemesanan.invoice.pdf', $booking) }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-charcoal hover:bg-charcoal-elevated text-pure-white font-label text-label-sm transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                <span>Unduh PDF</span>
              </a>
            </div>
          </div>
        @endif
      </section>
    </main>

    <x-footer />
  </div>
@endsection
