@props([
  'headline' => 'Perjalanan Nyaman Bersama Armada Terbaik',
  'subheadline' => 'Indramayu & Seluruh Jawa–Bali',
  'description' => 'Pantau jadwal keberangkatan, kelola pembayaran Midtrans, dan unduh E-Invoice resmi dalam satu akun.',
  'minHeight' => 'lg:min-h-[600px]',
])

<section class="lg:col-span-6 relative rounded-xl overflow-hidden min-h-[320px] {{ $minHeight }} flex flex-col justify-between p-6 md:p-8 bg-charcoal-elevated">
  <img
    src="https://lh3.googleusercontent.com/aida/ALJJyrDIvRwkYNK-mrIEZbIhO1XFJRccRahug5Teq3LaVx-ojTR87G-L3jikHvSbfiwWNSz1ZCWPVb2zCDHuhRSIXa4kgIJHKSzWMlNEGsEq1XJsG9T2JkGj2D8zJV4T3ND-tqOHRQZM39P5jJVhalwNpbr-0LptQCHCjJEWXvrXWs--WawoTYzbFRLuVf8o3rzKQMrr7qIr-U5HwR2boady3Vk90mDaCxaGPDo6KMIHO21L5uKB-0tKKVQxMlkD"
    alt="Armada Bus Pariwisata VIP Nafira Trans"
    data-fallback="true"
    class="w-full h-full object-cover absolute inset-0 z-0"
  >
  <div class="absolute inset-0 z-0" style="background: linear-gradient(180deg, rgba(25,71,95,0.20) 0%, rgba(25,71,95,0.68) 52%, rgba(25,71,95,0.96) 100%);"></div>

  <div class="relative z-10 flex items-center justify-between">
    <span class="inline-flex items-center gap-gutter-sm px-4 py-2 rounded-full bg-charcoal/85 border border-pure-white/15 text-pure-white">
      <span class="material-symbols-outlined text-brand-orange text-title-md" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified_user</span>
      <span class="font-label text-label-sm">Pemesanan Bus Pariwisata 24/7</span>
    </span>
  </div>

  <div class="relative z-10 flex flex-col gap-gutter-sm max-w-md">
    <span class="font-label text-label-sm text-dark-on-surface-variant uppercase tracking-wider">{{ $subheadline }}</span>
    <h2 class="font-headline text-headline-md text-pure-white text-balance">{{ $headline }}</h2>
    <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">{{ $description }}</p>
  </div>
</section>
