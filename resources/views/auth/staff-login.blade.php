@extends('layouts.nafira')

@section('title', 'Masuk Portal Internal — Nafira Trans')
@section('body_class', 'bg-ocean-deep text-charcoal-text font-body antialiased overflow-x-hidden')

@section('content')
  @php
    $selectedRole = old('role', 'Admin');
    $rolesMeta = [
      'Admin' => [
        'icon' => 'admin_panel_settings',
        'badge' => 'OPERASIONAL & MASTER DATA',
        'title' => 'Portal Admin Operasional',
        'desc' => 'Kelola data master armada, pengemudi, jadwal keberangkatan, verifikasi pembayaran, akun pengguna, dan respons darurat GPS.',
        'email' => 'admin@nafiratrans.com',
        'chips' => ['CRUD Armada & Kru', 'Penjadwalan Anti Bentrok', 'Pusat Darurat GPS'],
      ],
      'Owner' => [
        'icon' => 'analytics',
        'badge' => 'EKSEKUTIF • READ-ONLY',
        'title' => 'Portal Owner Eksekutif',
        'desc' => 'Pantau performa bisnis secara real-time melalui grafik pendapatan, rekap pemesanan, refund, kondisi armada, dan ekspor laporan CSV.',
        'email' => 'owner@nafiratrans.com',
        'chips' => ['Grafik Pendapatan', 'Laporan CSV', 'Pemantauan Armada'],
      ],
      'Karyawan' => [
        'icon' => 'badge',
        'badge' => 'OPERASIONAL LAPANGAN',
        'title' => 'Portal Karyawan & Kru',
        'desc' => 'Pantau jadwal keberangkatan harian, perbarui status perjalanan & titik GPS lapangan, serta tindak lanjuti laporan kendala perjalanan.',
        'email' => 'karyawan@nafiratrans.com',
        'chips' => ['Jadwal Keberangkatan', 'Update GPS', 'Tindak Lanjut Insiden'],
      ],
    ];
    $currentMeta = $rolesMeta[$selectedRole] ?? $rolesMeta['Admin'];
  @endphp

  <div class="min-h-screen hero-ambient-glow flex flex-col items-center justify-center p-4 sm:p-6 md:p-10 relative overflow-hidden">
    <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>

    <div class="w-full max-w-5xl flex flex-col gap-5 relative z-10">
      <x-auth-header />

      <!-- Executive Split Bento Card -->
      <main class="w-full bg-pure-white rounded-3xl shadow-ocean-lg ring-1 ring-brand-orange/25 p-3 md:p-4 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">

        <!-- Left Dynamic Role Showcase Panel -->
        <section class="lg:col-span-5 relative rounded-2xl overflow-hidden min-h-[210px] sm:min-h-[260px] lg:min-h-[560px] flex flex-col justify-between p-5 sm:p-7 bg-ocean-deep text-pure-white">
          <x-auto-photo-bg :interval="5500" variant="card" />

          <div class="relative z-10 flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-ocean-deep/80 backdrop-blur-md border border-brand-orange/40 font-nav text-[11px] font-semibold uppercase tracking-wider text-pure-white shadow-ocean-sm">
              <span class="w-2 h-2 rounded-full bg-brand-orange animate-pulse" aria-hidden="true"></span>
              <span>RBAC Terproteksi</span>
            </span>
            <span id="role-preview-icon-box" class="w-10 h-10 rounded-xl bg-brand-orange/20 border border-brand-orange/45 text-brand-orange inline-flex items-center justify-center backdrop-blur-md">
              <span id="role-preview-icon" class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $currentMeta['icon'] }}</span>
            </span>
          </div>

          <div class="relative z-10 flex flex-col gap-2.5 pt-6 lg:pt-0">
            <span id="role-preview-badge" class="font-nav text-[11px] font-semibold text-brand-orange uppercase tracking-[0.2em]">{{ $currentMeta['badge'] }}</span>
            <h2 id="role-preview-title" class="font-headline text-[22px] sm:text-[26px] leading-tight text-pure-white text-balance">{{ $currentMeta['title'] }}</h2>
            <p id="role-preview-desc" class="hidden sm:block font-body text-body-md text-dark-on-surface-variant/95 leading-relaxed text-pretty">{{ $currentMeta['desc'] }}</p>

            <div id="role-preview-chips" class="pt-1.5 flex flex-wrap gap-1.5">
              @foreach ($currentMeta['chips'] as $chip)
                <span class="px-3 py-1 rounded-full bg-pure-white/12 backdrop-blur-md border border-pure-white/20 font-nav text-[11px] font-medium text-pure-white">{{ $chip }}</span>
              @endforeach
            </div>
          </div>
        </section>

        <!-- Right Staff Login Form Panel -->
        <section class="lg:col-span-7 flex flex-col justify-center p-4 sm:p-6 lg:px-9 gap-5">
          <div class="flex flex-col gap-1">
            <span class="font-nav text-[11px] font-semibold text-light-primary uppercase tracking-[0.18em]">PORTAL INTERNAL PO NAFIRA TRANS</span>
            <h1 class="font-headline text-[26px] sm:text-[28px] leading-[34px] text-charcoal-text">Masuk Portal Internal</h1>
            <p class="font-body text-body-md text-muted-slate text-pretty">Pilih peran akses Anda (Admin, Owner, atau Karyawan) lalu masuk menggunakan akun staf resmi.</p>
          </div>

          @if (session('status'))
            <div role="status" class="rounded-2xl bg-emerald-bg text-emerald-text px-4 py-3 font-body text-body-md border border-emerald-text/25 flex items-center gap-2.5">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
              <span>{{ session('status') }}</span>
            </div>
          @endif

          @if ($errors->any())
            <div role="alert" class="rounded-2xl bg-light-error/10 text-light-error px-4 py-3 font-body text-body-md border border-light-error/25 flex items-center gap-2.5">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
              <span>{{ $errors->first() }}</span>
            </div>
          @endif

          <form method="POST" action="{{ route('staff.login.submit') }}" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" id="staff-role-input" name="role" value="{{ $selectedRole }}">

            <!-- Tactile 3-Card Role Selector -->
            <div class="flex flex-col gap-2">
              <span class="font-nav text-[13px] font-semibold text-charcoal-text">Pilih Peran Akses</span>
              <div class="grid grid-cols-3 gap-2" role="tablist" aria-label="Pilih Peran Akses">
                @foreach ($rolesMeta as $roleOption => $meta)
                  @php $isSelected = $selectedRole === $roleOption; @endphp
                  <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                    data-role-tab="{{ $roleOption }}"
                    class="role-tab flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-2 px-3 py-3 rounded-2xl border font-nav text-[13px] font-semibold transition-all duration-state-change active:scale-[0.98] cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $isSelected ? 'bg-gradient-to-br from-charcoal to-light-primary text-pure-white border-charcoal shadow-ocean-md' : 'bg-soft-gray hover:bg-ice-tint/70 text-charcoal-text border-light-outline-variant hover:border-light-primary/50' }}"
                  >
                    <span class="role-tab-icon material-symbols-outlined text-[19px] {{ $isSelected ? 'text-brand-orange' : 'text-light-primary' }}" aria-hidden="true">{{ $meta['icon'] }}</span>
                    <span>{{ $roleOption }}</span>
                  </button>
                @endforeach
              </div>
            </div>

            <!-- Email -->
            <label class="group flex flex-col gap-1.5">
              <span class="font-nav text-[13px] font-semibold text-charcoal-text">Email Resmi Staf</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-[20px] text-muted-slate group-focus-within:text-light-primary absolute left-3.5 pointer-events-none transition-colors" aria-hidden="true">mail</span>
                <input
                  id="staff-email-input"
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  required
                  autocomplete="email"
                  placeholder="{{ $currentMeta['email'] }}"
                  class="w-full rounded-2xl border {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-4 py-3.5 font-body text-body-md text-charcoal-text placeholder:text-muted-slate/70 transition-all duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                >
              </div>
            </label>

            <!-- Password -->
            <div class="group flex flex-col gap-1.5">
              <div class="flex items-center justify-between gap-2">
                <label for="staff-password" class="font-nav text-[13px] font-semibold text-charcoal-text">Kata Sandi</label>
                <a href="{{ route('staff.password.request') }}" class="font-nav text-[12.5px] font-semibold text-light-primary hover:text-ocean-deep hover:underline transition-colors">Lupa Kata Sandi?</a>
              </div>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-[20px] text-muted-slate group-focus-within:text-light-primary absolute left-3.5 pointer-events-none transition-colors" aria-hidden="true">lock</span>
                <input
                  id="staff-password"
                  type="password"
                  name="password"
                  required
                  autocomplete="current-password"
                  placeholder="Masukkan kata sandi staf"
                  class="w-full rounded-2xl border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} bg-soft-gray hover:bg-pure-white pl-11 pr-12 py-3.5 font-body text-body-md text-charcoal-text transition-all duration-state-change focus:bg-pure-white focus:border-light-primary focus:ring-2 focus:ring-brand-orange/40"
                >
                <button type="button" data-toggle-target="staff-password" aria-label="Tampilkan kata sandi" class="absolute right-1.5 w-11 h-11 rounded-xl inline-flex items-center justify-center text-muted-slate hover:text-charcoal-text hover:bg-ice-tint transition-colors duration-state-change cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                </button>
              </div>
            </div>

            <!-- Submit CTA -->
            <button type="submit" class="group w-full mt-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-charcoal via-light-primary to-light-primary hover:brightness-110 text-pure-white font-nav text-[14.5px] font-semibold tracking-[0.015em] transition-all duration-state-change active:scale-[0.98] shadow-ocean-md hover:shadow-sky-glow cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange focus-visible:ring-offset-2">
              <span class="material-symbols-outlined text-[19px] text-brand-orange" aria-hidden="true">login</span>
              <span id="staff-submit-label">Masuk sebagai {{ $selectedRole }}</span>
              <span class="material-symbols-outlined text-[19px] text-brand-orange transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </button>
          </form>

          <!-- Bottom Shortcut to Customer Login -->
          <div class="pt-3 border-t border-light-outline-variant">
            <a href="{{ route('login') }}" class="group w-full flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-soft-gray hover:bg-ice-tint border border-light-outline-variant hover:border-light-primary/40 transition-all duration-state-change">
              <span class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-ice-tint border border-light-primary/25 text-light-primary inline-flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
                </span>
                <span class="flex flex-col text-left leading-tight">
                  <span class="font-nav text-[13px] font-semibold text-charcoal-text">Bukan Staf Internal?</span>
                  <span class="font-body text-[11.5px] text-muted-slate">Kembali ke Halaman Login Pelanggan</span>
                </span>
              </span>
              <span class="material-symbols-outlined text-[18px] text-light-primary group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </section>
      </main>
    </div>

  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var rolesMeta = @json($rolesMeta);
      var tabs = document.querySelectorAll('.role-tab');
      var roleInput = document.getElementById('staff-role-input');
      var emailInput = document.getElementById('staff-email-input');
      var submitLabel = document.getElementById('staff-submit-label');
      var previewIcon = document.getElementById('role-preview-icon');
      var previewBadge = document.getElementById('role-preview-badge');
      var previewTitle = document.getElementById('role-preview-title');
      var previewDesc = document.getElementById('role-preview-desc');
      var previewChips = document.getElementById('role-preview-chips');

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var role = tab.getAttribute('data-role-tab');
          var meta = rolesMeta[role];
          if (roleInput) roleInput.value = role;
          if (submitLabel) submitLabel.textContent = 'Masuk sebagai ' + role;
          if (meta) {
            if (emailInput) emailInput.placeholder = meta.email;
            if (previewIcon) previewIcon.textContent = meta.icon;
            if (previewBadge) previewBadge.textContent = meta.badge;
            if (previewTitle) previewTitle.textContent = meta.title;
            if (previewDesc) previewDesc.textContent = meta.desc;
            if (previewChips && Array.isArray(meta.chips)) {
              previewChips.innerHTML = meta.chips.map(function (c) {
                return '<span class="px-3 py-1 rounded-full bg-pure-white/12 backdrop-blur-md border border-pure-white/20 font-nav text-[11px] font-medium text-pure-white">' + c + '</span>';
              }).join('');
            }
          }

          tabs.forEach(function (t) {
            var active = t === tab;
            t.setAttribute('aria-selected', String(active));
            t.className = 'role-tab flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-2 px-3 py-3 rounded-2xl border font-nav text-[13px] font-semibold transition-all duration-state-change active:scale-[0.98] cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange ' + (active
              ? 'bg-gradient-to-br from-charcoal to-light-primary text-pure-white border-charcoal shadow-ocean-md'
              : 'bg-soft-gray hover:bg-ice-tint/70 text-charcoal-text border-light-outline-variant hover:border-light-primary/50');
            var ic = t.querySelector('.role-tab-icon');
            if (ic) {
              ic.classList.toggle('text-brand-orange', active);
              ic.classList.toggle('text-light-primary', !active);
            }
          });
        });
      });

      document.querySelectorAll('[data-toggle-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var input = document.getElementById(btn.getAttribute('data-toggle-target'));
          if (!input) return;
          var isHidden = input.type === 'password';
          input.type = isHidden ? 'text' : 'password';
          btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
          var icon = btn.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = isHidden ? 'visibility_off' : 'visibility';
        });
      });
    })();
  </script>
@endpush
