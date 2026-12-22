@extends('layouts.owner')

@section('title', 'Laporan Pendapatan — Owner Portal')
@section('owner_menu', 'pendapatan')
@section('breadcrumb', 'Laporan Pendapatan')

@section('owner_content')
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">O03 • REKAPITULASI KEUANGAN</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Laporan Pendapatan Midtrans</h1>
    </div>

    <a href="{{ route('owner.laporan.pendapatan', array_filter(['dari' => $dari, 'sampai' => $sampai, 'export' => 'csv'])) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
      <span>Export CSV</span>
    </a>
  </div>

  <!-- KPI Cards -->
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Pendapatan Bersih</span>
      <p class="font-headline text-headline-md text-emerald-text tabular-nums">Rp {{ number_format($netPaid, 0, ',', '.') }}</p>
    </div>
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Total Lunas (Bruto)</span>
      <p class="font-headline text-headline-md text-ocean-navy tabular-nums">Rp {{ number_format($grossPaid, 0, ',', '.') }}</p>
    </div>
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Menunggu Pembayaran</span>
      <p class="font-headline text-headline-md text-status-amber-text tabular-nums">Rp {{ number_format($pendingAmount, 0, ',', '.') }}</p>
    </div>
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Total Refund</span>
      <p class="font-headline text-headline-md text-light-error tabular-nums">Rp {{ number_format($totalRefund, 0, ',', '.') }}</p>
    </div>
  </section>

  <!-- Method Breakdown -->
  @if ($byMethod->isNotEmpty())
    <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm p-6 flex flex-col gap-4">
      <h2 class="font-headline text-title-lg text-charcoal-text">Ringkasan per Kanal Pembayaran</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($byMethod as $row)
          <div class="rounded-xl bg-soft-gray border border-light-outline-variant p-4">
            <span class="font-label text-label-sm text-light-primary block">{{ $row['metode'] }}</span>
            <p class="font-headline text-title-lg text-charcoal-text tabular-nums mt-1">Rp {{ number_format($row['total'], 0, ',', '.') }}</p>
            <span class="font-body text-[12px] text-muted-slate">{{ $row['count'] }} transaksi lunas</span>
          </div>
        @endforeach
      </div>
    </section>
  @endif

  <!-- Full Payments Table -->
  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant font-label text-label-sm text-muted-slate uppercase">
            <th class="py-3.5 px-5">Order ID</th>
            <th class="py-3.5 px-5">Kode Booking</th>
            <th class="py-3.5 px-5">Pelanggan &amp; Unit</th>
            <th class="py-3.5 px-5">Metode</th>
            <th class="py-3.5 px-5 text-right">Nominal</th>
            <th class="py-3.5 px-5">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
          @forelse ($payments as $p)
            <tr>
              <td class="py-3.5 px-5 font-mono text-label-sm text-charcoal-text">{{ $p->order_id }}</td>
              <td class="py-3.5 px-5 font-mono text-label-sm">{{ $p->booking?->kode_booking }}</td>
              <td class="py-3.5 px-5">
                <span class="font-title text-charcoal-text block">{{ $p->booking?->user?->name }}</span>
                <span class="text-label-sm text-muted-slate">{{ $p->booking?->bus?->nama_bus }}</span>
              </td>
              <td class="py-3.5 px-5">{{ $p->metode ?: 'Midtrans Snap' }}</td>
              <td class="py-3.5 px-5 text-right font-title text-ocean-navy tabular-nums whitespace-nowrap">{{ $p->formattedJumlah() }}</td>
              <td class="py-3.5 px-5"><span class="px-3 py-1 rounded-full {{ $p->statusBadgeClass() }} font-label text-[11px] whitespace-nowrap">{{ $p->statusLabel() }}</span></td>
            </tr>
          @empty
            <tr><td colspan="6" class="py-8 text-center text-muted-slate">Belum ada transaksi pembayaran tercatat.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
