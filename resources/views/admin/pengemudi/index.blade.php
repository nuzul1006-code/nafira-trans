@extends('layouts.admin')

@section('title', 'Kelola Pengemudi — Admin Nafira Trans')
@section('admin_menu', 'pengemudi')
@section('breadcrumb', 'Kelola Pengemudi')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Data Kru &amp; Pengemudi</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Kelola Pengemudi ({{ $drivers->count() }} Personel)</h1>
    </div>
    <a href="{{ route('admin.pengemudi.create') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
      <span>+ Tambah Pengemudi</span>
    </a>
  </div>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
            <th class="py-4 px-6">Nama Pengemudi</th>
            <th class="py-4 px-6">Nomor SIM B1/B2</th>
            <th class="py-4 px-6">Nomor WhatsApp</th>
            <th class="py-4 px-6">Penugasan Terakhir</th>
            <th class="py-4 px-6">Status</th>
            <th class="py-4 px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
          @foreach ($drivers as $driver)
            @php $latestSch = $driver->schedules->first(); @endphp
            <tr>
              <td class="py-4 px-6 font-title text-charcoal-text">{{ $driver->nama }}</td>
              <td class="py-4 px-6 font-mono text-mono-md">{{ $driver->no_sim }}</td>
              <td class="py-4 px-6 font-mono text-mono-md">{{ $driver->no_hp ?: '-' }}</td>
              <td class="py-4 px-6">
                @if ($latestSch && $latestSch->booking?->bus)
                  {{ $latestSch->booking->bus->nama_bus }} ({{ $latestSch->booking->bus->plat_nomor }})
                @else
                  <span class="text-muted-slate">Siaga Garasi ({{ $driver->schedules_count }} trip)</span>
                @endif
              </td>
              <td class="py-4 px-6">
                <span class="px-3 py-1 rounded-full {{ $driver->status === \App\Models\Driver::STATUS_AKTIF ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">
                  {{ $driver->status }}
                </span>
              </td>
              <td class="py-4 px-6 text-right">
                <div class="inline-flex items-center gap-gutter-xs">
                  <a href="{{ route('admin.pengemudi.show', $driver) }}" class="px-3 py-1.5 rounded-full border border-light-outline-variant hover:bg-soft-gray font-label text-label-sm text-charcoal-text">Detail</a>
                  <a href="{{ route('admin.pengemudi.edit', $driver) }}" class="px-3 py-1.5 rounded-full bg-light-secondary-container text-light-primary hover:bg-brand-orange hover:text-charcoal font-label text-label-sm transition-colors duration-state-change">Edit</a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
