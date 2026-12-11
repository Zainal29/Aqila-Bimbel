<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title') | Bimbel Aqila Semarang</title>
    <style>
        :root {
            --bg: #0A0C10;
            --surface: #11151C;
            --ink: #F3F1EC;
            --dim: rgba(243, 241, 236, 0.72);
            --line: rgba(243, 241, 236, 0.14);
            --blue: #38BDF8;
            --on-blue: #06131E;
            --blue-soft: rgba(56, 189, 248, 0.12);
            --blue-line: rgba(56, 189, 248, 0.35);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100svh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: radial-gradient(circle at 50% 25%, rgba(56, 189, 248, 0.14), transparent 55%), var(--bg);
            color: var(--ink);
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 520px;
            padding: 36px 32px;
            border-radius: 16px;
            border: 1px solid var(--line);
            background: var(--surface);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.45);
        }
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 9999px;
            border: 1px solid var(--blue-line);
            background: var(--blue-soft);
            color: var(--blue);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        h1 {
            margin: 18px 0 10px;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -0.02em;
            line-height: 1.25;
        }
        p {
            margin: 0 0 26px;
            color: var(--dim);
            font-size: 14.5px;
            line-height: 1.6;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            border-radius: 10px;
            background: var(--blue);
            color: var(--on-blue);
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border-radius: 10px;
            border: 1px solid var(--line);
            color: var(--ink);
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            background: transparent;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <main class="card">
        <span class="badge">HTTP @yield('code') &bull; Bimbel Aqila</span>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn-primary">Kembali ke Beranda</a>
            <button type="button" onclick="history.back()" class="btn-secondary">Halaman Sebelumnya</button>
        </div>
    </main>
</body>
</html>