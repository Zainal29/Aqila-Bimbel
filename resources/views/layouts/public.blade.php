@php
    $logoUrl = 'https://lh3.googleusercontent.com/aida/ALJJyrAeYh4vco2-5OelAeB0Y8x2Xg-sVWj6zoX67CoPORWbGMRa-JTvsAvrLylEsxoElp6LydABbiH8ezi57Decoe73JviOz8aKKoqTWml92braTCVAuX0AN4-ek8psa-yysYd1Zg5wObtwE1zXmMSPm11qF9XvZ6MMqjexMT0ZFMgWIPQy-ca4DJcyzqqGOnMjjL-PSSenx9u_tBNrPxxIX_Coq37m_2sbXz7ynBBiOvRVTdGIelccEz_OsvH0cvU';
    $logoFallback = asset('storage/aqila2.jpeg');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @stack('head')
    @stack('styles')
    <style>
        :root {
            --bg: #f3f4f4; --surface: #ffffff; --soft: #f7f8f9; --surface-2: #f7f8f9; --ink: #111214; --dim: #5b616e;
            --line: rgba(17, 18, 20, 0.08); --line-s: rgba(17, 18, 20, 0.14);
            --coral: #fb5c38; --blue: #2544fa; --blue-soft: rgba(37, 68, 250, 0.1); --blue-deep: #1d36d8;
            --emerald: #0fa971; --lime: #c7f253; --pink: #ff6bbd;
            --serif: "Playfair Display", Georgia, serif; --sans: "Plus Jakarta Sans", system-ui, sans-serif;
            --stitch-serif: "Playfair Display", Georgia, serif;
            --stitch-sans: "Plus Jakarta Sans", system-ui, sans-serif;
        }
        html, body { margin: 0; padding: 0; background: #f3f4f4; color: #111214; font-family: var(--stitch-sans); -webkit-font-smoothing: antialiased; overflow-x: clip; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .wrap { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        /* Sticky Unified Header (identik dengan layouts/stitch-public) */
        .site-header {
            position: sticky; top: 0; z-index: 40;
            background: rgba(243, 244, 244, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(17, 18, 20, 0.08);
            font-family: var(--stitch-sans);
            color: #111214;
        }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 14px 28px; max-width: 1320px; margin: 0 auto; }
        .brand { display: inline-flex; align-items: center; gap: 10px; font-weight: 800; font-size: 16px; letter-spacing: -0.02em; color: #111214; white-space: nowrap; text-decoration: none; }
        .brand img { height: 34px; width: 34px; object-fit: contain; border-radius: 9px; background: #fff; padding: 2px; border: 1px solid rgba(17, 18, 20, 0.08); flex-shrink: 0; }
        .nav-links { display: flex; align-items: center; gap: 22px; font-size: 13.5px; font-weight: 500; color: #5b616e; }
        .nav-links a { white-space: nowrap; transition: color .15s; text-decoration: none; color: inherit; }
        .nav-links a:hover, .nav-links a.active { color: #111214; font-weight: 700; }
        .topbar-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .mobile-toggle {
            display: none; align-items: center; justify-content: center;
            width: 40px; height: 40px; border-radius: 12px;
            border: 1px solid rgba(17, 18, 20, 0.14); background: #fff; color: #111214; cursor: pointer;
        }
        .mobile-menu { border-top: 1px solid rgba(17, 18, 20, 0.08); background: #fff; padding: 14px 20px 18px; }
        .mobile-menu[hidden] { display: none; }
        .mobile-nav-links { display: flex; flex-direction: column; gap: 4px; }
        .mobile-nav-links a { padding: 10px 12px; border-radius: 12px; font-size: 14px; font-weight: 500; color: #5b616e; text-decoration: none; }
        .mobile-nav-links a:hover, .mobile-nav-links a.active { background: #f3f4f4; color: #111214; font-weight: 700; }
        .mobile-actions { display: flex; gap: 10px; margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(17, 18, 20, 0.08); }

        .btn-dark { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 18px; border-radius: 999px; border: 0; background: #111214; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; transition: background .2s; white-space: nowrap; text-decoration: none; }
        .btn-dark:hover { background: #2544fa; }
        .btn-light { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 9px 16px; border-radius: 999px; border: 1px solid rgba(17, 18, 20, 0.14); background: #fff; color: #111214; font-size: 12.5px; font-weight: 600; cursor: pointer; white-space: nowrap; text-decoration: none; }
        .btn-light:hover { border-color: #111214; }
        .eyebrow { font-size: 11.5px; font-weight: 700; color: var(--blue); text-transform: uppercase; letter-spacing: 0.06em; margin: 0 0 8px; }
        .h1 { margin: 0 0 12px; font-family: var(--stitch-serif); font-size: clamp(32px, 4vw, 50px); line-height: 1.08; }
        .card-white { background: #fff; border-radius: 24px; padding: 26px; border: 1px solid var(--line); }
        .field { width: 100%; padding: 11px 14px; border-radius: 12px; border: 1px solid var(--line-s); background: var(--soft); font-size: 13.5px; color: var(--ink); }
        .field:focus { outline: 2px solid var(--blue); border-color: transparent; background: #fff; }

        /* Unified Dark Footer (identik dengan layouts/stitch-public) */
        .footer { background: #0a0a0a; color: #f4f6fa; border-top: 1px solid rgba(255, 255, 255, 0.08); padding: 56px 0 32px; margin-top: 64px; font-family: var(--stitch-sans); }
        .footer-top { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1.1fr; gap: 36px; padding-bottom: 36px; border-bottom: 1px solid rgba(255, 255, 255, 0.12); }
        .footer-brand-row { display: inline-flex; align-items: center; gap: 12px; font-family: var(--stitch-serif); font-weight: 700; font-size: 19px; color: #fff; }
        .footer-brand-row img { height: 36px; width: 36px; object-fit: contain; background: #fff; padding: 4px; border-radius: 10px; }
        .footer-desc { margin: 12px 0 0; font-size: 13px; line-height: 1.6; color: rgba(244, 246, 250, 0.7); max-width: 300px; }
        .footer-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
        .footer-badge-pill { padding: 5px 11px; border-radius: 999px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14); font-size: 11px; font-weight: 600; color: rgba(244, 246, 250, 0.88); }
        .footer-col h4 { margin: 0 0 14px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #fff; }
        .footer-col ul { margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 13px; color: rgba(244, 246, 250, 0.72); }
        .footer-col a { color: inherit; text-decoration: none; }
        .footer-col a:hover { color: #fff; }
        .footer-bottom { padding-top: 22px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; font-size: 12px; color: rgba(244, 246, 250, 0.58); }
        .footer-bottom-links { display: flex; flex-wrap: wrap; gap: 18px; }
        .footer-bottom-links a { color: inherit; text-decoration: none; }
        .footer-bottom-links a:hover { color: #fff; }

        @media (max-width: 960px) {
            .nav-links, .topbar-actions { display: none; }
            .mobile-toggle { display: inline-flex; }
            .footer-top { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .topbar { padding: 12px 18px; }
            .brand { font-size: 14.5px; }
            .wrap { padding: 0 18px; }
            .footer-top { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    <header x-data="{ mobileMenuOpen: false }" class="site-header">
        <div class="topbar">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ $logoUrl }}" onerror="this.onerror=null;this.src='{{ $logoFallback }}';" alt="Logo Aqila Persada Bimbel">
                <span>Aqila Persada Bimbel</span>
            </a>

            <nav class="nav-links" aria-label="Navigasi Publik">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('program') }}" class="{{ request()->routeIs('program') ? 'active' : '' }}">Program</a>
                <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') ? 'active' : '' }}">Katalog Paket</a>
                <a href="{{ route('live-gps') }}" class="{{ request()->routeIs('live-gps') ? 'active' : '' }}">Live GPS</a>
                <a href="{{ route('alur-sistem') }}" class="{{ request()->routeIs('alur-sistem') ? 'active' : '' }}">Alur Sistem</a>
                <a href="{{ route('konsultasi') }}" class="{{ request()->routeIs('konsultasi') ? 'active' : '' }}">Konsultasi</a>
            </nav>

            <div class="topbar-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-dark">Dashboard ↗</a>
                @else
                    <a href="{{ route('login') }}" class="btn-light">Masuk</a>
                    <a href="{{ route('katalog') }}" class="btn-dark">Daftar Paket ↗</a>
                @endauth
            </div>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                class="mobile-toggle"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-label="Buka menu navigasi"
            >
                <svg x-show="!mobileMenuOpen" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M6 6l12 12M6 18L18 6" stroke-linecap="round" />
                </svg>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-cloak x-transition.opacity.duration.150ms class="mobile-menu">
            <nav class="mobile-nav-links" aria-label="Navigasi Mobile">
                <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('program') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('program') ? 'active' : '' }}">Program</a>
                <a href="{{ route('katalog') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('katalog') ? 'active' : '' }}">Katalog Paket</a>
                <a href="{{ route('live-gps') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('live-gps') ? 'active' : '' }}">Live GPS</a>
                <a href="{{ route('alur-sistem') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('alur-sistem') ? 'active' : '' }}">Alur Sistem</a>
                <a href="{{ route('konsultasi') }}" @click="mobileMenuOpen = false" class="{{ request()->routeIs('konsultasi') ? 'active' : '' }}">Konsultasi</a>
            </nav>
            <div class="mobile-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-dark" style="width:100%;">Dashboard ↗</a>
                @else
                    <a href="{{ route('login') }}" class="btn-light" style="flex:1;">Masuk</a>
                    <a href="{{ route('katalog') }}" class="btn-dark" style="flex:1;">Daftar Paket ↗</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="w-full">
        {{ $slot }}
    </main>

    <footer class="footer">
        <div class="wrap">
            <div class="footer-top">
                <div>
                    <div class="footer-brand-row">
                        <img src="{{ $logoUrl }}" onerror="this.onerror=null;this.src='{{ $logoFallback }}';" alt="Logo Aqila Persada Bimbel">
                        <span>Aqila Persada Bimbel</span>
                    </div>
                    <p class="footer-desc">Pendampingan belajar TK, SD, dan SMP dengan mentor tersertifikasi, Live GPS kedatangan, dan rapor LMS rutin.</p>
                    <div class="footer-badges">
                        <span class="footer-badge-pill">HomeVisit Semarang</span>
                        <span class="footer-badge-pill">Escrow 24 Jam</span>
                        <span class="footer-badge-pill">Xendit Verified</span>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Program Belajar</h4>
                    <ul>
                        <li><a href="{{ route('program') }}">TK &middot; Calistung Menyenangkan</a></li>
                        <li><a href="{{ route('program') }}">SD &middot; Paham Konsep</a></li>
                        <li><a href="{{ route('program') }}">SMP &middot; Persiapan AKM</a></li>
                        <li><a href="{{ route('katalog') }}">Katalog Paket Lengkap</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Layanan &amp; Sistem</h4>
                    <ul>
                        <li><a href="{{ route('live-gps') }}">Live GPS Mentor</a></li>
                        <li><a href="{{ route('alur-sistem') }}">Alur Pendaftaran</a></li>
                        <li><a href="{{ route('konsultasi') }}">Konsultasi Akademik</a></li>
                        <li><a href="{{ route('mentor.register') }}">Daftar Mitra Pengajar</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Kontak Semarang</h4>
                    <ul>
                        <li>Pedurungan &amp; Tembalang, Kota Semarang</li>
                        <li>Senin &ndash; Sabtu &middot; 08.00 &ndash; 20.00 WIB</li>
                        <li>WhatsApp: +62 812-3456-7890</li>
                        <li><a href="{{ route('login') }}" style="color:#fff;font-weight:600;">Masuk Portal &rarr;</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} Aqila Persada Bimbel Semarang. Seluruh hak cipta dilindungi.</span>
                <div class="footer-bottom-links">
                    <a href="{{ route('login') }}">Portal Siswa</a>
                    <a href="{{ route('staf.admin') }}">Panel Admin</a>
                    <a href="{{ route('staf.mentor.index') }}">Panel Mentor</a>
                </div>
            </div>
        </div>
    </footer>

    @fluxScripts
    @stack('scripts')
</body>
</html>
