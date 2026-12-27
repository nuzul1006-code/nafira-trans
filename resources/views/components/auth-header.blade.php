<header class="flex items-center justify-between gap-2 sm:gap-4 font-nav">
  <a href="{{ route('home') }}" class="group inline-flex items-center gap-1.5 sm:gap-2 text-pure-white/90 hover:text-brand-orange hover:bg-pure-white/10 px-3 sm:px-3.5 py-2.5 rounded-full transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange shrink-0">
    <span class="material-symbols-outlined text-[18px] text-brand-orange group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
    <span class="text-[13px] sm:text-[13.5px] font-medium tracking-[0.015em]"><span class="hidden sm:inline">Kembali ke </span>Beranda</span>
  </a>
  <a href="{{ route('home') }}" class="shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange rounded-xl">
    <x-brand-badge subtitle="BUS PARIWISATA" size="sm" />
  </a>
</header>
