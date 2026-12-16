@extends('layouts.admin')

@section('title', 'Laporan Kejadian — Admin Nafira Trans')
@section('admin_menu', 'kejadian')
@section('breadcrumb', 'Laporan Kejadian')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Panic Button &amp; Insiden GPS</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Kelola Laporan Kejadian</h1>
    </div>
    <span class="px-4 py-2 rounded-full {{ $activePanicCount > 0 ? 'bg-light-error text-pure-white' : 'bg-emerald-bg text-emerald-text' }} font-label text-label-sm">
      {{ $activePanicCount > 0 ? $activePanicCount . ' Laporan Aktif' : 'Tidak Ada Laporan Aktif' }}
    </span>
  </div>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
            <th class="py-4 px-6">ID Laporan</th>
            <th class="py-4 px-6">Pelapor &amp; Armada</th>
            <th class="py-4 px-6">Jenis Kejadian</th>
            <th class="py-4 px-6">Waktu &amp; Lokasi GPS</th>
            <th class="py-4 px-6">Status</th>
            <th class="py-4 px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
          @forelse ($incidents as $incident)
            <tr>
              <td class="py-4 px-6 font-mono text-mono-md">LPR-{{ str_pad((string) $incident->id, 3, '0', STR_PAD_LEFT) }}</td>
              <td class="py-4 px-6 font-title">{{ $incident->reporter?->name }} • {{ $incident->booking?->bus?->nama_bus }}</td>
              <td class="py-4 px-6">
                <span class="px-2.5 py-0.5 rounded-full {{ $incident->is_panic ? 'bg-light-error text-pure-white' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">
                  {{ $incident->is_panic ? 'PANIC • ' : '' }}{{ $incident->jenis }}
                </span>
              </td>
              <td class="py-4 px-6 tabular-nums">
                {{ $incident->created_at?->translatedFormat('d M H:i') }} WIB
                @if ($incident->latitude && $incident->longitude)
                  <span class="block font-mono text-label-sm text-muted-slate">{{ $incident->latitude }}, {{ $incident->longitude }}</span>
                @endif
              </td>
              <td class="py-4 px-6">
                @php
                  $cls = match ($incident->status) {
                    'Selesai' => 'bg-emerald-bg text-emerald-text',
                    'Sedang ditangani' => 'bg-status-blue-bg text-status-blue-text',
                    default => 'bg-light-error text-pure-white',
                  };
                @endphp
                <span class="px-3 py-1 rounded-full {{ $cls }} font-label text-label-sm">{{ $incident->status }}</span>
              </td>
              <td class="py-4 px-6 text-right">
                <a href="{{ route('admin.kejadian.show', $incident) }}" class="px-3 py-1.5 rounded-full border border-light-outline-variant hover:bg-soft-gray font-label text-label-sm text-light-primary">Buka Detail</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="py-10 px-6 text-center text-muted-slate">Belum ada laporan kejadian tercatat.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
