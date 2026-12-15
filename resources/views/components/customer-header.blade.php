@props(['active' => 'beranda'])

<header class="bg-charcoal text-pure-white sticky top-0 z-30 shadow-md">
  <div class="max-w-7xl mx-auto px-page-margin py-4 flex flex-col md:flex-row items-center justify-between gap-gutter-md">
    <a href="{{ route('home') }}">
      <x-brand-badge subtitle="BUS PARIWISATA INDRAMAYU" size="sm" />
    </a>

    <nav aria-label="Navigasi Pelanggan" class="bg-brand-orange rounded-full px-3 py-1.5 flex flex-wrap items-center justify-center gap-gutter-xs">
      <a href="{{ route('home') }}" class="font-label text-label-sm px-3.5 py-2 rounded-full transition-colors duration-state-change {{ $active === 'beranda' ? 'text-pure-white bg-charcoal' : 'text-charcoal hover:bg-pure-white/25' }}">Beranda</a>
      <a href="{{ route('armada.index') }}" class="font-label text-label-sm px-3.5 py-2 rounded-full transition-colors duration-state-change {{ $active === 'armada' ? 'text-pure-white bg-charcoal' : 'text-charcoal hover:bg-pure-white/25' }}">Armada</a>
      <a href="{{ route('kalender.index') }}" class="font-label text-label-sm px-3.5 py-2 rounded-full transition-colors duration-state-change {{ $active === 'kalender' ? 'text-pure-white bg-charcoal' : 'text-charcoal hover:bg-pure-white/25' }}">Kalender</a>

      @auth
        @if (Auth::user()->role === \App\Models\User::ROLE_PELANGGAN)
          <a href="{{ route('pelanggan.pemesanan.index') }}" class="font-label text-label-sm px-3.5 py-2 rounded-full transition-colors duration-state-change {{ $active === 'riwayat' ? 'text-pure-white bg-charcoal' : 'text-charcoal hover:bg-pure-white/25' }}">Riwayat</a>
          <a href="{{ route('pelanggan.dashboard') }}" class="font-label text-label-sm px-3.5 py-2 rounded-full transition-colors duration-state-change {{ $active === 'dashboard' ? 'text-pure-white bg-charcoal' : 'text-charcoal hover:bg-pure-white/25' }}">Portal</a>
          <a href="{{ route('pelanggan.pemesanan.create') }}" class="inline-flex items-center px-4 py-2 rounded-full font-label text-label-sm uppercase {{ $active === 'pesan' ? 'bg-charcoal text-pure-white' : 'bg-pure-white text-charcoal-text hover:bg-soft-gray' }}">Pesan Sekarang</a>

          <div class="relative ml-1 shrink-0">
            <button id="customer-account-pill" type="button" aria-expanded="false" aria-haspopup="menu" aria-controls="customer-account-dropdown" class="inline-flex items-center gap-gutter-xs bg-pure-white text-charcoal-text hover:bg-soft-gray pl-1.5 pr-3 py-1 rounded-full shadow-md transition-colors duration-state-change">
              <span class="w-7 h-7 rounded-full bg-charcoal text-pure-white flex items-center justify-center font-label text-label-sm shrink-0">{{ Auth::user()->initials() }}</span>
              <span class="font-label text-label-sm">{{ Str::limit(Auth::user()->name, 16) }}</span>
              <span class="material-symbols-outlined text-title-md text-charcoal-text" aria-hidden="true">expand_more</span>
            </button>

            <div id="customer-account-dropdown" role="menu" aria-label="Menu Akun Pelanggan" class="hidden absolute right-0 top-full mt-3 w-64 bg-pure-white text-charcoal-text rounded-2xl border border-light-outline-variant shadow-2xl py-2 z-50">
              <div class="px-4 py-2.5 border-b border-light-outline-variant">
                <p class="font-label text-label-lg text-charcoal-text">{{ Auth::user()->name }}</p>
                <p class="font-body text-body-md text-muted-slate truncate">{{ Auth::user()->email }}</p>
              </div>
              <div class="py-1.5 px-2 flex flex-col gap-0.5">
                <a href="{{ route('pelanggan.profil') }}" role="menuitem" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl {{ $active === 'profil' ? 'bg-soft-gray text-light-primary' : 'text-charcoal-text hover:bg-soft-gray' }} font-label text-label-sm">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
                  <span>Profil Saya</span>
                </a>
                <a href="{{ route('pelanggan.pemesanan.index') }}" role="menuitem" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl text-charcoal-text hover:bg-soft-gray font-label text-label-sm">
                  <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">receipt_long</span>
                  <span>Riwayat Pemesanan</span>
                </a>
                <a href="{{ route('pelanggan.dashboard') }}" role="menuitem" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl text-charcoal-text hover:bg-soft-gray font-label text-label-sm">
                  <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">dashboard</span>
                  <span>Portal Pelanggan</span>
                </a>
                <a href="{{ route('kalender.index') }}" role="menuitem" class="flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl text-charcoal-text hover:bg-soft-gray font-label text-label-sm">
                  <span class="material-symbols-outlined text-title-md text-muted-slate" aria-hidden="true">calendar_month</span>
                  <span>Kalender Ketersediaan</span>
                </a>
              </div>
              <div class="mt-1 pt-1.5 px-2 border-t border-light-outline-variant">
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" role="menuitem" class="w-full text-left flex items-center gap-gutter-sm px-3 py-2.5 rounded-xl text-light-error hover:bg-soft-gray font-label text-label-sm">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        @else
          <a href="{{ route(Auth::user()->dashboardRouteName()) }}" class="inline-flex items-center gap-gutter-xs bg-charcoal text-pure-white px-4 py-2 rounded-full ml-1 font-label text-label-sm uppercase">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">shield_person</span>
            <span>Dashboard {{ Auth::user()->role }}</span>
          </a>
        @endif
      @else
        <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs bg-charcoal text-pure-white border border-pure-white/40 hover:bg-charcoal-elevated px-4 py-2 rounded-full ml-1 transition-colors duration-state-change shrink-0">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
          <span class="font-label text-label-sm uppercase">Masuk</span>
        </a>
        <a href="{{ route('register') }}" class="inline-flex items-center bg-pure-white text-charcoal-text hover:bg-soft-gray px-4 py-2 rounded-full ml-1 font-label text-label-sm uppercase">
          Daftar
        </a>
      @endauth
    </nav>
  </div>
</header>

@auth
  @push('scripts')
    <script>
      (function () {
        var btn = document.getElementById('customer-account-pill');
        var menu = document.getElementById('customer-account-dropdown');
        if (!btn || !menu) return;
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
      })();
    </script>
  @endpush
@endauth
