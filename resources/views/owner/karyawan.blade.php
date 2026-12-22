@extends('layouts.owner')

@section('title', 'Data Karyawan & Pengemudi — Owner Portal')
@section('owner_menu', 'karyawan')
@section('breadcrumb', 'Data Karyawan & Kru')

@section('owner_content')
  <div>
    <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">O06 • SUMBER DAYA MANUSIA (READ-ONLY)</span>
    <h1 class="font-headline text-headline-md text-charcoal-text">Data Staf Internal &amp; Pengemudi</h1>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
    <!-- Staff Accounts -->
    <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
      <div class="px-6 py-4 border-b border-light-outline-variant flex items-center justify-between">
        <h2 class="font-headline text-title-lg text-charcoal-text">Akun Internal ({{ $staffUsers->count() }})</h2>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-soft-gray border-b border-light-outline-variant font-label text-label-sm text-muted-slate uppercase">
              <th class="py-3 px-5">Nama</th>
              <th class="py-3 px-5">Peran</th>
              <th class="py-3 px-5">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
            @foreach ($staffUsers as $staff)
              <tr>
                <td class="py-3 px-5">
                  <span class="font-title text-charcoal-text block">{{ $staff->name }}</span>
                  <span class="text-label-sm text-muted-slate">{{ $staff->email }}</span>
                </td>
                <td class="py-3 px-5"><span class="px-2.5 py-0.5 rounded-full bg-ice-tint text-ocean-navy font-label text-[11px]">{{ $staff->role }}</span></td>
                <td class="py-3 px-5">
                  <span class="px-2.5 py-0.5 rounded-full font-label text-[11px] {{ $staff->is_active ? 'bg-emerald-bg text-emerald-text' : 'bg-light-error/15 text-light-error' }}">
                    {{ $staff->is_active ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <!-- Drivers -->
    <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
      <div class="px-6 py-4 border-b border-light-outline-variant flex items-center justify-between">
        <h2 class="font-headline text-title-lg text-charcoal-text">Data Pengemudi ({{ $drivers->count() }})</h2>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-soft-gray border-b border-light-outline-variant font-label text-label-sm text-muted-slate uppercase">
              <th class="py-3 px-5">Pengemudi</th>
              <th class="py-3 px-5">No. SIM</th>
              <th class="py-3 px-5">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
            @foreach ($drivers as $driver)
              <tr>
                <td class="py-3 px-5">
                  <span class="font-title text-charcoal-text block">{{ $driver->nama }}</span>
                  <span class="text-label-sm text-muted-slate font-mono">{{ $driver->no_hp }}</span>
                </td>
                <td class="py-3 px-5 font-mono text-label-sm">{{ $driver->no_sim }}</td>
                <td class="py-3 px-5">
                  <span class="px-2.5 py-0.5 rounded-full font-label text-[11px] {{ $driver->status === 'Aktif' ? 'bg-emerald-bg text-emerald-text' : 'bg-status-amber-bg text-status-amber-text' }}">
                    {{ $driver->status }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  </div>
@endsection
