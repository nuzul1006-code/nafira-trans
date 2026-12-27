@props([
  'subtitle' => 'BUS PARIWISATA • INDRAMAYU',
  'size' => 'sm',
  'titleFirst' => 'NAFIRA',
  'titleSecond' => 'TRANS',
])

<span class="group inline-flex items-center {{ $size === 'md' ? 'gap-3 sm:gap-3.5' : 'gap-2 sm:gap-3' }} shrink-0 max-w-full">
  <span class="inline-flex items-center justify-center rounded-xl bg-pure-white {{ $size === 'md' ? 'px-2.5 py-1.5' : 'px-1.5 sm:px-2 py-1' }} shadow-ocean-sm ring-1 ring-brand-orange/40 transition-transform duration-state-change group-hover:scale-105 shrink-0">
    <img
      src="{{ asset('logo-nafira-trans.png') }}"
      alt="Logo PO Nafira Trans"
      class="{{ $size === 'md' ? 'h-8 sm:h-10' : 'h-6 sm:h-8' }} w-auto object-contain rounded-lg"
    >
  </span>
  <span class="w-px {{ $size === 'md' ? 'h-8 sm:h-9' : 'h-6 sm:h-7' }} bg-gradient-to-b from-transparent via-brand-orange/65 to-transparent shrink-0" aria-hidden="true"></span>
  <span class="flex flex-col leading-none min-w-0">
    <span class="font-brand font-extrabold italic uppercase tracking-[0.04em] {{ $size === 'md' ? 'text-[18px] sm:text-[23px]' : 'text-[15px] sm:text-[19px]' }} flex items-baseline gap-1">
      <span class="text-pure-white">{{ $titleFirst }}</span>
      <span class="bg-gradient-to-r from-brand-orange via-sky-200 to-brand-orange bg-clip-text text-transparent">{{ $titleSecond }}</span>
    </span>
    <span class="font-nav font-medium {{ $size === 'md' ? 'text-[9px] sm:text-[10px]' : 'text-[8.5px] sm:text-[9.5px]' }} text-dark-on-surface-variant/85 tracking-[0.13em] sm:tracking-[0.22em] uppercase mt-1 whitespace-nowrap truncate">
      {{ $subtitle }}
    </span>
  </span>
</span>
