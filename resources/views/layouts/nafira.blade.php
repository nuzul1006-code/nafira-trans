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
            /* Legacy-compatible tokens (Ocean Navy & Sky Blue mapped) */
            'brand-orange': '#58C5FE',
            'brand-orange-hover': '#2BB2FA',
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

            /* Semantic Ocean Navy & Sky Blue Design System Tokens */
            'ocean-deep': '#0F2A38',
            'ocean-navy': '#19475F',
            'ocean-mid': '#215B78',
            'ocean-teal': '#1F6B7A',
            'ocean-teal-hover': '#175765',
            'sky-accent': '#58C5FE',
            'sky-vivid': '#2BB2FA',
            'ice-surface': '#F3F8FB',
            'ice-tint': '#E6F3F9',
          },
          borderRadius: {
            'sm': '8px',
            'DEFAULT': '12px',
            'md': '12px',
            'lg': '16px',
            'xl': '20px',
            '2xl': '24px',
            '3xl': '32px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section-sm': '48px',
            'section-lg': '84px',
            'page-margin': '24px',
          },
          boxShadow: {
            'ocean-sm': '0 4px 16px -4px rgba(15, 42, 56, 0.08)',
            'ocean-md': '0 14px 34px -12px rgba(25, 71, 95, 0.16)',
            'ocean-lg': '0 24px 52px -16px rgba(15, 42, 56, 0.24)',
            'sky-glow': '0 10px 28px -8px rgba(88, 197, 254, 0.42)',
          },
          fontFamily: {
            'brand': ['"Exo 2"', '"Plus Jakarta Sans"', 'sans-serif'],
            'nav': ['"Outfit"', '"Plus Jakarta Sans"', 'sans-serif'],
            'display': ['"Plus Jakarta Sans"', 'sans-serif'],
            'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
            'mono': ['"Source Code Pro"', 'monospace'],
          },
          fontSize: {
            'display-xl': ['52px', { lineHeight: '58px', letterSpacing: '-1.2px', fontWeight: '800' }],
            'display-xl-mobile': ['34px', { lineHeight: '40px', letterSpacing: '-0.6px', fontWeight: '800' }],
            'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '800' }],
            'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.3px', fontWeight: '800' }],
            'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '700' }],
            'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.2px', fontWeight: '700' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '700' }],
            'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
          },
          transitionDuration: {
            'state-change': '180ms',
            'surface-enter': '280ms',
          },
          transitionTimingFunction: {
            'state-change': 'cubic-bezier(0.22, 1, 0.36, 1)',
            'surface-enter': 'cubic-bezier(0.22, 1, 0.36, 1)',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,700;0,800;1,700;1,800&family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    :root {
      --nafira-navy-950: #0F2A38;
      --nafira-navy-900: #19475F;
      --nafira-navy-800: #215B78;
      --nafira-teal-700: #1F6B7A;
      --nafira-sky-400: #58C5FE;
      --nafira-sky-500: #2BB2FA;
      --nafira-ice-50: #F3F8FB;
      --nafira-border: #D4E4ED;
      --ease-fluid: cubic-bezier(0.22, 1, 0.36, 1);
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 88px;
    }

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
      background-color: #0D2A3A;
      background-image:
        radial-gradient(ellipse 62% 72% at 88% 12%, rgba(88, 197, 254, 0.34) 0%, rgba(43, 178, 250, 0.14) 38%, rgba(13, 42, 58, 0) 72%),
        radial-gradient(ellipse 52% 65% at 10% 92%, rgba(49, 142, 159, 0.34) 0%, rgba(31, 107, 122, 0.14) 44%, rgba(13, 42, 58, 0) 74%),
        radial-gradient(ellipse 40% 45% at 52% -10%, rgba(186, 230, 253, 0.16) 0%, rgba(13, 42, 58, 0) 68%),
        linear-gradient(135deg, #1A4E69 0%, #113549 48%, #0A2230 100%);
    }

    .hero-grid-pattern {
      background-image:
        radial-gradient(rgba(186, 230, 253, 0.12) 1px, transparent 1px),
        linear-gradient(115deg, rgba(88, 197, 254, 0.06) 0%, rgba(88, 197, 254, 0) 38%, rgba(63, 166, 171, 0.08) 72%, rgba(15, 42, 56, 0) 100%);
      background-size: 28px 28px, 100% 100%;
    }

    body.bg-soft-gray {
      background-color: #EFF6FA;
      background-image:
        radial-gradient(ellipse 55% 40% at 96% 18%, rgba(88, 197, 254, 0.13) 0%, rgba(239, 246, 250, 0) 68%),
        radial-gradient(ellipse 50% 45% at 4% 78%, rgba(31, 107, 122, 0.09) 0%, rgba(239, 246, 250, 0) 68%);
      background-attachment: fixed;
    }

    .banner-ambient-glow {
      background-color: #113447;
      background-image:
        radial-gradient(circle at 88% 20%, rgba(88, 197, 254, 0.34) 0%, rgba(31, 107, 122, 0.16) 40%, rgba(17, 52, 71, 0) 68%),
        radial-gradient(circle at 12% 95%, rgba(63, 166, 171, 0.24) 0%, rgba(17, 52, 71, 0) 62%),
        linear-gradient(135deg, #1B506B 0%, #0F2F41 100%);
    }

    .glass-nav {
      transition: background-color 220ms var(--ease-fluid), box-shadow 220ms var(--ease-fluid), border-color 220ms var(--ease-fluid);
    }

    .glass-nav.is-scrolled {
      background-color: rgba(15, 42, 56, 0.92);
      box-shadow: 0 14px 32px -12px rgba(9, 26, 36, 0.45);
      border-bottom-color: rgba(88, 197, 254, 0.22);
    }

    /* Shared Minimalist Dark Ocean Glass Navbar */
    .nav-dark-minimal {
      font-family: "Outfit", "Plus Jakarta Sans", sans-serif;
      background: rgba(15, 42, 56, 0.84);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
      transition: background-color 240ms var(--ease-fluid), border-color 240ms var(--ease-fluid), box-shadow 240ms var(--ease-fluid);
    }

    .nav-dark-minimal.nav-dark-overlay {
      background: rgba(15, 42, 56, 0.56);
    }

    .nav-dark-minimal.is-scrolled {
      background: rgba(15, 42, 56, 0.95);
      border-bottom-color: rgba(88, 197, 254, 0.28);
      box-shadow: 0 14px 34px -12px rgba(9, 26, 36, 0.55);
    }

    .nav-link-minimal {
      position: relative;
      font-family: "Outfit", "Plus Jakarta Sans", sans-serif;
      font-size: 14px;
      font-weight: 500;
      letter-spacing: 0.02em;
      color: rgba(224, 242, 254, 0.84);
      transition: color 180ms var(--ease-fluid);
    }

    .nav-link-minimal:hover,
    .nav-link-minimal.is-active {
      color: #FFFFFF;
      font-weight: 600;
    }

    .nav-link-minimal::after {
      content: "";
      position: absolute;
      left: 12px;
      right: 12px;
      bottom: 2px;
      height: 2px;
      border-radius: 9999px;
      background-color: #58C5FE;
      transform: scaleX(0);
      transform-origin: center;
      transition: transform 220ms var(--ease-fluid);
    }

    .nav-link-minimal:hover::after,
    .nav-link-minimal.is-active::after {
      transform: scaleX(1);
    }

    .brand-crest-glow {
      filter: drop-shadow(0 2px 10px rgba(249, 115, 22, 0.36));
    }

    /* Modern High-Contrast Hero Breadcrumb & Action Buttons */
    .hero-breadcrumb {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 6px;
      max-width: 100%;
      padding: 6px 14px;
      border-radius: 9999px;
      background: rgba(11, 34, 48, 0.76);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(88, 197, 254, 0.30);
      box-shadow: 0 8px 22px -8px rgba(7, 22, 31, 0.6);
      font-family: "Outfit", "Plus Jakarta Sans", sans-serif;
      font-size: 12.5px;
      font-weight: 500;
      letter-spacing: 0.015em;
    }

    /* Mobile-First Responsive & Touch-Friendly Ergonomics */
    a, button, input, select, textarea {
      touch-action: manipulation;
    }

    .overflow-x-auto {
      -webkit-overflow-scrolling: touch;
      scrollbar-width: thin;
      scrollbar-color: rgba(31, 107, 122, 0.35) transparent;
    }

    @media (max-width: 639px) {
      .px-page-margin {
        padding-left: 16px !important;
        padding-right: 16px !important;
      }

      /* Prevent iOS Safari auto-zoom on form fields (<16px) */
      input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
      select,
      textarea {
        font-size: 16px !important;
      }

      .hero-breadcrumb {
        font-size: 11.5px;
        padding: 5px 12px;
        gap: 4px;
      }

      .hero-cta-pill {
        font-size: 13px;
        padding: 5px 14px 5px 6px;
        gap: 8px;
      }

      .hero-cta-icon {
        width: 28px;
        height: 28px;
      }

      .hero-dark-pill {
        font-size: 12.5px;
        padding: 9px 14px;
      }
    }

    .hero-cta-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 6px 18px 6px 7px;
      border-radius: 9999px;
      background: rgba(255, 255, 255, 0.96);
      color: #0F2A38;
      border: 1px solid rgba(255, 255, 255, 0.95);
      box-shadow: 0 14px 32px -10px rgba(7, 22, 31, 0.55), 0 0 0 1px rgba(88, 197, 254, 0.25);
      font-family: "Outfit", "Plus Jakarta Sans", sans-serif;
      font-size: 13.5px;
      font-weight: 600;
      letter-spacing: 0.015em;
      transition: transform 180ms var(--ease-fluid), box-shadow 180ms var(--ease-fluid), background-color 180ms var(--ease-fluid);
    }

    .hero-cta-pill:hover {
      background: #FFFFFF;
      transform: translateY(-1px);
      box-shadow: 0 18px 36px -10px rgba(7, 22, 31, 0.6), 0 0 22px -4px rgba(88, 197, 254, 0.55);
    }

    .hero-cta-pill:active {
      transform: scale(0.98);
    }

    .hero-cta-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 32px;
      height: 32px;
      border-radius: 9999px;
      background: linear-gradient(135deg, #19475F 0%, #1F6B7A 100%);
      color: #58C5FE;
      flex-shrink: 0;
    }

    .hero-dark-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 9999px;
      background: rgba(11, 34, 48, 0.84);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      color: #FFFFFF;
      border: 1px solid rgba(88, 197, 254, 0.42);
      box-shadow: 0 10px 26px -10px rgba(7, 22, 31, 0.6);
      font-family: "Outfit", "Plus Jakarta Sans", sans-serif;
      font-size: 13.5px;
      font-weight: 500;
      letter-spacing: 0.015em;
      transition: all 180ms var(--ease-fluid);
    }

    .hero-dark-pill:hover {
      background: rgba(15, 42, 56, 0.96);
      border-color: #58C5FE;
      transform: translateY(-1px);
      box-shadow: 0 14px 28px -10px rgba(7, 22, 31, 0.65), 0 0 18px -6px rgba(88, 197, 254, 0.45);
    }

    /* Progressive scroll reveal (visible by default without JS or under reduced motion) */
    .js-reveal-ready [data-reveal] {
      opacity: 0;
      transform: translateY(14px);
      transition: opacity 460ms var(--ease-fluid), transform 460ms var(--ease-fluid);
      transition-delay: var(--reveal-delay, 0ms);
    }

    .js-reveal-ready [data-reveal].is-revealed {
      opacity: 1;
      transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto;
      }
      .js-reveal-ready [data-reveal] {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
  @stack('styles')
</head>
<body class="@yield('body_class', 'bg-pure-white text-charcoal-text font-body antialiased selection:bg-brand-orange selection:text-charcoal overflow-x-hidden')">
  @yield('content')

  <script>
    (function () {
      /* Branded fallback SVG for missing/broken fleet images */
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

      /* Sticky glass navbar elevation on scroll */
      var glassNav = document.querySelector('[data-glass-nav]');
      if (glassNav) {
        var syncNav = function () {
          glassNav.classList.toggle('is-scrolled', window.scrollY > 24);
        };
        syncNav();
        window.addEventListener('scroll', syncNav, { passive: true });
      }

      var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      /* Auto-only background photo sliders on secondary showcase pages */
      var autoSliders = document.querySelectorAll('[data-auto-photo-slider]');
      if (!prefersReduced && autoSliders.length) {
        autoSliders.forEach(function (track) {
          var total = track.children.length;
          if (total < 2) return;
          var idx = 0;
          var delay = parseInt(track.getAttribute('data-interval') || '5500', 10);
          setInterval(function () {
            idx = (idx + 1) % total;
            track.style.transform = 'translateX(-' + ((idx * 100) / total) + '%)';
          }, delay);
        });
      }

      /* Progressive scroll reveal respecting prefers-reduced-motion */
      var revealNodes = document.querySelectorAll('[data-reveal]');
      if (!prefersReduced && 'IntersectionObserver' in window && revealNodes.length) {
        document.documentElement.classList.add('js-reveal-ready');
        var observer = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-revealed');
              observer.unobserve(entry.target);
            }
          });
        }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

        revealNodes.forEach(function (el) {
          var delay = el.getAttribute('data-reveal-delay');
          if (delay) {
            el.style.setProperty('--reveal-delay', delay + 'ms');
          }
          observer.observe(el);
        });
      }
    })();
  </script>
  @stack('scripts')
</body>
</html>
