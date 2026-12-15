<header class="flex items-center justify-between gap-gutter-md">
  <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 pl-2 pr-4 py-1.5 rounded-full bg-black hover:bg-neutral-800 border border-pure-white/20 text-pure-white shadow-sm hover:shadow-md transition-all duration-state-change group">
    <span class="w-7 h-7 rounded-full bg-pure-white/15 group-hover:bg-pure-white/25 text-pure-white flex items-center justify-center transition-colors duration-state-change">
      <span class="material-symbols-outlined text-title-md group-hover:-translate-x-0.5 transition-transform duration-state-change" aria-hidden="true">arrow_back</span>
    </span>
    <span class="font-label text-label-sm">Kembali ke Beranda</span>
  </a>
  <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm bg-pure-white px-3.5 py-1.5 rounded-full shadow-sm">
    <img src="{{ asset('logo-nafira-trans.png') }}" alt="Logo Nafira Trans" class="w-8 h-8 object-contain rounded-full">
    <span class="font-headline text-title-md text-charcoal-text tracking-tight">Nafira Trans</span>
  </a>
</header>
