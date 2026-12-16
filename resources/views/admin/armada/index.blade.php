@extends('layouts.admin')

@section('title', 'Kelola Armada — Admin Nafira Trans')
@section('admin_menu', 'armada')
@section('breadcrumb', 'Kelola Armada')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Data Master Armada</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">Kelola {{ $buses->count() }} Unit Armada Bus</h1>
    </div>
    <a href="{{ route('admin.armada.create') }}" class="inline-flex items-center gap-gutter-xs px-5 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
      <span>+ Tambah Armada</span>
    </a>
  </div>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant text-muted-slate font-label text-label-sm uppercase">
            <th class="py-4 px-6">Nama Armada</th>
            <th class="py-4 px-6">Plat Nomor</th>
            <th class="py-4 px-6">Kapasitas</th>
            <th class="py-4 px-6">Tarif / Hari</th>
            <th class="py-4 px-6">Status</th>
            <th class="py-4 px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
          @foreach ($buses as $bus)
            <tr>
              <td class="py-4 px-6">
                <span class="font-title text-charcoal-text block">{{ $bus->nama_bus }}</span>
                <span class="text-label-sm text-muted-slate">{{ $bus->label_kategori }} • {{ $bus->sasis ?: 'Pariwisata' }}</span>
              </td>
              <td class="py-4 px-6 font-mono text-mono-md text-charcoal-text">{{ $bus->plat_nomor }}</td>
              <td class="py-4 px-6">{{ $bus->label_kapasitas }}</td>
              <td class="py-4 px-6 font-title tabular-nums">{{ $bus->formattedTarif() }}</td>
              <td class="py-4 px-6">
                <span class="px-3 py-1 rounded-full {{ $bus->isTersedia() ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }} font-label text-label-sm">
                  {{ $bus->status }}
                </span>
              </td>
              <td class="py-4 px-6 text-right">
                <div class="inline-flex items-center gap-gutter-xs">
                  <a href="{{ route('admin.armada.show', $bus) }}" class="px-3 py-1.5 rounded-full border border-light-outline-variant hover:bg-soft-gray font-label text-label-sm text-charcoal-text">Detail</a>
                  <a href="{{ route('admin.armada.edit', $bus) }}" class="px-3 py-1.5 rounded-full bg-light-secondary-container text-light-primary hover:bg-brand-orange hover:text-charcoal font-label text-label-sm transition-colors duration-state-change">Edit</a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
