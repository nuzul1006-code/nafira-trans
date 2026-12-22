@props(['active' => 'beranda'])

<header data-glass-nav class="glass-nav bg-charcoal/95 backdrop-blur-xl text-pure-white sticky top-0 z-40 border-b border-pure-white/10">
  <div class="max-w-7xl mx-auto px-page-margin py-3.5 flex items-center justify-between gap-4">
    <a href="{{ route('home') }}" class="shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange rounded-full">
      <x-brand-badge subtitle="BUS PARIWISATA INDRAMAYU" size="sm" />
    </a>

    <!-- Desktop Navigation -->
    <nav aria-label="Navigasi Pelanggan" class="hidden lg:flex items-center gap-1.5 bg-pure-white/10 border border-pure-white/15 backdrop-blur-md rounded-full p-1.5">
      <a href="{{ route('home') }}" class="font-label text-label-sm px-4 py-2 rounded-full transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'beranda' ? 'bg-brand-orange text-charcoal-text shadow-sky-glow' : 'text-dark-on-surface-variant hover:text-pure-white hover:bg-pure-white/10' }}">Beranda</a>
      <a href="{{ route('armada.index') }}" class="font-label text-label-sm px-4 py-2 rounded-full transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'armada' ? 'bg-brand-orange text-charcoal-text shadow-sky-glow' : 'text-dark-on-surface-variant hover:text-pure-white hover:bg-pure-white/10' }}">Armada</a>
      <a href="{{ route('kalender.index') }}" class="font-label text-label-sm px-4 py-2 rounded-full transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'kalender' ? 'bg-brand-orange text-charcoal-text shadow-sky-glow' : 'text-dark-on-surface-variant hover:text-pure-white hover:bg-pure-white/10' }}">Kalender</a>

      @auth
        @if (Auth::user()->role === \App\Models\User::ROLE_PELANGGAN)
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="font-label text-label-sm px-4 py-2 rounded-full transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'riwayat' ? 'bg-brand-orange text-charcoal-text shadow-sky-glow' : 'text-dark-on-surface-variant hover:text-pure-white hover:bg-pure-white/10' }}">Riwayat</a>
          <a href="{{ route('pelanggan.darurat.index') }}" class="font-label text-label-sm px-4 py-2 rounded-full transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'darurat' ? 'bg-brand-orange text-charcoal-text shadow-sky-glow' : 'text-dark-on-surface-variant hover:text-pure-white hover:bg-pure-white/10' }}">Darurat &amp; GPS</a>
          <a href="{{ route('pelanggan.dashboard') }}" class="font-label text-label-sm px-4 py-2 rounded-full transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'dashboard' ? 'bg-brand-orange text-charcoal-text shadow-sky-glow' : 'text-dark-on-surface-variant hover:text-pure-white hover:bg-pure-white/10' }}">Portal</a>
        @endif
      @endauth
    </nav>

    <!-- Desktop Right Actions -->
    <div class="hidden lg:flex items-center gap-2.5 shrink-0">
      @auth
        @if (Auth::user()->role === \App\Models\User::ROLE_PELANGGAN)
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full font-label text-label-sm transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'pesan' ? 'bg-brand-orange text-charcoal-text shadow-sky-glow' : 'bg-pure-white text-charcoal-text hover:bg-ice-tint shadow-ocean-sm' }}">
            <span>Pesan Sekarang</span>
          </a>

          <div class="relative shrink-0">
            <button id="customer-account-pill" type="button" aria-expanded="false" aria-haspopup="menu" aria-controls="customer-account-dropdown" class="inline-flex items-center gap-2 bg-pure-white/10 hover:bg-pure-white/20 border border-pure-white/20 text-pure-white pl-1.5 pr-3 py-1.5 rounded-full transition-all duration-state-change cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
              <span class="w-7 h-7 rounded-full bg-brand-orange text-charcoal-text flex items-center justify-center font-label text-label-sm shrink-0">{{ Auth::user()->initials() }}</span>
              <span class="font-label text-label-sm">{{ Str::limit(Auth::user()->name, 16) }}</span>
              <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">expand_more</span>
            </button>

            <div id="customer-account-dropdown" role="menu" aria-label="Menu Akun Pelanggan" class="hidden absolute right-0 top-full mt-3 w-64 bg-pure-white text-charcoal-text rounded-2xl border border-light-outline-variant shadow-ocean-lg py-2 z-50">
              <div class="px-4 py-2.5 border-b border-light-outline-variant">
                <p class="font-label text-label-lg text-charcoal-text">{{ Auth::user()->name }}</p>
                <p class="font-body text-body-md text-muted-slate truncate">{{ Auth::user()->email }}</p>
              </div>
              <div class="py-1.5 px-2 flex flex-col gap-0.5">
                <a href="{{ route('pelanggan.profil') }}" role="menuitem" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl {{ $active === 'profil' ? 'bg-ice-tint text-light-primary' : 'text-charcoal-text hover:bg-soft-gray' }} font-label text-label-sm transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
                  <span>Profil Saya</span>
                </a>
                <a href="{{ route('pelanggan.pemesanan.index') }}" role="menuitem" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl text-charcoal-text hover:bg-soft-gray font-label text-label-sm transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">receipt_long</span>
                  <span>Riwayat Pemesanan</span>
                </a>
                <a href="{{ route('pelanggan.dashboard') }}" role="menuitem" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl text-charcoal-text hover:bg-soft-gray font-label text-label-sm transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">dashboard</span>
                  <span>Portal Pelanggan</span>
                </a>
                <a href="{{ route('kalender.index') }}" role="menuitem" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl text-charcoal-text hover:bg-soft-gray font-label text-label-sm transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">calendar_month</span>
                  <span>Kalender Ketersediaan</span>
                </a>
              </div>
              <div class="mt-1 pt-1.5 px-2 border-t border-light-outline-variant">
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" role="menuitem" class="w-full text-left flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl text-light-error hover:bg-soft-gray font-label text-label-sm transition-colors duration-state-change cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        @else
          <a href="{{ route(Auth::user()->dashboardRouteName()) }}" class="inline-flex items-center gap-gutter-xs bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text px-4 py-2.5 rounded-full font-label text-label-sm shadow-sky-glow transition-all duration-state-change active:scale-[0.98]">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">shield_person</span>
            <span>Dashboard {{ Auth::user()->role }}</span>
          </a>
        @endif
      @else
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-pure-white hover:text-brand-orange border border-pure-white/25 hover:border-brand-orange/60 px-4 py-2.5 rounded-full transition-all duration-state-change font-label text-label-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
          <span>Masuk</span>
        </a>
        <a href="{{ route('pelanggan.pemesanan.create') }}" class="group inline-flex items-center gap-1.5 bg-brand-orange hover:bg-brand-orange-hover text-charcoal-text px-5 py-2.5 rounded-full shadow-sky-glow font-label text-label-sm transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white">
          <span>Pesan Sekarang</span>
          <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
        </a>
      @endauth
    </div>

    <!-- Mobile Menu Toggle -->
    <button
      id="customer-mobile-toggle"
      type="button"
      aria-expanded="false"
      aria-controls="customer-mobile-menu"
      aria-label="Buka menu navigasi"
      class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-full bg-pure-white/10 border border-pure-white/20 text-pure-white hover:bg-pure-white/20 transition-colors duration-state-change cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
    >
      <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
    </button>
  </div>

  <!-- Mobile Navigation Drawer -->
  <div id="customer-mobile-menu" class="hidden lg:hidden border-t border-pure-white/10 bg-ocean-deep/95 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-page-margin py-4 flex flex-col gap-2">
      <a href="{{ route('home') }}" class="px-4 py-3 rounded-xl font-label text-label-lg {{ $active === 'beranda' ? 'bg-brand-orange text-charcoal-text' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white' }}">Beranda</a>
      <a href="{{ route('armada.index') }}" class="px-4 py-3 rounded-xl font-label text-label-lg {{ $active === 'armada' ? 'bg-brand-orange text-charcoal-text' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white' }}">Armada</a>
      <a href="{{ route('kalender.index') }}" class="px-4 py-3 rounded-xl font-label text-label-lg {{ $active === 'kalender' ? 'bg-brand-orange text-charcoal-text' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white' }}">Kalender</a>

      @auth
        @if (Auth::user()->role === \App\Models\User::ROLE_PELANGGAN)
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="px-4 py-3 rounded-xl font-label text-label-lg {{ $active === 'riwayat' ? 'bg-brand-orange text-charcoal-text' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white' }}">Riwayat Pemesanan</a>
          <a href="{{ route('pelanggan.darurat.index') }}" class="px-4 py-3 rounded-xl font-label text-label-lg {{ $active === 'darurat' ? 'bg-brand-orange text-charcoal-text' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white' }}">Darurat &amp; GPS</a>
          <a href="{{ route('pelanggan.dashboard') }}" class="px-4 py-3 rounded-xl font-label text-label-lg {{ $active === 'dashboard' ? 'bg-brand-orange text-charcoal-text' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white' }}">Portal Pelanggan</a>
          <a href="{{ route('pelanggan.profil') }}" class="px-4 py-3 rounded-xl font-label text-label-lg {{ $active === 'profil' ? 'bg-brand-orange text-charcoal-text' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white' }}">Profil Saya</a>
          <div class="pt-2 mt-1 border-t border-pure-white/10 grid grid-cols-2 gap-2">
            <a href="{{ route('pelanggan.pemesanan.create') }}" class="text-center px-4 py-3 rounded-full bg-brand-orange text-charcoal-text font-label text-label-sm">Pesan Sekarang</a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="w-full px-4 py-3 rounded-full border border-pure-white/25 text-pure-white font-label text-label-sm cursor-pointer">Keluar</button>
            </form>
          </div>
        @else
          <a href="{{ route(Auth::user()->dashboardRouteName()) }}" class="mt-1 text-center px-4 py-3 rounded-full bg-brand-orange text-charcoal-text font-label text-label-sm">Dashboard {{ Auth::user()->role }}</a>
        @endif
      @else
        <div class="pt-2 mt-1 border-t border-pure-white/10 grid grid-cols-2 gap-2">
          <a href="{{ route('login') }}" class="text-center px-4 py-3 rounded-full border border-pure-white/25 text-pure-white font-label text-label-sm">Masuk</a>
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="text-center px-4 py-3 rounded-full bg-brand-orange text-charcoal-text font-label text-label-sm">Pesan Sekarang</a>
        </div>
      @endauth
    </div>
  </div>
</header>

@push('scripts')
  <script>
    (function () {
      var mobileToggle = document.getElementById('customer-mobile-toggle');
      var mobileMenu = document.getElementById('customer-mobile-menu');
      if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', function () {
          var isHidden = mobileMenu.classList.toggle('hidden');
          mobileToggle.setAttribute('aria-expanded', String(!isHidden));
        });
      }

      var btn = document.getElementById('customer-account-pill');
      var menu = document.getElementById('customer-account-dropdown');
      if (btn && menu) {
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          var hidden = menu.classList.toggle('hidden');
          btn.setAttribute('aria-expanded', String(!hidden));
        });
        document.addEventListener('click', function (e) {
          if (!menu.classList.contains('hidden') && !menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
          }
        });
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
            btn.focus();
          }
        });
      }
    })();
  </script>
@endpush
