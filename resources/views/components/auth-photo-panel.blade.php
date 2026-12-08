@props([
  'headline' => 'Perjalanan Nyaman Bersama Armada Terbaik',
  'subheadline' => 'Indramayu & Seluruh Jawa–Bali',
  'description' => 'Pantau jadwal keberangkatan, kelola pembayaran Midtrans, dan unduh E-Invoice resmi dalam satu akun.',
  'minHeight' => 'lg:min-h-[600px]',
])

<section class="lg:col-span-6 relative rounded-xl overflow-hidden min-h-[320px] {{ $minHeight }} flex flex-col justify-between p-6 md:p-8 bg-charcoal-elevated">
  <img
    src="https://lh3.googleusercontent.com/aida/ALJJyrCwAAITYyVJ-32oi74xYVHkc3l2zDOS6xX5vw0aSABFlwWdXF6E_EcX8ylKKd4jutWuaM3rmL9Sh4XqjPvz1nncw3d8_uFeP-wBKZ1uxiDa1nIPM02gUEdzLVcsvOAB-nsjK8f2IA1Fge0VRqpld-tmOCx8PnSaDi6q9IXXRtTdwV4yLo9KE_pGjx0_BrdqYt8kVJ8X6miNWc7yG7y3_Wti7DMEz3jU7FBIZKXC3X00_2nSZN6xF-jEOjhl"
    alt="Armada Bus Pariwisata VIP Nafira Trans"
    data-fallback="true"
    class="w-full h-full object-cover absolute inset-0 z-0"
  >
  <div class="absolute inset-0 z-0" style="background: linear-gradient(180deg, rgba(20,18,16,0.22) 0%, rgba(20,18,16,0.60) 54%, rgba(20,18,16,0.95) 100%);"></div>

  <div class="relative z-10 flex items-center justify-between">
    <span class="inline-flex items-center gap-gutter-sm px-4 py-2 rounded-full bg-charcoal/85 border border-pure-white/15 text-pure-white">
      <span class="material-symbols-outlined text-brand-orange text-title-md" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified_user</span>
      <span class="font-label text-label-sm">Pemesanan Bus Pariwisata 24/7</span>
    </span>
  </div>

  <div class="relative z-10 flex flex-col gap-gutter-sm max-w-md">
    <span class="font-label text-label-sm text-dark-primary uppercase tracking-wider">{{ $subheadline }}</span>
    <h2 class="font-headline text-headline-md text-pure-white text-balance">{{ $headline }}</h2>
    <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">{{ $description }}</p>
  </div>
</section>
