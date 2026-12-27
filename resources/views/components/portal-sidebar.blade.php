@props([
  'id' => 'portal-sidebar',
  'closeId' => 'portal-sidebar-close',
  'ariaLabel' => 'Menu Portal',
  'closeLabel' => 'Tutup menu',
  'homeRoute' => 'home',
  'titleFirst' => 'NAFIRA',
  'titleSecond' => 'ADMIN',
  'subtitle' => 'OPERASIONAL PANEL',
  'activeMenu' => 'dashboard',
  'groups' => [],
])

@once
  @push('styles')
    <style>
      /* Floating Bento Dark Portal Shell (Sidebar + Matching Floating Topbar) */
      .portal-bento-sidebar {
        font-family: "Outfit", "Plus Jakarta Sans", sans-serif;
        background: linear-gradient(165deg, #163E54 0%, #0E2B3B 55%, #091E2A 100%);
        color: #FFFFFF;
        border-right: 1px solid rgba(88, 197, 254, 0.18);
      }

      @media (min-width: 1024px) {
        .portal-bento-sidebar {
          margin: 14px 0 14px 14px;
          height: calc(100vh - 28px);
          top: 14px;
          border-radius: 24px;
          border: 1px solid rgba(88, 197, 254, 0.24);
          box-shadow: 0 22px 48px -16px rgba(7, 22, 31, 0.55);
        }
      }

      .portal-bento-topbar {
        font-family: "Outfit", "Plus Jakarta Sans", sans-serif;
        background: linear-gradient(95deg, rgba(20, 56, 76, 0.94) 0%, rgba(12, 36, 50, 0.96) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-bottom: 1px solid rgba(88, 197, 254, 0.22);
        box-shadow: 0 14px 32px -14px rgba(7, 22, 31, 0.45);
      }

      @media (min-width: 1024px) {
        .portal-bento-topbar {
          margin: 14px 24px 0 20px;
          top: 14px;
          border-radius: 20px;
          border: 1px solid rgba(88, 197, 254, 0.24);
          box-shadow: 0 18px 38px -16px rgba(7, 22, 31, 0.5);
        }
      }

      .portal-bento-sidebar .sb-link {
        position: relative;
        color: rgba(224, 242, 254, 0.82);
        border-radius: 14px;
        border: 1px solid transparent;
        transition: all 180ms var(--ease-fluid);
      }

      .portal-bento-sidebar .sb-link:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #FFFFFF;
      }

      .portal-bento-sidebar .sb-link.is-active {
        background: linear-gradient(90deg, rgba(88, 197, 254, 0.22) 0%, rgba(88, 197, 254, 0.06) 100%);
        color: #FFFFFF;
        font-weight: 600;
        border-color: rgba(88, 197, 254, 0.36);
        box-shadow: inset 3px 0 0 #58C5FE, 0 8px 20px -10px rgba(88, 197, 254, 0.45);
      }

      .portal-bento-sidebar .sb-icon {
        color: rgba(88, 197, 254, 0.78);
        transition: color 180ms var(--ease-fluid);
      }

      .portal-bento-sidebar .sb-link:hover .sb-icon,
      .portal-bento-sidebar .sb-link.is-active .sb-icon {
        color: #58C5FE;
      }
    </style>
  @endpush
@endonce

<aside
  id="{{ $id }}"
  class="portal-bento-sidebar fixed inset-y-0 left-0 z-50 w-[min(85vw,18rem)] lg:w-72 flex flex-col justify-between p-4 sm:p-5 transform -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0 lg:sticky shrink-0 overflow-y-auto"
>
  <div class="flex flex-col gap-5">
    <!-- Brand Header -->
    <div class="flex items-center justify-between gap-2 pb-4 border-b border-pure-white/12">
      <a href="{{ route($homeRoute) }}" class="min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange rounded-xl">
        <x-brand-badge :title-first="$titleFirst" :title-second="$titleSecond" :subtitle="$subtitle" size="sm" />
      </a>
      <button id="{{ $closeId }}" type="button" aria-label="{{ $closeLabel }}" class="lg:hidden w-11 h-11 rounded-xl bg-pure-white/10 text-pure-white hover:bg-pure-white/20 inline-flex items-center justify-center cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <!-- Grouped Navigation -->
    <nav aria-label="{{ $ariaLabel }}" class="flex flex-col gap-4">
      @foreach ($groups as $group)
        <div class="flex flex-col gap-1">
          <span class="px-3 pb-1 text-[10.5px] font-semibold uppercase tracking-[0.18em] text-sky-200/60">
            {{ $group['title'] }}
          </span>
          @foreach ($group['items'] as $item)
            @php $isCurrent = $activeMenu === $item['key']; @endphp
            <a
              href="{{ route($item['route']) }}"
              @if ($isCurrent) aria-current="page" @endif
              class="sb-link group flex items-center justify-between gap-2.5 px-3 py-2.5 text-[13.5px] font-medium tracking-[0.01em] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange {{ $isCurrent ? 'is-active' : '' }}"
            >
              <span class="flex items-center gap-3 min-w-0">
                <span class="sb-icon material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                <span class="whitespace-nowrap truncate">{{ $item['label'] }}</span>
              </span>
              @if (!empty($item['badge']) && $item['badge'] > 0)
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono font-bold bg-light-error text-pure-white shadow-sm">
                  {{ $item['badge'] }}
                </span>
              @endif
            </a>
          @endforeach
        </div>
      @endforeach
    </nav>
  </div>

  <!-- Footer Profile & Quick Actions -->
  <div class="pt-4 mt-5 border-t border-pure-white/12 flex flex-col gap-2">
    <div class="rounded-2xl bg-pure-white/[0.06] border border-pure-white/12 p-3 flex items-center gap-2.5">
      <span class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-orange to-brand-orange-hover text-charcoal-text flex items-center justify-center font-bold text-[12.5px] shrink-0 shadow-sm">
        {{ Auth::user()->initials() }}
      </span>
      <div class="flex flex-col min-w-0 leading-tight">
        <span class="text-[13px] font-semibold text-pure-white truncate">{{ Auth::user()->name }}</span>
        <span class="text-[11px] font-medium uppercase tracking-wider text-brand-orange">{{ Auth::user()->role }}</span>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-1.5 pt-1">
      <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-[12.5px] font-medium text-dark-on-surface-variant hover:bg-pure-white/10 hover:text-pure-white transition-colors duration-state-change">
        <span class="material-symbols-outlined text-[17px] text-brand-orange" aria-hidden="true">public</span>
        <span>Beranda</span>
      </a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-[12.5px] font-medium text-dark-on-surface-variant hover:bg-light-error/20 hover:text-pure-white transition-colors duration-state-change cursor-pointer">
          <span class="material-symbols-outlined text-[17px]" aria-hidden="true">logout</span>
          <span>Keluar</span>
        </button>
      </form>
    </div>
  </div>
</aside>
