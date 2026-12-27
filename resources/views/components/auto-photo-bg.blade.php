@props([
  'interval' => 5500,
  'variant' => 'banner',
])

@php
  $slides = [
    [
      'src' => asset('images/hero/buspariwisata.webp'),
      'alt' => 'Bus Pariwisata Jetbus 5 PO Nafira Trans',
    ],
    [
      'src' => asset('images/hero/bigbus.webp'),
      'alt' => 'Big Bus High Deck 3+ PO Nafira Trans',
    ],
    [
      'src' => asset('images/hero/mediumbus.png'),
      'alt' => 'Medium Bus Pariwisata PO Nafira Trans',
    ],
  ];
@endphp

<div class="absolute inset-0 z-0 overflow-hidden pointer-events-none" aria-hidden="true">
  <div
    data-auto-photo-slider
    data-interval="{{ (int) $interval }}"
    class="flex h-full w-[300%] transition-transform duration-700 ease-out will-change-transform"
    style="transform: translateX(0%);"
  >
    @foreach ($slides as $slide)
      <div class="relative w-1/3 h-full shrink-0">
        <img
          src="{{ $slide['src'] }}"
          alt="{{ $slide['alt'] }}"
          class="w-full h-full object-cover object-center"
          loading="{{ $loop->first ? 'eager' : 'lazy' }}"
        >
      </div>
    @endforeach
  </div>

  @if ($variant === 'card')
    <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(15, 42, 56, 0.24) 0%, rgba(25, 71, 95, 0.62) 52%, rgba(15, 42, 56, 0.96) 100%);"></div>
  @else
    <div class="absolute inset-0 bg-gradient-to-r from-ocean-deep/95 via-charcoal/82 to-ocean-deep/45"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-ocean-deep/92 via-transparent to-ocean-deep/55"></div>
    <div class="absolute inset-0 hero-grid-pattern opacity-35"></div>
  @endif
</div>
