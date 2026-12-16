@extends('layouts.nafira')

@section('title', 'Portal Pelanggan — Nafira Trans')
@section('body_class', 'bg-soft-gray text-charcoal-text font-body antialiased')

@section('content')
  <div class="min-h-screen flex flex-col">
    <x-customer-header active="dashboard" />

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-10 flex flex-col gap-gutter-xl">
      @if (session('status'))
        <div role="status" class="rounded-xl bg-emerald-bg text-emerald-text px-5 py-4 font-label text-label-lg flex items-center gap-gutter-sm border border-emerald-text/20 shadow-sm">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      <!-- Customer Profile Summary -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant p-6 md:p-8 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-md">
          <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-light-primary text-pure-white font-headline text-headline-md shrink-0">
            {{ $user->initials() }}
          </span>
          <div class="flex flex-col gap-gutter-xs">
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <h1 class="font-headline text-headline-md text-charcoal-text">Halo, {{ $user->name }}</h1>
              <span class="px-3 py-1 rounded-full bg-emerald-bg text-emerald-text font-label text-label-sm">{{ $user->role }}</span>
            </div>
            <p class="font-body text-body-md text-muted-slate">
              {{ $user->email }}
              @if ($user->no_hp)
                • {{ $user->no_hp }}
              @endif
            </p>
          </div>
        </div>

        <div class="flex flex-wrap gap-gutter-sm">
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="inline-flex items-center gap-gutter-xs px-5 py-3 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_circle</span>
            <span>Pesan Armada</span>
          </a>
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="inline-flex items-center gap-gutter-xs px-5 py-3 rounded-full border border-light-outline-variant bg-pure-white hover:border-brand-orange text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">receipt_long</span>
            <span>Riwayat ({{ $bookingStats['total'] }})</span>
          </a>
          <a href="{{ route('pelanggan.profil') }}" class="inline-flex items-center gap-gutter-xs px-5 py-3 rounded-full border border-light-outline-variant bg-soft-gray hover:border-brand-orange text-charcoal-text font-label text-label-sm transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">manage_accounts</span>
            <span>Kelola Profil</span>
          </a>
        </div>
      </section>

      <!-- Recent Bookings Section -->
      <section class="bg-pure-white rounded-2xl border border-light-outline-variant p-6 md:p-8 shadow-sm flex flex-col gap-gutter-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
          <div>
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Ringkasan Pesanan</span>
            <h2 class="font-headline text-title-lg text-charcoal-text">Pesanan Terbaru Saya</h2>
          </div>
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="inline-flex items-center gap-1 text-light-primary hover:underline font-label text-label-sm">
            <span>Lihat Semua Riwayat</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        @if ($recentBookings->isEmpty())
          <div class="rounded-xl bg-soft-gray border border-light-outline-variant p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div>
              <p class="font-title text-title-md text-charcoal-text">Belum ada pemesanan tercatat</p>
              <p class="font-body text-body-md text-muted-slate">Pilih armada pariwisata dan jadwal keberangkatan H-1 secara online tanpa khawatir bentrok jadwal.</p>
            </div>
            <a href="{{ route('pelanggan.pemesanan.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-5 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm shrink-0">
              <span>Buat Pesanan Pertama</span>
            </a>
          </div>
        @else
          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
            @foreach ($recentBookings as $booking)
              <article class="rounded-xl border border-light-outline-variant bg-soft-gray/60 p-4 flex flex-col justify-between gap-gutter-sm">
                <div class="flex flex-col gap-1.5">
                  <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-mono-md text-charcoal-text font-semibold">{{ $booking->kode_booking }}</span>
                    <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $booking->statusBadgeClass() }}">{{ $booking->status }}</span>
                  </div>
                  <p class="font-title text-title-md text-charcoal-text">{{ $booking->bus?->nama_bus ?? 'Armada Nafira' }}</p>
                  <p class="font-body text-body-md text-muted-slate">{{ $booking->tujuan }}</p>
                  <p class="font-body text-label-sm text-muted-slate tabular-nums">{{ $booking->rentangTanggal() }} ({{ $booking->jumlahHari() }} hari)</p>
                </div>
                <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between gap-2">
                  <span class="font-title text-title-md text-charcoal-text tabular-nums">{{ $booking->formattedTotal() }}</span>
                  <a href="{{ route('pelanggan.pemesanan.show', $booking) }}" class="px-3.5 py-1.5 rounded-full bg-pure-white border border-light-outline-variant hover:border-brand-orange text-charcoal-text font-label text-label-sm">Detail</a>
                </div>
              </article>
            @endforeach
          </div>
        @endif
      </section>

      <!-- Stage Progress Info -->
      <section class="bg-charcoal banner-ambient-glow text-pure-white rounded-2xl p-6 md:p-8 flex flex-col gap-gutter-md border border-dark-outline-variant">
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-brand-orange text-title-lg" aria-hidden="true">verified</span>
          <span class="font-label text-label-sm text-brand-orange uppercase tracking-wider">Pemesanan, Midtrans Snap &amp; E-Invoice Aktif</span>
        </div>
        <h2 class="font-headline text-title-lg text-pure-white">Reservasi Anti Double-Booking, Pembayaran Midtrans &amp; E-Invoice PDF Otomatis</h2>
        <p class="font-body text-body-md text-dark-on-surface-variant max-w-3xl">
          Pemesanan armada kini terintegrasi penuh mulai dari pengecekan jadwal anti double-booking (<code class="font-mono text-brand-orange">DB::transaction + lockForUpdate()</code>), pembayaran Midtrans Snap (Virtual Account, QRIS, E-Wallet), hingga unduh &amp; pengiriman E-Invoice PDF otomatis ke email Anda.
        </p>
        <div class="flex flex-wrap gap-gutter-sm pt-1">
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-brand-orange hover:bg-brand-orange-hover text-charcoal font-label text-label-sm">
            <span>Buat Pemesanan Baru</span>
          </a>
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-pure-white text-charcoal-text hover:bg-soft-gray font-label text-label-sm">
            <span>Riwayat &amp; E-Invoice</span>
          </a>
          <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-whatsapp hover:bg-emerald-text text-pure-white font-label text-label-sm">
            <span>Konsultasi WhatsApp</span>
          </a>
        </div>
      </section>

      <!-- Quick Fleet Overview -->
      <section class="flex flex-col gap-gutter-md">
        <h2 class="font-headline text-title-lg text-charcoal-text">Armada Tersedia ({{ $buses->count() }} Unit)</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
          @foreach ($buses as $bus)
            <article class="bg-pure-white rounded-xl border border-light-outline-variant p-5 flex flex-col justify-between gap-gutter-md shadow-sm">
              <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-primary font-label text-label-sm">{{ $bus->label_kategori }}</span>
                  <span class="font-mono text-label-sm text-muted-slate">{{ $bus->plat_nomor }}</span>
                </div>
                <h3 class="font-headline text-title-md text-charcoal-text mt-2">{{ $bus->nama_bus }}</h3>
                <p class="font-body text-body-md text-muted-slate">{{ $bus->label_kapasitas }}</p>
              </div>
              <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <span class="font-title text-title-md text-charcoal-text tabular-nums">{{ $bus->formattedTarif() }}<span class="text-body-md text-muted-slate font-body">/hari</span></span>
                <div class="flex items-center gap-1.5">
                  <a href="{{ route('armada.show', $bus) }}" class="px-3 py-1.5 rounded-full border border-light-outline-variant hover:border-brand-orange text-charcoal-text font-label text-label-sm transition-colors duration-state-change">Detail</a>
                  <a href="{{ route('pelanggan.pemesanan.create', ['bus' => $bus->id]) }}" class="px-3.5 py-1.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm transition-colors duration-state-change">Pesan</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    </main>

    <x-footer />
  </div>
@endsection
