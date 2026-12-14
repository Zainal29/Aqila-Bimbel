@php
    $logoUrl = 'https://lh3.googleusercontent.com/aida/ALJJyrAeYh4vco2-5OelAeB0Y8x2Xg-sVWj6zoX67CoPORWbGMRa-JTvsAvrLylEsxoElp6LydABbiH8ezi57Decoe73JviOz8aKKoqTWml92braTCVAuX0AN4-ek8psa-yysYd1Zg5wObtwE1zXmMSPm11qF9XvZ6MMqjexMT0ZFMgWIPQy-ca4DJcyzqqGOnMjjL-PSSenx9u_tBNrPxxIX_Coq37m_2sbXz7ynBBiOvRVTdGIelccEz_OsvH0cvU';
    $logoFallback = asset('storage/aqila2.jpeg');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal — Bimbel Aqila Persada Semarang' }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f3f4f4; --surface: #ffffff; --surface-soft: #f7f8f9; --ink: #111214;
            --dim: #5b616e; --muted: #8a909d; --line: rgba(17, 18, 20, 0.08); --line-strong: rgba(17, 18, 20, 0.14);
            --coral: #fb5c38; --blue: #2544fa; --emerald: #0fa971; --lime: #c7f253; --pink: #ff6bbd; --amber: #fcd34d;
            --serif: "Playfair Display", Georgia, serif; --sans: "Plus Jakarta Sans", system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; background: var(--bg); color: var(--ink); font-family: var(--sans); -webkit-font-smoothing: antialiased; overflow-x: clip; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font-family: inherit; color: inherit; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .dash-layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 264px; flex-shrink: 0; background: #0a0a0a; color: #f4f6fa;
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 22px 16px; border-right: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sb-brand { display: flex; align-items: center; gap: 10px; padding: 6px 10px 18px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); margin-bottom: 16px; }
        .sb-brand img { height: 36px; width: 36px; object-fit: contain; background: #fff; padding: 4px; border-radius: 10px; }
        .sb-brand-text strong { display: block; font-family: var(--serif); font-size: 16px; color: #fff; }
        .sb-brand-text span { font-size: 11px; color: rgba(244, 246, 250, 0.65); }
        .sb-section-label { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(244, 246, 250, 0.45); padding: 8px 12px 6px; }
        .sb-nav { display: flex; flex-direction: column; gap: 4px; }
        .sb-item { display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; border-radius: 12px; font-size: 13px; font-weight: 500; color: rgba(244, 246, 250, 0.78); transition: background .2s; }
        .sb-item:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .sb-item.active { background: var(--blue); color: #fff; font-weight: 600; }
        .main-area { flex: 1; min-width: 0; padding: 28px 34px; max-width: 100%; overflow-x: clip; }
        .topbar-portal { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
        .h1-portal { margin: 0; font-family: var(--serif); font-size: clamp(26px, 3vw, 34px); }
        .card { background: var(--surface); border-radius: 22px; padding: 24px; border: 1px solid var(--line); }
        .badge { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge-blue { background: rgba(37, 68, 250, .12); color: var(--blue); }
        .badge-emerald { background: rgba(15, 169, 113, .12); color: var(--emerald); }
        .badge-coral { background: rgba(251, 92, 56, .12); color: var(--coral); }
        .btn-primary { padding: 10px 18px; border-radius: 999px; border: 0; background: var(--ink); color: #fff; font-size: 12.5px; font-weight: 600; cursor: pointer; }
        .btn-primary:hover { background: var(--blue); }
        .btn-outline { padding: 9px 16px; border-radius: 999px; border: 1px solid var(--line-strong); background: #fff; font-size: 12.5px; font-weight: 600; cursor: pointer; }
        .field { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--line-strong); background: var(--surface-soft); font-size: 13px; }
        .alert-ok { padding: 12px 16px; border-radius: 14px; background: rgba(15, 169, 113, .12); border: 1px solid rgba(15, 169, 113, .3); color: #065f46; font-size: 13px; margin-bottom: 18px; }
        .alert-err { padding: 12px 16px; border-radius: 14px; background: rgba(251, 92, 56, .12); border: 1px solid rgba(251, 92, 56, .3); color: #9a3412; font-size: 13px; margin-bottom: 18px; }
        @media (max-width: 900px) {
            .dash-layout { flex-direction: column; }
            .sidebar { width: 100%; min-height: auto; padding: 16px; }
            .main-area { padding: 20px 16px; }
        }
    </style>
</head>
<body>
    <div class="dash-layout">
        <aside class="sidebar">
            <div>
                <a href="{{ route('home') }}" class="sb-brand">
                    <img src="{{ $logoUrl }}" onerror="this.onerror=null;this.src='{{ $logoFallback }}';" alt="Logo Bimbel Aqila">
                    <div class="sb-brand-text">
                        <strong>Aqila Persada</strong>
                        <span>{{ $portalRole ?? 'Portal' }}</span>
                    </div>
                </a>

                <div class="sb-section-label">Menu Utama</div>
                <nav class="sb-nav">
                    {{ $sidebar ?? '' }}
                </nav>
            </div>

            <div style="border-top:1px solid rgba(255,255,255,0.1);padding-top:14px;margin-top:20px;">
                <div style="font-size:12.5px;font-weight:600;margin-bottom:4px;">{{ auth()->user()->name }}</div>
                <div style="font-size:11px;color:rgba(244,246,250,0.6);margin-bottom:12px;">{{ auth()->user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="width:100%;padding:9px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:rgba(255,255,255,0.06);color:#fff;font-size:12px;font-weight:600;cursor:pointer;">
                        Keluar Akun
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            @if (session('status'))
                <div class="alert-ok">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-err">{{ $errors->first() }}</div>
            @endif
            {{ $slot }}
        </div>
    </div>
</body>
</html>

