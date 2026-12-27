@props([
  'headline' => 'Perjalanan Nyaman Bersama Armada Terbaik',
  'subheadline' => 'Indramayu & Seluruh Jawa–Bali',
  'description' => 'Pantau jadwal keberangkatan, kelola pembayaran Midtrans, dan unduh E-Invoice resmi dalam satu akun.',
  'minHeight' => 'lg:min-h-[600px]',
])

<section class="lg:col-span-6 relative rounded-2xl overflow-hidden min-h-[190px] sm:min-h-[250px] {{ $minHeight }} flex flex-col justify-between p-5 sm:p-6 md:p-8 bg-ocean-deep">
  <x-auto-photo-bg :interval="5000" variant="card" />

  <div class="relative z-10 flex items-center justify-between">
    <span class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full bg-ocean-deep/75 backdrop-blur-md border border-brand-orange/35 text-pure-white shadow-ocean-sm">
      <span class="material-symbols-outlined text-brand-orange text-[18px] sm:text-title-md" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified_user</span>
      <span class="font-label text-[11px] sm:text-label-sm">Pemesanan Bus Pariwisata 24/7</span>
    </span>
  </div>

  <div class="relative z-10 flex flex-col gap-2 sm:gap-3 max-w-md pt-4 sm:pt-0">
    <span class="font-label text-[11px] sm:text-label-sm text-brand-orange uppercase tracking-widest">{{ $subheadline }}</span>
    <h2 class="font-headline text-[20px] leading-[26px] sm:text-[26px] sm:leading-[34px] text-pure-white text-balance">{{ $headline }}</h2>
    <p class="hidden sm:block font-body text-body-md text-dark-on-surface-variant/95 text-pretty leading-relaxed">{{ $description }}</p>

    <div class="pt-1 sm:pt-2 flex flex-wrap gap-1.5 sm:gap-2">
      <span class="px-2.5 sm:px-3 py-1 rounded-full bg-pure-white/10 backdrop-blur-md border border-pure-white/15 font-label text-[10.5px] sm:text-[11px] text-pure-white">6 Unit Resmi</span>
      <span class="px-2.5 sm:px-3 py-1 rounded-full bg-pure-white/10 backdrop-blur-md border border-pure-white/15 font-label text-[10.5px] sm:text-[11px] text-pure-white">Anti Double-Book</span>
      <span class="px-2.5 sm:px-3 py-1 rounded-full bg-pure-white/10 backdrop-blur-md border border-pure-white/15 font-label text-[10.5px] sm:text-[11px] text-pure-white">Midtrans &amp; E-Invoice</span>
    </div>
  </div>
</section>
