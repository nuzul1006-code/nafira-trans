@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Armada' : 'Tambah Armada') . ' — Admin Nafira Trans')
@section('admin_menu', 'armada')
@section('breadcrumb', $isEdit ? 'Edit Armada' : 'Tambah Armada')

@section('admin_content')
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div>
      <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">{{ $isEdit ? 'Pembaruan Data Unit' : 'Tambah Unit Baru' }}</span>
      <h1 class="font-headline text-headline-md text-charcoal-text">{{ $isEdit ? 'Edit Armada: ' . $bus->nama_bus : 'Tambah Armada Bus' }}</h1>
    </div>
    <a href="{{ route('admin.armada.index') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-pure-white hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary text-charcoal-text shadow-ocean-sm transition-all duration-state-change group">
      <span class="w-7 h-7 rounded-full bg-ice-tint text-light-primary flex items-center justify-center transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
      </span>
      <span class="font-label text-label-sm">Kembali</span>
    </a>
  </div>

  <form method="POST" action="{{ $isEdit ? route('admin.armada.update', $bus) : route('admin.armada.store') }}" enctype="multipart/form-data" class="w-full bg-pure-white rounded-2xl border border-light-outline-variant shadow-sm p-6 md:p-8 flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Nama Armada Bus</span>
        <input type="text" name="nama_bus" required value="{{ old('nama_bus', $bus->nama_bus) }}" placeholder="Contoh: Big Bus Luxury VIP" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Kategori Bus</span>
        <select name="kategori" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
          @foreach ($categories as $catKey => $catLabel)
            <option value="{{ $catKey }}" @selected(old('kategori', $bus->kategori) === $catKey)>{{ $catLabel }}</option>
          @endforeach
        </select>
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Plat Nomor Resmi</span>
        <input type="text" name="plat_nomor" required value="{{ old('plat_nomor', $bus->plat_nomor) }}" placeholder="E 7507 NT" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Kapasitas Penumpang (Kursi)</span>
        <input type="number" name="kapasitas" required min="5" max="100" value="{{ old('kapasitas', $bus->kapasitas) }}" placeholder="50" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md tabular-nums">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Label Kapasitas (Opsional)</span>
        <input type="text" name="label_kapasitas" value="{{ old('label_kapasitas', $bus->label_kapasitas) }}" placeholder="50 Kursi / 32 Kursi (Legrest)" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Tarif Sewa / Hari (Rp)</span>
        <input type="number" name="tarif_per_hari" required min="100000" value="{{ old('tarif_per_hari', $bus->tarif_per_hari ? (int) $bus->tarif_per_hari : '') }}" placeholder="3800000" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-mono text-mono-md tabular-nums">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Sasis &amp; Mesin</span>
        <input type="text" name="sasis" value="{{ old('sasis', $bus->sasis) }}" placeholder="Mercedes-Benz OH 1626 / Hino RK8" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Status Operasional</span>
        <select name="status" required class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
          @foreach ([\App\Models\Bus::STATUS_TERSEDIA, 'Perawatan'] as $st)
            <option value="{{ $st }}" @selected(old('status', $bus->status) === $st)>{{ $st }}</option>
          @endforeach
        </select>
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Tahun Rilis</span>
        <input type="text" name="tahun_rilis" value="{{ old('tahun_rilis', $bus->tahun_rilis) }}" placeholder="2024 (Euro 4)" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Konfigurasi Kursi</span>
        <input type="text" name="konfigurasi_kursi" value="{{ old('konfigurasi_kursi', $bus->konfigurasi_kursi) }}" placeholder="2-2 Reclining Seat" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-gutter-xs sm:col-span-2">
        <span class="font-label text-label-sm text-charcoal-text">Fasilitas Kabin (Pisahkan dengan koma)</span>
        <input type="text" name="fasilitas" value="{{ old('fasilitas', $bus->fasilitas) }}" placeholder="AC Dingin, LED TV, Karaoke, Reclining Seat, Bagasi Luas" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-gutter-xs sm:col-span-2">
        <span class="font-label text-label-sm text-charcoal-text">Deskripsi Armada</span>
        <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat keunggulan armada..." class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">{{ old('deskripsi', $bus->deskripsi) }}</textarea>
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">URL Foto Armada (Opsional)</span>
        <input type="text" name="foto" value="{{ old('foto', $bus->foto) }}" placeholder="https://..." class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-charcoal-text">Atau Unggah Berkas Foto (JPG/PNG)</span>
        <input type="file" name="foto_file" accept="image/*" class="rounded-xl border border-light-outline-variant bg-soft-gray px-4 py-2 font-body text-body-md">
      </label>
    </div>

    <div class="flex items-center justify-end gap-gutter-sm pt-4 border-t border-light-outline-variant">
      <a href="{{ route('admin.armada.index') }}" class="px-6 py-2.5 rounded-full border border-light-outline-variant font-label text-label-sm text-charcoal-text">Batal</a>
      <button type="submit" class="px-7 py-2.5 rounded-full bg-light-primary hover:bg-brand-orange-hover text-pure-white font-label text-label-sm uppercase transition-colors duration-state-change">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Armada Baru' }}
      </button>
    </div>
  </form>
@endsection
