@props([
  'headline' => 'Perjalanan Nyaman Bersama Armada Terbaik',
  'subheadline' => 'Indramayu & Seluruh Jawa–Bali',
  'description' => 'Pantau jadwal keberangkatan, kelola pembayaran Midtrans, dan unduh E-Invoice resmi dalam satu akun.',
  'minHeight' => 'lg:min-h-[600px]',
])

<section class="lg:col-span-6 relative rounded-2xl overflow-hidden min-h-[300px] {{ $minHeight }} flex flex-col justify-between p-6 md:p-8 bg-ocean-deep">
  <img
    src="https://lh3.googleusercontent.com/aida/ALJJyrDIvRwkYNK-mrIEZbIhO1XFJRccRahug5Teq3LaVx-ojTR87G-L3jikHvSbfiwWNSz1ZCWPVb2zCDHuhRSIXa4kgIJHKSzWMlNEGsEq1XJsG9T2JkGj2D8zJV4T3ND-tqOHRQZM39P5jJVhalwNpbr-0LptQCHCjJEWXvrXWs--WawoTYzbFRLuVf8o3rzKQMrr7qIr-U5HwR2boady3Vk90mDaCxaGPDo6KMIHO21L5uKB-0tKKVQxMlkD"
    alt="Armada Bus Pariwisata VIP Nafira Trans"
    data-fallback="true"
    class="w-full h-full object-cover absolute inset-0 z-0"
  >
  <div class="absolute inset-0 z-0" style="background: linear-gradient(180deg, rgba(15,42,56,0.28) 0%, rgba(25,71,95,0.68) 54%, rgba(15,42,56,0.96) 100%);"></div>

  <div class="relative z-10 flex items-center justify-between">
    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-ocean-deep/75 backdrop-blur-md border border-brand-orange/35 text-pure-white shadow-ocean-sm">
      <span class="material-symbols-outlined text-brand-orange text-title-md" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified_user</span>
      <span class="font-label text-label-sm">Pemesanan Bus Pariwisata 24/7</span>
    </span>
  </div>

  <div class="relative z-10 flex flex-col gap-3 max-w-md">
    <span class="font-label text-label-sm text-brand-orange uppercase tracking-widest">{{ $subheadline }}</span>
    <h2 class="font-headline text-[26px] leading-[34px] text-pure-white text-balance">{{ $headline }}</h2>
    <p class="font-body text-body-md text-dark-on-surface-variant/95 text-pretty leading-relaxed">{{ $description }}</p>

    <div class="pt-2 flex flex-wrap gap-2">
      <span class="px-3 py-1 rounded-full bg-pure-white/10 backdrop-blur-md border border-pure-white/15 font-label text-[11px] text-pure-white">6 Unit Resmi</span>
      <span class="px-3 py-1 rounded-full bg-pure-white/10 backdrop-blur-md border border-pure-white/15 font-label text-[11px] text-pure-white">Anti Double-Book</span>
      <span class="px-3 py-1 rounded-full bg-pure-white/10 backdrop-blur-md border border-pure-white/15 font-label text-[11px] text-pure-white">Midtrans &amp; E-Invoice</span>
    </div>
  </div>
</section>
