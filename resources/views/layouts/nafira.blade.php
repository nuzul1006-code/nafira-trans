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
            'brand-orange': '#58C5FE',
            'brand-orange-hover': '#41ABFE',
            'brand-yellow': '#3FA6AB',
            'brand-yellow-soft': '#E0F7FA',
            'charcoal': '#19475F',
            'charcoal-elevated': '#215B78',
            'charcoal-text': '#0F2A38',
            'muted-slate': '#4B6473',
            'soft-gray': '#F3F8FB',
            'pure-white': '#FFFFFF',
            'emerald-bg': '#ECFDF5',
            'emerald-text': '#047857',
            'status-blue-bg': '#E0F2FE',
            'status-blue-text': '#19475F',
            'status-amber-bg': '#FEF3C7',
            'status-amber-text': '#92400E',
            'whatsapp': '#15803D',
            'light-primary': '#1F6B7A',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#318E9F',
            'light-on-primary-container': '#FFFFFF',
            'light-secondary': '#19475F',
            'light-on-secondary': '#FFFFFF',
            'light-secondary-container': '#E0F2FE',
            'light-on-secondary-container': '#19475F',
            'light-background': '#FFFFFF',
            'light-on-background': '#0F2A38',
            'light-surface': '#FFFFFF',
            'light-surface-container-low': '#F3F8FB',
            'light-surface-container': '#E8F4F8',
            'light-surface-container-high': '#D4ECF4',
            'light-on-surface': '#0F2A38',
            'light-on-surface-variant': '#4B6473',
            'light-outline': '#318E9F',
            'light-outline-variant': '#D4E4ED',
            'light-error': '#BA1A1A',
            'light-on-error': '#FFFFFF',
            'dark-primary': '#58C5FE',
            'dark-on-primary': '#19475F',
            'dark-primary-container': '#318E9F',
            'dark-on-primary-container': '#FFFFFF',
            'dark-secondary': '#41ABFE',
            'dark-on-secondary': '#19475F',
            'dark-background': '#19475F',
            'dark-on-background': '#FFFFFF',
            'dark-surface': '#19475F',
            'dark-surface-container-low': '#215B78',
            'dark-surface-container': '#286A8B',
            'dark-surface-container-high': '#318E9F',
            'dark-on-surface': '#FFFFFF',
            'dark-on-surface-variant': '#E0F2FE',
            'dark-outline': '#3FA6AB',
            'dark-outline-variant': '#318E9F',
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
      background-image: radial-gradient(circle at 75% 32%, rgba(88, 197, 254, 0.22) 0%, rgba(63, 166, 171, 0.14) 38%, rgba(25, 71, 95, 0) 68%);
    }
    .banner-ambient-glow {
      background-image: radial-gradient(circle at 85% 50%, rgba(88, 197, 254, 0.22) 0%, rgba(63, 166, 171, 0.10) 35%, rgba(25, 71, 95, 0) 60%);
    }
  </style>
  @stack('styles')
</head>
<body class="@yield('body_class', 'bg-pure-white text-charcoal-text font-body antialiased selection:bg-brand-orange selection:text-charcoal')">
  @yield('content')

  <script>
    (function () {
      var fallbackSvg = "data:image/svg+xml;utf8," + encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500">' +
        '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">' +
        '<stop offset="0%" stop-color="#19475F"/><stop offset="100%" stop-color="#1F6B7A"/>' +
        '</linearGradient></defs>' +
        '<rect width="800" height="500" fill="url(#g)"/>' +
        '<circle cx="400" cy="220" r="76" fill="#58C5FE" fill-opacity="0.20"/>' +
        '<text x="400" y="232" text-anchor="middle" fill="#58C5FE" font-family="sans-serif" font-weight="800" font-size="38">NAFIRA TRANS</text>' +
        '<text x="400" y="274" text-anchor="middle" fill="#E0F2FE" font-family="sans-serif" font-weight="600" font-size="18">BUS PARIWISATA INDONESIA</text>' +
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
