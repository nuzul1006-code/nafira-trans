@extends('layouts.admin')

@section('title', 'Kelola Pemesanan — Admin Nafira Trans')
@section('admin_menu', 'pemesanan')
@section('breadcrumb', 'Kelola Pemesanan')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Reservasi &amp; Persetujuan</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Kelola Pemesanan Pelanggan</h1>
    </div>
    <span class="px-4 py-2 rounded-full bg-status-blue-bg text-status-blue-text font-label text-label-sm">{{ $bookings->count() }} Pesanan</span>
  </div>

  <div class="flex flex-wrap items-center gap-gutter-sm">
    <a href="{{ route('admin.pemesanan.index') }}" class="px-4 py-2 rounded-full font-label text-label-sm {{ $statusFilter === 'all' ? 'bg-charcoal text-pure-white' : 'bg-pure-white border border-light-outline-variant text-charcoal-text hover:border-brand-orange' }}">Semua</a>
    @foreach ($validStatuses as $st)
      <a href="{{ route('admin.pemesanan.index', ['status' => $st]) }}" class="px-4 py-2 rounded-full font-label text-label-sm {{ $statusFilter === $st ? 'bg-charcoal text-pure-white' : 'bg-pure-white border border-light-outline-variant text-charcoal-text hover:border-brand-orange' }}">{{ $st }}</a>
    @endforeach
  </div>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
            <th class="py-4 px-6">Kode Booking</th>
            <th class="py-4 px-6">Pelanggan</th>
            <th class="py-4 px-6">Armada &amp; Jadwal</th>
            <th class="py-4 px-6">Total</th>
            <th class="py-4 px-6">Status</th>
            <th class="py-4 px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
          @forelse ($bookings as $booking)
            <tr>
              <td class="py-4 px-6 font-mono text-mono-md">{{ $booking->kode_booking }}</td>
              <td class="py-4 px-6 font-title">{{ $booking->user?->name }}</td>
              <td class="py-4 px-6">{{ $booking->bus?->nama_bus }} • {{ $booking->rentangTanggal() }}</td>
              <td class="py-4 px-6 font-title tabular-nums">{{ $booking->formattedTotal() }}</td>
              <td class="py-4 px-6"><span class="px-3 py-1 rounded-full {{ $booking->statusBadgeClass() }} font-label text-label-sm whitespace-nowrap">{{ $booking->status }}</span></td>
              <td class="py-4 px-6 text-right">
                <a href="{{ route('admin.pemesanan.show', $booking) }}" class="px-3 py-1.5 rounded-full border border-light-outline-variant hover:bg-soft-gray font-label text-label-sm text-charcoal-text">Detail</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="py-10 px-6 text-center text-muted-slate">Tidak ada pesanan pada filter ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
