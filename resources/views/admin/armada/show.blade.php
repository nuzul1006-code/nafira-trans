@extends('layouts.admin')

@section('title', 'Detail Armada ' . $bus->nama_bus . ' — Admin Nafira Trans')
@section('admin_menu', 'armada')
@section('breadcrumb', 'Detail Armada')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Rincian Unit &amp; Konfirmasi Aksi</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">{{ $bus->nama_bus }} ({{ $bus->plat_nomor }})</h1>
    </div>
    <div class="flex items-center gap-gutter-sm">
      <a href="{{ route('admin.armada.edit', $bus) }}" class="px-5 py-2 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm">Edit Armada</a>
      <a href="{{ route('admin.armada.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
        <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
        </span>
        <span class="font-label text-label-sm">Kembali</span>
      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <article class="lg:col-span-7 bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden flex flex-col">
      <img src="{{ $bus->foto }}" alt="{{ $bus->nama_bus }}" data-fallback="true" class="w-full h-64 object-cover">
      <div class="p-6 flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full bg-light-primary text-pure-white font-label text-label-sm">{{ $bus->label_kategori }}</span>
          <span class="px-3 py-1 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">{{ $bus->status }}</span>
        </div>
        <p class="font-body text-body-md text-muted-slate">{{ $bus->deskripsi }}</p>
        <dl class="grid grid-cols-2 gap-y-3 gap-x-4 text-body-md border-t border-light-outline-variant pt-4">
          <div><dt class="text-muted-slate">Plat Nomor</dt><dd class="font-mono font-semibold">{{ $bus->plat_nomor }}</dd></div>
          <div><dt class="text-muted-slate">Tarif Harian</dt><dd class="font-title text-light-primary">{{ $bus->formattedTarif() }}</dd></div>
          <div><dt class="text-muted-slate">Kapasitas</dt><dd class="font-title">{{ $bus->label_kapasitas }}</dd></div>
          <div><dt class="text-muted-slate">Sasis &amp; Tahun</dt><dd class="font-title">{{ $bus->sasis ?: '-' }} {{ $bus->tahun_rilis ? '(' . $bus->tahun_rilis . ')' : '' }}</dd></div>
          <div class="col-span-2"><dt class="text-muted-slate">Fasilitas</dt><dd class="font-body">{{ $bus->fasilitas ?: '-' }}</dd></div>
        </dl>
      </div>
    </article>

    <aside class="lg:col-span-5 flex flex-col gap-gutter-md">
      <article class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 flex flex-col gap-gutter-sm">
        <h2 class="font-title text-title-lg text-charcoal-text">Riwayat Pemesanan Unit</h2>
        @if ($bus->bookings->isEmpty())
          <p class="font-body text-body-md text-muted-slate">Belum ada transaksi pemesanan pada unit ini.</p>
        @else
          <div class="divide-y divide-light-outline-variant">
            @foreach ($bus->bookings as $bk)
              <div class="py-2.5 flex items-center justify-between gap-2 text-body-md">
                <div>
                  <a href="{{ route('admin.pemesanan.show', $bk) }}" class="font-mono font-semibold text-light-primary hover:underline">{{ $bk->kode_booking }}</a>
                  <span class="block text-muted-slate">{{ $bk->user?->name }} • {{ $bk->rentangTanggal() }}</span>
                </div>
                <span class="px-2.5 py-0.5 rounded-full {{ $bk->statusBadgeClass() }} font-label text-label-sm">{{ $bk->status }}</span>
              </div>
            @endforeach
          </div>
        @endif
      </article>

      <article class="bg-pure-white rounded-2xl border border-light-error/30 shadow-sm p-6 flex flex-col gap-gutter-sm">
        <h2 class="font-title text-title-md text-light-error">Hapus Unit Armada</h2>
        <p class="font-body text-body-md text-muted-slate">Armada yang masih memiliki jadwal/pesanan aktif dilindungi otomatis agar tidak terhapus.</p>
        <form method="POST" action="{{ route('admin.armada.destroy', $bus) }}" onsubmit="return confirm('Hapus permanen unit armada {{ $bus->plat_nomor }}?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="w-full py-2.5 rounded-full border border-light-error text-light-error hover:bg-light-error hover:text-pure-white font-label text-label-sm transition-colors duration-state-change">
            Konfirmasi Hapus Armada
          </button>
        </form>
      </article>
    </aside>
  </div>
@endsection
