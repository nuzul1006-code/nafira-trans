<footer id="kontak" class="relative bg-ocean-deep text-pure-white pt-16 pb-8 mt-auto overflow-hidden">
  <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-ocean-navy via-brand-orange to-light-primary" aria-hidden="true"></div>

  <div class="max-w-7xl mx-auto px-page-margin">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-xl pb-12 border-b border-pure-white/10">

      <!-- Left Column: Brand Summary & White Logo Badge -->
      <div class="flex flex-col items-start gap-gutter-md">
        <x-brand-badge subtitle="SEJAK {{ config('nafira.founded_year') }} • INDRAMAYU" size="sm" />
        <p class="font-body text-body-md text-dark-on-surface-variant max-w-xs text-pretty leading-relaxed">
          {{ config('nafira.address') }}.
        </p>
        <div class="flex flex-col gap-1.5">
          <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 font-mono text-body-md text-brand-orange hover:text-pure-white transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">call</span>
            <span>WhatsApp: {{ config('nafira.whatsapp_display') }}</span>
          </a>
          <a href="mailto:{{ config('nafira.email') }}" class="inline-flex items-center gap-2 font-mono text-body-md text-dark-on-surface-variant hover:text-brand-orange transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">mail</span>
            <span>{{ config('nafira.email') }}</span>
          </a>
        </div>
      </div>

      <!-- Center Column: Quick Links -->
      <div class="flex flex-col gap-gutter-md">
        <h3 class="font-title text-title-md text-brand-orange tracking-wide">Navigasi Cepat</h3>
        <ul class="flex flex-col gap-2.5">
          <li><a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-body text-body-md text-dark-on-surface-variant hover:text-pure-white hover:translate-x-1 transition-all duration-state-change">Beranda</a></li>
          <li><a href="{{ route('armada.index') }}" class="inline-flex items-center gap-1.5 font-body text-body-md text-dark-on-surface-variant hover:text-pure-white hover:translate-x-1 transition-all duration-state-change">Katalog Armada ({{ config('nafira.fleet_count') }} Unit)</a></li>
          <li><a href="{{ route('kalender.index') }}" class="inline-flex items-center gap-1.5 font-body text-body-md text-dark-on-surface-variant hover:text-pure-white hover:translate-x-1 transition-all duration-state-change">Kalender Ketersediaan</a></li>
          <li><a href="{{ route('home') }}#tentang-kami" class="inline-flex items-center gap-1.5 font-body text-body-md text-dark-on-surface-variant hover:text-pure-white hover:translate-x-1 transition-all duration-state-change">Tentang Nafira Trans</a></li>
          @guest
            <li><a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-body text-body-md text-dark-on-surface-variant hover:text-pure-white hover:translate-x-1 transition-all duration-state-change">Masuk Pelanggan</a></li>
            <li><a href="{{ route('staff.login') }}" class="inline-flex items-center gap-1.5 font-body text-body-md text-dark-on-surface-variant hover:text-pure-white hover:translate-x-1 transition-all duration-state-change">Portal Staf / Admin</a></li>
          @endguest
        </ul>
      </div>

      <!-- Right Column: Operational Info -->
      <div class="flex flex-col gap-gutter-md">
        <h3 class="font-title text-title-md text-brand-orange tracking-wide">Layanan &amp; Akses</h3>
        <p class="font-body text-body-md text-dark-on-surface-variant text-pretty leading-relaxed">
          Pemesanan online 24/7 untuk wisata keluarga, study tour sekolah/kampus, gathering instansi, serta rute Jawa &amp; Bali.
        </p>
        <div class="flex flex-wrap gap-2.5 pt-1">
          <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-pure-white/10 border border-pure-white/20 text-pure-white hover:bg-brand-orange hover:border-brand-orange hover:text-charcoal-text transition-all duration-state-change active:scale-[0.98] font-label text-label-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
            <span>Portal Pelanggan</span>
          </a>
          <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-whatsapp text-pure-white hover:bg-emerald-text transition-all duration-state-change active:scale-[0.98] font-label text-label-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
            <span>Chat WhatsApp</span>
          </a>
        </div>
      </div>

    </div>

    <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-dark-on-surface-variant/85">
      <p class="font-body text-body-md">© {{ date('Y') }} {{ config('nafira.brand') }}. Seluruh hak cipta dilindungi.</p>
      <p class="font-body text-body-md">Sistem Informasi Pemesanan &amp; Penjadwalan Bus Pariwisata</p>
    </div>
  </div>
</footer>
