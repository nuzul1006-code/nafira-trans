@extends('layouts.admin')

@section('title', 'Detail Pemesanan ' . $booking->kode_booking . ' — Admin Nafira Trans')
@section('admin_menu', 'pemesanan')
@section('breadcrumb', 'Detail Pemesanan')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Rincian Transaksi &amp; Status</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Detail Pemesanan: {{ $booking->kode_booking }}</h1>
    </div>
    <a href="{{ route('admin.pemesanan.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
      <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
      </span>
      <span class="font-label text-label-sm">Kembali</span>
    </a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <article class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-4">
        <h2 class="font-title text-title-lg text-charcoal-text">Data Pemesanan &amp; Midtrans</h2>
        <span class="px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-label-sm">{{ $booking->status }}</span>
      </div>
      <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 text-body-md">
        <div><dt class="text-muted-slate">Nama Pemesan</dt><dd class="font-title">{{ $booking->user?->name }}</dd></div>
        <div><dt class="text-muted-slate">Email E-Invoice</dt><dd class="font-body">{{ $booking->user?->email }}</dd></div>
        <div><dt class="text-muted-slate">ID Midtrans</dt><dd class="font-mono text-mono-md">{{ $payment?->transaction_id ?: ($payment?->order_id ?: '-') }}</dd></div>
        <div><dt class="text-muted-slate">Kanal Pembayaran</dt><dd class="font-title">{{ $payment?->metode ?: '-' }}</dd></div>
        <div><dt class="text-muted-slate">Armada &amp; Durasi</dt><dd class="font-title">{{ $booking->bus?->nama_bus }} • {{ $booking->jumlahHari() }} Hari</dd></div>
        <div><dt class="text-muted-slate">Jadwal</dt><dd class="font-title tabular-nums">{{ $booking->rentangTanggal() }}</dd></div>
        <div><dt class="text-muted-slate">Tujuan</dt><dd class="font-title">{{ $booking->tujuan }}</dd></div>
        <div><dt class="text-muted-slate">Penumpang</dt><dd class="font-title">{{ $booking->jumlah_penumpang }} orang</dd></div>
        <div><dt class="text-muted-slate">Total Tagihan</dt><dd class="font-headline text-title-lg text-light-primary tabular-nums">{{ $booking->formattedTotal() }}</dd></div>
        <div><dt class="text-muted-slate">Status Pembayaran</dt><dd class="font-title">{{ $payment?->statusLabel() ?? 'Belum ada' }}</dd></div>
        @if ($payment?->isRefunded())
          <div class="sm:col-span-2"><dt class="text-muted-slate">Refund</dt><dd class="font-title text-light-error">{{ $payment->formattedRefund() }} ({{ $payment->refunded_at?->translatedFormat('d M Y H:i') }})</dd></div>
        @endif
        @if ($booking->schedules->isNotEmpty())
          <div class="sm:col-span-2"><dt class="text-muted-slate">Pengemudi Ditugaskan</dt><dd class="font-title">{{ $booking->schedules->pluck('driver.nama')->filter()->implode(', ') }}</dd></div>
        @endif
      </dl>
    </article>

    <aside class="lg:col-span-5 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-md">
      <h2 class="font-title text-title-lg text-charcoal-text border-b border-light-outline-variant pb-4">Kontrol Status Operasional</h2>

      <form method="POST" action="{{ route('admin.pemesanan.status', $booking) }}" class="flex flex-col gap-gutter-sm">
        @csrf
        @method('PATCH')
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-charcoal-text">Ubah Status Pemesanan</span>
          <select name="status" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
            @foreach ([\App\Models\Booking::STATUS_MENUNGGU_PEMBAYARAN, \App\Models\Booking::STATUS_DIPROSES, \App\Models\Booking::STATUS_BERJALAN, \App\Models\Booking::STATUS_SELESAI, \App\Models\Booking::STATUS_DIBATALKAN] as $st)
              <option value="{{ $st }}" @selected($booking->status === $st)>{{ $st === \App\Models\Booking::STATUS_DIBATALKAN ? 'Dibatalkan (& Refund bila lunas)' : $st }}</option>
            @endforeach
          </select>
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-charcoal-text">Nominal Refund (opsional, bila dibatalkan setelah lunas)</span>
          <input type="number" name="refund_jumlah" min="0" placeholder="Kosongkan untuk refund penuh" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md">
        </label>
        <button type="submit" class="w-full py-3 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">Simpan Status</button>
      </form>

      <div class="flex flex-col gap-gutter-sm pt-2 border-t border-light-outline-variant">
        @unless ($booking->isPaid())
          @if ($booking->status === \App\Models\Booking::STATUS_MENUNGGU_PEMBAYARAN)
            <form method="POST" action="{{ route('admin.pemesanan.verifikasi', $booking) }}">
              @csrf
              <input type="hidden" name="metode" value="Transfer Manual (Verifikasi Admin)">
              <button type="submit" class="w-full py-3 rounded-full bg-emerald-bg text-emerald-text hover:bg-emerald-text hover:text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">Verifikasi Pembayaran Lunas</button>
            </form>
          @endif
        @endunless
        @if ($booking->isPaid())
          <a href="{{ route('admin.pemesanan.invoice', $booking) }}" class="w-full py-3 rounded-full border border-light-outline-variant text-center font-label text-label-sm text-charcoal-text hover:bg-soft-gray">Lihat E-Invoice</a>
          <a href="{{ route('admin.pemesanan.invoice.pdf', $booking) }}" class="w-full py-3 rounded-full bg-charcoal hover:bg-charcoal-elevated text-center font-label text-label-sm text-pure-white">Unduh E-Invoice PDF</a>
        @endif
        @if ($booking->isPaid() && $booking->schedules->isEmpty() && $booking->status !== \App\Models\Booking::STATUS_DIBATALKAN)
          <a href="{{ route('admin.jadwal.create', ['booking_id' => $booking->id]) }}" class="w-full py-3 rounded-full border border-light-primary text-center font-label text-label-sm text-light-primary hover:bg-light-secondary-container">Tugaskan Pengemudi</a>
        @endif
      </div>
    </aside>
  </div>
@endsection
