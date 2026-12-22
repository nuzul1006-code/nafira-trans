@extends('layouts.karyawan')

@section('title', 'Laporan Kejadian — Portal Karyawan')
@section('karyawan_menu', 'kejadian')
@section('breadcrumb', 'Laporan Kejadian')

@section('karyawan_content')
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">K04 • TANGGAP DARURAT LAPANGAN</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Laporan Kejadian &amp; Sinyal Panic</h1>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      @foreach (['all' => 'Semua', \App\Models\IncidentReport::STATUS_DIKIRIM => 'Dikirim', \App\Models\IncidentReport::STATUS_DITANGANI => 'Sedang ditangani', \App\Models\IncidentReport::STATUS_SELESAI => 'Selesai'] as $key => $label)
        <a href="{{ route('karyawan.kejadian.index', $key === 'all' ? [] : ['status' => $key]) }}" class="px-4 py-2 rounded-full font-label text-label-sm {{ $activeStatus === $key ? 'bg-charcoal text-pure-white' : 'bg-pure-white border border-light-outline-variant text-charcoal-text hover:border-light-primary' }}">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Left: Incident List (8 cols) -->
    <section class="lg:col-span-8 flex flex-col gap-4">
      @if ($incidents->isEmpty())
        <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-10 text-center font-body text-body-md text-muted-slate">
          Belum ada laporan kejadian pada kategori ini.
        </div>
      @else
        @foreach ($incidents as $inc)
          <article class="bg-pure-white rounded-2xl {{ $inc->is_panic && $inc->status !== \App\Models\IncidentReport::STATUS_SELESAI ? 'border-2 border-light-error' : 'border border-light-outline-variant' }} shadow-ocean-sm p-5 flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex flex-wrap items-center gap-2">
                <span class="font-mono text-mono-md font-bold {{ $inc->is_panic ? 'text-light-error' : 'text-charcoal-text' }}">LPR-{{ str_pad((string) $inc->id, 3, '0', STR_PAD_LEFT) }}</span>
                <span class="font-title text-body-md text-charcoal-text">{{ $inc->jenis }}</span>
                @if ($inc->is_panic)
                  <span class="px-2.5 py-0.5 rounded-full bg-light-error text-pure-white font-label text-[11px]">PANIC</span>
                @endif
              </div>
              <span class="px-3 py-1 rounded-full font-label text-[11px] {{ $inc->status === \App\Models\IncidentReport::STATUS_SELESAI ? 'bg-emerald-bg text-emerald-text' : ($inc->status === \App\Models\IncidentReport::STATUS_DITANGANI ? 'bg-status-amber-bg text-status-amber-text' : 'bg-light-error/15 text-light-error') }}">
                {{ $inc->status }}
              </span>
            </div>

            <p class="font-body text-body-md text-charcoal-text">{{ $inc->deskripsi }}</p>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-light-outline-variant/70 text-label-sm text-muted-slate">
              <span>
                Booking: <strong class="font-mono text-charcoal-text">{{ $inc->booking?->kode_booking }}</strong> ({{ $inc->booking?->bus?->plat_nomor }}) • Pelapor: {{ $inc->reporter?->name }}
                @if ($inc->latitude && $inc->longitude)
                  • <a href="https://www.google.com/maps?q={{ $inc->latitude }},{{ $inc->longitude }}" target="_blank" rel="noopener noreferrer" class="text-light-primary font-label hover:underline">Koordinat GPS</a>
                @endif
              </span>

              <form method="POST" action="{{ route('karyawan.kejadian.status', $inc) }}" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="rounded-xl border border-light-outline-variant bg-soft-gray px-3 py-1.5 font-label text-[12px] text-charcoal-text">
                  @foreach ([\App\Models\IncidentReport::STATUS_DIKIRIM, \App\Models\IncidentReport::STATUS_DITANGANI, \App\Models\IncidentReport::STATUS_SELESAI] as $st)
                    <option value="{{ $st }}" @selected($inc->status === $st)>{{ $st }}</option>
                  @endforeach
                </select>
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-[12px] cursor-pointer">Simpan</button>
              </form>
            </div>
          </article>
        @endforeach
      @endif
    </section>

    <!-- Right: New Field Report Form (4 cols) -->
    <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-md p-6 flex flex-col gap-4">
      <div>
        <span class="font-label text-[11px] text-light-primary uppercase tracking-wider">CATAT KENDALA BARU</span>
        <h2 class="font-headline text-title-lg text-charcoal-text">Buat Laporan Lapangan</h2>
      </div>

      @if ($activeBookings->isEmpty())
        <p class="font-body text-body-md text-muted-slate bg-soft-gray rounded-xl p-4">Belum ada perjalanan aktif yang dapat dilaporkan.</p>
      @else
        <form method="POST" action="{{ route('karyawan.kejadian.store') }}" class="flex flex-col gap-3.5">
          @csrf
          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-charcoal-text">Pilih Trip Aktif</span>
            <select name="booking_id" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-3.5 py-2.5 font-body text-body-md text-charcoal-text">
              @foreach ($activeBookings as $b)
                <option value="{{ $b->id }}">{{ $b->kode_booking }} — {{ $b->bus?->plat_nomor }}</option>
              @endforeach
            </select>
          </label>

          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-charcoal-text">Jenis Kejadian</span>
            <select name="jenis" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-3.5 py-2.5 font-body text-body-md text-charcoal-text">
              @foreach ($incidentTypes as $type)
                <option value="{{ $type }}">{{ $type }}</option>
              @endforeach
            </select>
          </label>

          <label class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-charcoal-text">Deskripsi Lapangan</span>
            <textarea name="deskripsi" rows="3" required placeholder="Jelaskan kondisi armada / rute saat ini..." class="rounded-xl border border-light-outline-variant bg-soft-gray px-3.5 py-2.5 font-body text-body-md text-charcoal-text"></textarea>
          </label>

          <div class="grid grid-cols-2 gap-2">
            <input type="number" step="any" name="latitude" placeholder="Latitude" class="rounded-xl border border-light-outline-variant bg-soft-gray px-3 py-2 font-mono text-label-sm">
            <input type="number" step="any" name="longitude" placeholder="Longitude" class="rounded-xl border border-light-outline-variant bg-soft-gray px-3 py-2 font-mono text-label-sm">
          </div>

          <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_panic" value="1" class="rounded border-light-outline-variant text-light-error focus:ring-light-error">
            <span class="font-label text-label-sm text-light-error">Tandai sebagai Darurat (Panic)</span>
          </label>

          <button type="submit" class="w-full py-3 rounded-xl bg-light-primary hover:bg-ocean-teal-hover text-pure-white font-label text-label-sm shadow-ocean-sm cursor-pointer">
            Kirim Laporan Lapangan
          </button>
        </form>
      @endif
    </aside>
  </div>
@endsection
