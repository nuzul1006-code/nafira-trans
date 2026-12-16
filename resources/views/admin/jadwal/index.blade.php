@extends('layouts.admin')

@section('title', 'Kelola Jadwal & Penugasan — Admin Nafira Trans')
@section('admin_menu', 'jadwal')
@section('breadcrumb', 'Kelola Jadwal')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Penjadwalan Keberangkatan</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Kelola Jadwal &amp; Penugasan</h1>
    </div>
    <a href="{{ route('admin.jadwal.create') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
      <span>+ Tambah Jadwal</span>
    </a>
  </div>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
            <th class="py-4 px-6">Kode Trip</th>
            <th class="py-4 px-6">Armada</th>
            <th class="py-4 px-6">Waktu Keberangkatan</th>
            <th class="py-4 px-6">Tujuan</th>
            <th class="py-4 px-6">Pengemudi Ditugaskan</th>
            <th class="py-4 px-6">Status</th>
            <th class="py-4 px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
          @forelse ($schedules as $schedule)
            <tr>
              <td class="py-4 px-6 font-mono text-mono-md">{{ $schedule->booking?->kode_booking }}</td>
              <td class="py-4 px-6 font-title">{{ $schedule->booking?->bus?->nama_bus }} ({{ $schedule->booking?->bus?->plat_nomor }})</td>
              <td class="py-4 px-6 tabular-nums">
                {{ $schedule->waktu_berangkat?->translatedFormat('d M Y H:i') }} –<br>
                <span class="text-muted-slate">{{ $schedule->waktu_kembali?->translatedFormat('d M Y H:i') }} WIB</span>
              </td>
              <td class="py-4 px-6">{{ $schedule->booking?->tujuan }}</td>
              <td class="py-4 px-6 font-title">{{ $schedule->driver?->nama }}</td>
              <td class="py-4 px-6">
                <span class="px-3 py-1 rounded-full {{ $schedule->booking?->statusBadgeClass() ?? 'bg-status-blue-bg text-status-blue-text' }} font-label text-label-sm">
                  {{ $schedule->booking?->status ?? 'Terjadwal' }}
                </span>
              </td>
              <td class="py-4 px-6 text-right">
                <div class="inline-flex items-center gap-gutter-xs">
                  <a href="{{ route('admin.jadwal.show', $schedule) }}" class="px-3 py-1.5 rounded-full border border-light-outline-variant hover:bg-soft-gray font-label text-label-sm text-charcoal-text">Detail</a>
                  <a href="{{ route('admin.jadwal.edit', $schedule) }}" class="px-3 py-1.5 rounded-full bg-light-secondary-container text-light-primary hover:bg-brand-orange hover:text-charcoal font-label text-label-sm transition-colors duration-state-change">Edit</a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-10 px-6 text-center text-muted-slate">Belum ada jadwal keberangkatan yang ditugaskan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
