@props(['active' => 'beranda'])

<header data-glass-nav class="nav-dark-minimal text-pure-white sticky top-0 z-40">
  <div class="max-w-7xl mx-auto px-page-margin py-3.5 flex items-center justify-between gap-4">
    <!-- Clean Brand Mark -->
    <a href="{{ route('home') }}" class="shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange rounded-xl">
      <x-brand-badge subtitle="BUS PARIWISATA • INDRAMAYU" size="sm" />
    </a>

    <!-- Minimalist Desktop Navigation -->
    <nav aria-label="Navigasi Pelanggan" class="hidden lg:flex items-center gap-1.5">
      <a href="{{ route('home') }}" class="nav-link-minimal {{ $active === 'beranda' ? 'is-active' : '' }} px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Beranda</a>
      <a href="{{ route('armada.index') }}" class="nav-link-minimal {{ $active === 'armada' ? 'is-active' : '' }} px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Armada</a>
      <a href="{{ route('kalender.index') }}" class="nav-link-minimal {{ $active === 'kalender' ? 'is-active' : '' }} px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Kalender</a>

      @auth
        @if (Auth::user()->role === \App\Models\User::ROLE_PELANGGAN)
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="nav-link-minimal {{ $active === 'riwayat' ? 'is-active' : '' }} px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Riwayat</a>
          <a href="{{ route('pelanggan.darurat.index') }}" class="nav-link-minimal {{ $active === 'darurat' ? 'is-active' : '' }} px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Darurat &amp; GPS</a>
          <a href="{{ route('pelanggan.dashboard') }}" class="nav-link-minimal {{ $active === 'dashboard' ? 'is-active' : '' }} px-3.5 py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">Portal</a>
        @endif
      @endauth
    </nav>

    <!-- Desktop Right Actions -->
    <div class="hidden lg:flex items-center gap-2.5 shrink-0 font-nav">
      @auth
        @if (Auth::user()->role === \App\Models\User::ROLE_PELANGGAN)
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="group inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[13.5px] font-semibold tracking-[0.015em] transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white bg-gradient-to-r from-brand-orange to-brand-orange-hover hover:brightness-105 text-charcoal-text shadow-sky-glow">
            <span>Pesan Sekarang</span>
            <span class="material-symbols-outlined text-[18px] transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
          </a>

          <div class="relative shrink-0">
            <button id="customer-account-pill" type="button" aria-expanded="false" aria-haspopup="menu" aria-controls="customer-account-dropdown" class="group inline-flex items-center gap-2 bg-pure-white/10 hover:bg-pure-white/15 border border-pure-white/20 hover:border-brand-orange/50 text-pure-white pl-1.5 pr-3 py-1.5 rounded-full transition-all duration-state-change cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
              <span class="w-7 h-7 rounded-full bg-gradient-to-br from-brand-orange to-brand-orange-hover text-charcoal-text flex items-center justify-center text-[12px] font-bold shrink-0 shadow-sm">{{ Auth::user()->initials() }}</span>
              <span class="text-[13.5px] font-medium tracking-[0.015em]">{{ Str::limit(Auth::user()->name, 16) }}</span>
              <span id="customer-account-chevron" class="material-symbols-outlined text-title-md text-brand-orange transition-transform duration-200" aria-hidden="true">expand_more</span>
            </button>

            <!-- Floating Bento Dark Ocean Glass Account Dropdown -->
            <div
              id="customer-account-dropdown"
              role="menu"
              aria-label="Menu Akun Pelanggan"
              class="hidden absolute right-0 top-full mt-3 w-72 rounded-3xl border border-brand-orange/30 shadow-ocean-lg p-2.5 z-50 font-nav text-pure-white"
              style="background: linear-gradient(165deg, rgba(20, 56, 76, 0.97) 0%, rgba(10, 32, 45, 0.99) 100%); backdrop-filter: blur(22px); -webkit-backdrop-filter: blur(22px);"
            >
              <!-- Profile Header Card -->
              <div class="rounded-2xl bg-pure-white/[0.07] border border-pure-white/12 p-3.5 mb-2 flex items-center gap-3">
                <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand-orange to-brand-orange-hover text-charcoal-text flex items-center justify-center font-bold text-[15px] shadow-sky-glow shrink-0">
                  {{ Auth::user()->initials() }}
                </span>
                <div class="min-w-0 flex-1 leading-tight">
                  <p class="text-[14px] font-semibold text-pure-white truncate">{{ Auth::user()->name }}</p>
                  <p class="text-[12px] text-dark-on-surface-variant/85 truncate mt-0.5">{{ Auth::user()->email }}</p>
                  <span class="mt-1.5 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-bg/95 text-emerald-text text-[10px] font-semibold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-text" aria-hidden="true"></span>
                    <span>Pelanggan Aktif</span>
                  </span>
                </div>
              </div>

              <!-- Navigation Links -->
              <div class="flex flex-col gap-1">
                <a href="{{ route('pelanggan.profil') }}" role="menuitem" class="group/item flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-2xl transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'profil' ? 'bg-brand-orange/20 border border-brand-orange/35 text-pure-white shadow-[inset_3px_0_0_#58C5FE]' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white border border-transparent' }}">
                  <span class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-pure-white/10 group-hover/item:bg-brand-orange/20 text-brand-orange inline-flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
                    </span>
                    <span class="text-[13.5px] font-medium">Profil Saya</span>
                  </span>
                  <span class="material-symbols-outlined text-[16px] text-pure-white/40 group-hover/item:text-brand-orange group-hover/item:translate-x-0.5 transition-all" aria-hidden="true">chevron_right</span>
                </a>

                <a href="{{ route('pelanggan.pemesanan.index') }}" role="menuitem" class="group/item flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-2xl transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'riwayat' ? 'bg-brand-orange/20 border border-brand-orange/35 text-pure-white shadow-[inset_3px_0_0_#58C5FE]' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white border border-transparent' }}">
                  <span class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-pure-white/10 group-hover/item:bg-brand-orange/20 text-brand-orange inline-flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span>
                    </span>
                    <span class="text-[13.5px] font-medium">Riwayat Pemesanan</span>
                  </span>
                  <span class="material-symbols-outlined text-[16px] text-pure-white/40 group-hover/item:text-brand-orange group-hover/item:translate-x-0.5 transition-all" aria-hidden="true">chevron_right</span>
                </a>

                <a href="{{ route('pelanggan.dashboard') }}" role="menuitem" class="group/item flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-2xl transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'dashboard' ? 'bg-brand-orange/20 border border-brand-orange/35 text-pure-white shadow-[inset_3px_0_0_#58C5FE]' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white border border-transparent' }}">
                  <span class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-pure-white/10 group-hover/item:bg-brand-orange/20 text-brand-orange inline-flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                    </span>
                    <span class="text-[13.5px] font-medium">Portal Pelanggan</span>
                  </span>
                  <span class="material-symbols-outlined text-[16px] text-pure-white/40 group-hover/item:text-brand-orange group-hover/item:translate-x-0.5 transition-all" aria-hidden="true">chevron_right</span>
                </a>

                <a href="{{ route('pelanggan.darurat.index') }}" role="menuitem" class="group/item flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-2xl transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'darurat' ? 'bg-brand-orange/20 border border-brand-orange/35 text-pure-white shadow-[inset_3px_0_0_#58C5FE]' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white border border-transparent' }}">
                  <span class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-pure-white/10 group-hover/item:bg-brand-orange/20 text-brand-orange inline-flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">emergency_share</span>
                    </span>
                    <span class="text-[13.5px] font-medium">Darurat &amp; GPS</span>
                  </span>
                  <span class="material-symbols-outlined text-[16px] text-pure-white/40 group-hover/item:text-brand-orange group-hover/item:translate-x-0.5 transition-all" aria-hidden="true">chevron_right</span>
                </a>

                <a href="{{ route('kalender.index') }}" role="menuitem" class="group/item flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-2xl transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $active === 'kalender' ? 'bg-brand-orange/20 border border-brand-orange/35 text-pure-white shadow-[inset_3px_0_0_#58C5FE]' : 'text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white border border-transparent' }}">
                  <span class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-pure-white/10 group-hover/item:bg-brand-orange/20 text-brand-orange inline-flex items-center justify-center transition-colors">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                    </span>
                    <span class="text-[13.5px] font-medium">Kalender Ketersediaan</span>
                  </span>
                  <span class="material-symbols-outlined text-[16px] text-pure-white/40 group-hover/item:text-brand-orange group-hover/item:translate-x-0.5 transition-all" aria-hidden="true">chevron_right</span>
                </a>
              </div>

              <!-- Styled Logout Action -->
              <div class="mt-2.5 pt-2.5 border-t border-pure-white/12">
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" role="menuitem" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-light-error/20 hover:bg-light-error border border-light-error/35 text-red-200 hover:text-pure-white text-[13px] font-semibold transition-all duration-state-change active:scale-[0.98] cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-error">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                    <span>Keluar dari Akun</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        @else
          <a href="{{ route(Auth::user()->dashboardRouteName()) }}" class="inline-flex items-center gap-gutter-xs bg-gradient-to-r from-brand-orange to-brand-orange-hover hover:brightness-105 text-charcoal-text px-4 py-2 rounded-full text-[13.5px] font-semibold tracking-[0.015em] shadow-sky-glow transition-all duration-state-change active:scale-[0.98]">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">shield_person</span>
            <span>Dashboard {{ Auth::user()->role }}</span>
          </a>
        @endif
      @else
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-pure-white/90 hover:text-brand-orange hover:bg-pure-white/10 px-4 py-2 rounded-full transition-all duration-state-change text-[13.5px] font-medium tracking-[0.015em] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
          <span>Masuk</span>
        </a>
        <a href="{{ route('pelanggan.pemesanan.create') }}" class="group inline-flex items-center gap-1.5 bg-gradient-to-r from-brand-orange to-brand-orange-hover hover:brightness-105 text-charcoal-text px-5 py-2.5 rounded-full shadow-sky-glow text-[13.5px] font-semibold tracking-[0.015em] transition-all duration-state-change active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white">
          <span>Pesan Sekarang</span>
          <span class="material-symbols-outlined text-[18px] transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
        </a>
      @endauth
    </div>

    <!-- Mobile Menu Toggle (44x44 touch target) -->
    <button
      id="customer-mobile-toggle"
      type="button"
      aria-expanded="false"
      aria-controls="customer-mobile-menu"
      aria-label="Buka menu navigasi"
      class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-full bg-pure-white/10 border border-pure-white/20 text-pure-white hover:bg-pure-white/20 transition-colors duration-state-change cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange shrink-0"
    >
      <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
    </button>
  </div>

  <!-- Mobile Navigation Drawer -->
  <div id="customer-mobile-menu" class="hidden lg:hidden border-t border-pure-white/10 bg-ocean-deep/98 backdrop-blur-xl max-h-[calc(100vh-72px)] overflow-y-auto">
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
      var chevron = document.getElementById('customer-account-chevron');
      if (btn && menu) {
        function syncMenu(isOpen) {
          menu.classList.toggle('hidden', !isOpen);
          btn.setAttribute('aria-expanded', String(isOpen));
          if (chevron) chevron.classList.toggle('rotate-180', isOpen);
        }
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          syncMenu(menu.classList.contains('hidden'));
        });
        document.addEventListener('click', function (e) {
          if (!menu.classList.contains('hidden') && !menu.contains(e.target) && !btn.contains(e.target)) {
            syncMenu(false);
          }
        });
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
            syncMenu(false);
            btn.focus();
          }
        });
      }
    })();
  </script>
@endpush
