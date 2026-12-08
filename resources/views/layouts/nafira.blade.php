<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Nafira Trans — Sewa Bus Pariwisata')</title>
  <link rel="icon" type="image/png" href="{{ asset('logo-nafira-trans.png') }}">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'brand-orange': '#F26522',
            'brand-orange-hover': '#D95314',
            'charcoal': '#141210',
            'charcoal-elevated': '#1E1B18',
            'charcoal-text': '#1A1A1A',
            'muted-slate': '#5A5A5A',
            'soft-gray': '#F6F7F9',
            'pure-white': '#FFFFFF',
            'emerald-bg': '#ECFDF5',
            'emerald-text': '#047857',
            'status-blue-bg': '#EFF6FF',
            'status-blue-text': '#1D4ED8',
            'status-amber-bg': '#FEF3C7',
            'status-amber-text': '#92400E',
            'whatsapp': '#15803D',
            'light-primary': '#A63B00',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#F26522',
            'light-on-primary-container': '#4F1800',
            'light-secondary': '#924A2C',
            'light-on-secondary': '#FFFFFF',
            'light-secondary-container': '#FFDBCE',
            'light-on-secondary-container': '#581E03',
            'light-background': '#FFFFFF',
            'light-on-background': '#1A1A1A',
            'light-surface': '#FFFFFF',
            'light-surface-container-low': '#F6F7F9',
            'light-surface-container': '#F3EDE9',
            'light-surface-container-high': '#EDE7E3',
            'light-on-surface': '#1A1A1A',
            'light-on-surface-variant': '#5A5A5A',
            'light-outline': '#8D7166',
            'light-outline-variant': '#E5E7EB',
            'light-error': '#BA1A1A',
            'light-on-error': '#FFFFFF',
            'dark-primary': '#FFB599',
            'dark-on-primary': '#5A1C00',
            'dark-primary-container': '#F26522',
            'dark-on-primary-container': '#2A2A2A',
            'dark-secondary': '#FFB599',
            'dark-on-secondary': '#581E03',
            'dark-background': '#141210',
            'dark-on-background': '#FFFFFF',
            'dark-surface': '#141210',
            'dark-surface-container-low': '#1D1B19',
            'dark-surface-container': '#211F1D',
            'dark-surface-container-high': '#2C2927',
            'dark-on-surface': '#FFFFFF',
            'dark-on-surface-variant': '#D6D3D1',
            'dark-outline': '#A88A7F',
            'dark-outline-variant': '#373432',
            'dark-error': '#FFB4AB',
            'dark-on-error': '#690005',
          },
          borderRadius: {
            'sm': '8px',
            'DEFAULT': '12px',
            'md': '12px',
            'lg': '16px',
            'xl': '20px',
            '2xl': '24px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section-sm': '48px',
            'section-lg': '80px',
            'page-margin': '24px',
          },
          fontFamily: {
            'display': ['"Plus Jakarta Sans"', 'sans-serif'],
            'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
            'mono': ['"Source Code Pro"', 'monospace'],
          },
          fontSize: {
            'display-xl': ['52px', { lineHeight: '58px', letterSpacing: '-1px', fontWeight: '800' }],
            'display-xl-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '800' }],
            'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '800' }],
            'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '800' }],
            'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '700' }],
            'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.25px', fontWeight: '700' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.5px', fontWeight: '700' }],
            'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
          },
          transitionDuration: {
            'state-change': '150ms',
            'surface-enter': '250ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    .hero-ambient-glow {
      background-image: radial-gradient(circle at 75% 32%, rgba(242, 101, 34, 0.16) 0%, rgba(242, 101, 34, 0.05) 38%, rgba(20, 18, 16, 0) 68%);
    }
    .banner-ambient-glow {
      background-image: radial-gradient(circle at 85% 50%, rgba(242, 101, 34, 0.18) 0%, rgba(20, 18, 16, 0) 60%);
    }
  </style>
  @stack('styles')
</head>
<body class="@yield('body_class', 'bg-pure-white text-charcoal-text font-body antialiased selection:bg-brand-orange selection:text-pure-white')">
  @yield('content')

  <script>
    (function () {
      var fallbackSvg = "data:image/svg+xml;utf8," + encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500">' +
        '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">' +
        '<stop offset="0%" stop-color="#1E1B18"/><stop offset="100%" stop-color="#37241A"/>' +
        '</linearGradient></defs>' +
        '<rect width="800" height="500" fill="url(#g)"/>' +
        '<circle cx="400" cy="220" r="76" fill="#F26522" fill-opacity="0.18"/>' +
        '<text x="400" y="232" text-anchor="middle" fill="#F26522" font-family="sans-serif" font-weight="800" font-size="38">NAFIRA TRANS</text>' +
        '<text x="400" y="274" text-anchor="middle" fill="#D6D3D1" font-family="sans-serif" font-weight="600" font-size="18">BUS PARIWISATA INDONESIA</text>' +
        '</svg>'
      );
      document.querySelectorAll('img[data-fallback]').forEach(function (img) {
        img.addEventListener('error', function () {
          if (img.dataset.fallbackApplied) return;
          img.dataset.fallbackApplied = '1';
          img.src = fallbackSvg;
        });
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
