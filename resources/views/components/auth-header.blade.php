<header class="flex items-center justify-between gap-4">
  <a href="{{ route('home') }}" class="group inline-flex items-center gap-2 pl-2 pr-4 py-1.5 rounded-full bg-pure-white/10 hover:bg-pure-white/20 backdrop-blur-md border border-pure-white/20 text-pure-white shadow-ocean-sm transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
    <span class="w-7 h-7 rounded-full bg-pure-white/15 group-hover:bg-brand-orange text-brand-orange group-hover:text-charcoal-text flex items-center justify-center transition-colors duration-state-change">
      <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
    </span>
    <span class="font-label text-label-sm">Kembali ke Beranda</span>
  </a>
  <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 bg-pure-white px-4 py-1.5 rounded-full shadow-ocean-sm hover:shadow-ocean-md transition-shadow duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
    <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-8 h-8 object-contain rounded-full">
    <span class="font-headline text-title-md text-charcoal-text tracking-tight">Nafira Trans</span>
  </a>
</header>
