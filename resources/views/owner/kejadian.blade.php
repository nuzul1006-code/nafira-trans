@extends('layouts.owner')

@section('title', 'Data Laporan Kejadian — Owner Portal')
@section('owner_menu', 'kejadian')
@section('breadcrumb', 'Data Laporan Kejadian')

@section('owner_content')
  <div>
    <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">O07 • AUDIT KESELAMATAN (READ-ONLY)</span>
    <h1 class="font-headline text-headline-md text-charcoal-text">Data Laporan Kejadian &amp; Panic Button</h1>
  </div>

  <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Total Laporan</span>
      <p class="font-headline text-headline-md text-charcoal-text tabular-nums">{{ $incidents->count() }} Kasus</p>
    </div>
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Sinyal Panic Button</span>
      <p class="font-headline text-headline-md text-light-error tabular-nums">{{ $panicCount }} Sinyal</p>
    </div>
    <div class="bg-pure-white rounded-2xl border border-light-outline-variant p-5">
      <span class="font-label text-[11px] text-muted-slate uppercase">Belum Selesai</span>
      <p class="font-headline text-headline-md text-status-amber-text tabular-nums">{{ $activeCount }} Aktif</p>
    </div>
  </section>

  <section class="bg-pure-white rounded-2xl border border-light-outline-variant shadow-ocean-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-soft-gray border-b border-light-outline-variant font-label text-label-sm text-muted-slate uppercase">
            <th class="py-3.5 px-5">ID &amp; Jenis</th>
            <th class="py-3.5 px-5">Booking &amp; Armada</th>
            <th class="py-3.5 px-5">Pelapor &amp; Kronologi</th>
            <th class="py-3.5 px-5">Penanggung Jawab</th>
            <th class="py-3.5 px-5">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant/80 font-body text-body-md">
          @forelse ($incidents as $inc)
            <tr>
              <td class="py-3.5 px-5 whitespace-nowrap">
                <span class="font-mono text-label-sm font-bold {{ $inc->is_panic ? 'text-light-error' : 'text-charcoal-text' }} block">LPR-{{ str_pad((string) $inc->id, 3, '0', STR_PAD_LEFT) }}</span>
                <span class="text-label-sm text-muted-slate">{{ $inc->jenis }}</span>
              </td>
              <td class="py-3.5 px-5">
                <span class="font-mono text-label-sm text-charcoal-text block">{{ $inc->booking?->kode_booking }}</span>
                <span class="text-label-sm text-muted-slate">{{ $inc->booking?->bus?->plat_nomor }}</span>
              </td>
              <td class="py-3.5 px-5 max-w-md">
                <span class="font-title text-charcoal-text block">{{ $inc->reporter?->name }}</span>
                <span class="text-label-sm text-muted-slate">{{ $inc->deskripsi }}</span>
              </td>
              <td class="py-3.5 px-5">{{ $inc->handler?->name ?? 'Belum ditugaskan' }}</td>
              <td class="py-3.5 px-5">
                <span class="px-3 py-1 rounded-full font-label text-[11px] whitespace-nowrap {{ $inc->status === \App\Models\IncidentReport::STATUS_SELESAI ? 'bg-emerald-bg text-emerald-text' : ($inc->status === \App\Models\IncidentReport::STATUS_DITANGANI ? 'bg-status-amber-bg text-status-amber-text' : 'bg-light-error text-pure-white') }}">
                  {{ $inc->status }}
                </span>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="py-8 text-center text-muted-slate">Belum ada laporan kejadian tercatat.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
