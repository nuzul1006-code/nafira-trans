<footer id="kontak" class="bg-charcoal text-pure-white pt-16 pb-8 mt-auto">
  <div class="max-w-7xl mx-auto px-page-margin">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-xl pb-12 border-b border-dark-outline-variant">

      <!-- Left Column: Brand Summary & White Logo Badge -->
      <div class="flex flex-col items-start gap-gutter-md">
        <x-brand-badge subtitle="SEJAK {{ config('nafira.founded_year') }} • INDRAMAYU" size="sm" />
        <p class="font-body text-body-md text-dark-on-surface-variant max-w-xs text-pretty">
          {{ config('nafira.address') }}.
        </p>
        <p class="font-mono text-body-md text-dark-primary">
          WhatsApp: {{ config('nafira.whatsapp_display') }}
        </p>
      </div>

      <!-- Center Column: Quick Links -->
      <div class="flex flex-col gap-gutter-md">
        <h3 class="font-title text-title-md text-brand-orange">Navigasi Cepat</h3>
        <ul class="flex flex-col gap-gutter-sm">
          <li><a href="{{ route('home') }}" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Beranda</a></li>
          <li><a href="{{ route('armada.index') }}" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Katalog Armada ({{ config('nafira.fleet_count') }} Unit)</a></li>
          <li><a href="{{ route('kalender.index') }}" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Kalender Ketersediaan</a></li>
          <li><a href="{{ route('home') }}#tentang-kami" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Tentang Nafira Trans</a></li>
          @guest
            <li><a href="{{ route('login') }}" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Masuk Pelanggan</a></li>
            <li><a href="{{ route('staff.login') }}" class="font-body text-body-md text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">Portal Staf / Admin</a></li>
          @endguest
        </ul>
      </div>

      <!-- Right Column: Operational Info -->
      <div class="flex flex-col gap-gutter-md">
        <h3 class="font-title text-title-md text-brand-orange">Layanan &amp; Akses</h3>
        <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
          Pemesanan online 24/7 untuk wisata keluarga, study tour sekolah/kampus, gathering instansi, serta rute Jawa &amp; Bali.
        </p>
        <div class="flex flex-wrap gap-gutter-sm">
          <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-charcoal-elevated border border-dark-outline-variant text-pure-white hover:bg-brand-orange hover:border-brand-orange hover:text-charcoal transition-colors duration-state-change font-label text-label-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
            <span>Portal Pelanggan</span>
          </a>
          <a href="{{ config('nafira.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs px-4 py-2 rounded-full bg-whatsapp text-pure-white hover:bg-emerald-text transition-colors duration-state-change font-label text-label-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
            <span>Chat WhatsApp</span>
          </a>
        </div>
      </div>

    </div>

    <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-dark-on-surface-variant">
      <p class="font-body text-body-md">© {{ date('Y') }} {{ config('nafira.brand') }}. Seluruh hak cipta dilindungi.</p>
      <p class="font-body text-body-md">Sistem Informasi Pemesanan &amp; Penjadwalan Bus Pariwisata</p>
    </div>
  </div>
</footer>
