@props(['subtitle' => 'BUS PARIWISATA INDONESIA', 'size' => 'md'])

<div class="inline-flex items-center gap-gutter-sm bg-pure-white text-charcoal-text {{ $size === 'sm' ? 'px-4 py-2' : 'px-5 py-2.5' }} rounded-full shadow-lg shrink-0">
  <img
    src="{{ asset('logo-nafira-trans.png') }}"
    alt="Logo PO Nafira Trans"
    class="{{ $size === 'sm' ? 'w-8 h-8' : 'w-10 h-10' }} object-contain rounded-full shrink-0"
  >
  <div class="flex flex-col">
    <span class="font-headline {{ $size === 'sm' ? 'text-label-lg' : 'text-title-md' }} text-charcoal-text leading-none tracking-tight">NAFIRA TRANS</span>
    <span class="font-label text-label-sm text-light-primary tracking-wider mt-1">{{ $subtitle }}</span>
  </div>
</div>
