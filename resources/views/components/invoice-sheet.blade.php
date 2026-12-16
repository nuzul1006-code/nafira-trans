@props(['booking', 'payment' => null])

@php
  $paid = $booking->isPaid();
  $payRecord = $payment ?? $booking->paidPayment() ?? $booking->latestPayment();
  $issuedAt = $payRecord?->paid_at ?? $booking->created_at ?? now();
@endphp

<article id="invoice-sheet" class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-md overflow-hidden">
  <!-- Letterhead -->
  <div class="bg-charcoal text-pure-white p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
    <div>
      <div class="flex items-center gap-gutter-sm">
        <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-10 h-10 rounded-full bg-pure-white p-0.5 object-contain shrink-0">
        <span class="font-headline text-headline-md text-pure-white tracking-tight">{{ strtoupper(config('nafira.brand', 'PO NAFIRA TRANS')) }}</span>
      </div>
      <p class="font-body text-body-md text-dark-on-surface-variant mt-2">{{ config('nafira.address') }}</p>
      <p class="font-mono text-mono-md text-brand-orange mt-0.5">{{ config('nafira.email') }} • {{ config('nafira.whatsapp_display') }}</p>
    </div>
    <div class="flex flex-col sm:items-end gap-1">
      <span class="px-4 py-1 rounded-full {{ $paid ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm uppercase w-fit">
        {{ $paid ? 'LUNAS' : $booking->status }}
      </span>
      <span class="font-mono text-mono-md text-pure-white mt-1">{{ $booking->invoiceNumber() }}</span>
      <span class="font-body text-body-md text-dark-on-surface-variant tabular-nums">{{ $issuedAt->translatedFormat('d F Y') }}</span>
    </div>
  </div>

  <!-- Invoice Metadata -->
  <div class="p-8 flex flex-col gap-gutter-xl">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg pb-6 border-b border-light-outline-variant">
      <div class="flex flex-col gap-1">
        <span class="font-label text-label-sm text-muted-slate uppercase">Ditagihkan Kepada</span>
        <span class="font-title text-title-lg text-charcoal-text">{{ $booking->user?->name }}</span>
        <span class="font-body text-body-md text-muted-slate">Titik Jemput: {{ $booking->titik_jemput }}</span>
        <span class="font-mono text-mono-md text-charcoal-text">{{ $booking->user?->no_hp ?: '-' }} • {{ $booking->user?->email }}</span>
      </div>
      <div class="flex flex-col gap-1 sm:text-right">
        <span class="font-label text-label-sm text-muted-slate uppercase">Detail Pembayaran Midtrans</span>
        <span class="font-title text-title-md text-charcoal-text">{{ $payRecord?->metode ?: 'Midtrans Snap' }}</span>
        <span class="font-mono text-mono-md text-charcoal-text">Ref: {{ $payRecord?->transaction_id ?: ($payRecord?->order_id ?: '-') }}</span>
        <span class="font-body text-body-md {{ $paid ? 'text-emerald-text' : 'text-status-amber-text' }}">
          {{ $paid ? 'Terverifikasi Otomatis (Webhook Midtrans)' : 'Menunggu Konfirmasi Pembayaran' }}
        </span>
      </div>
    </div>

    <!-- Itemized Table -->
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
            <th class="py-3 pr-4">Deskripsi Layanan Armada</th>
            <th class="py-3 px-4">Jadwal Sewa</th>
            <th class="py-3 px-4 text-right">Tarif/Hari</th>
            <th class="py-3 pl-4 text-right">Subtotal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
          <tr>
            <td class="py-4 pr-4">
              <span class="font-title text-charcoal-text block">{{ $booking->bus?->nama_bus }} ({{ $booking->bus?->label_kapasitas }})</span>
              <span class="text-muted-slate">Plat {{ $booking->bus?->plat_nomor }} • Tujuan {{ $booking->tujuan }} ({{ $booking->jumlah_penumpang }} penumpang) • Termasuk BBM &amp; Kru</span>
            </td>
            <td class="py-4 px-4 tabular-nums">{{ $booking->rentangTanggal() }} ({{ $booking->jumlahHari() }} Hari)</td>
            <td class="py-4 px-4 text-right tabular-nums">{{ $booking->bus?->formattedTarif() }}</td>
            <td class="py-4 pl-4 text-right font-title text-charcoal-text tabular-nums">{{ $booking->formattedTotal() }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Totals -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-lg pt-4 border-t border-light-outline-variant">
      <div class="flex items-center gap-gutter-md bg-soft-gray rounded-xl p-4">
        <span class="material-symbols-outlined text-headline-lg text-charcoal-text" aria-hidden="true">qr_code_2</span>
        <div class="flex flex-col">
          <span class="font-label text-label-sm text-charcoal-text">Verifikasi Keaslian Dokumen ({{ $booking->kode_booking }})</span>
          <span class="font-body text-body-md text-muted-slate">Diterbitkan resmi oleh sistem {{ config('nafira.brand') }}</span>
        </div>
      </div>

      <div class="w-full sm:w-72 flex flex-col gap-2">
        <div class="flex justify-between text-body-md"><span class="text-muted-slate">Subtotal</span><span class="tabular-nums">{{ $booking->formattedTotal() }}</span></div>
        <div class="flex justify-between text-body-md"><span class="text-muted-slate">Biaya Layanan</span><span class="text-emerald-text">Gratis</span></div>
        <div class="flex justify-between pt-2 border-t border-light-outline-variant">
          <span class="font-title text-title-md text-charcoal-text">{{ $paid ? 'Total Lunas' : 'Total Tagihan' }}</span>
          <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $booking->formattedTotal() }}</span>
        </div>
      </div>
    </div>
  </div>
</article>
