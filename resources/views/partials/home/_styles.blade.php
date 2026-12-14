<style>
    :root {
        --bg: #0a0a0b;
        --surface: #121215;
        --surface-2: #18181c;
        --pane-bg: #0e0e11;
        --footer-bg: #070708;
        --map-bg: #09090b;
        --ink: #f2efe9;
        --dim: rgba(242, 239, 233, .58);
        --line: rgba(242, 239, 233, .14);
        --amber: #38bdf8;
        --emerald: #34d399;
        --blue: #38bdf8;
        --blue-deep: #0ea5e9;
        --blue-soft: rgba(56, 189, 248, .12);
        --blue-line: rgba(56, 189, 248, .38);
        --nav-pill-bg: rgba(255, 255, 255, .04);
        --motif-dot: rgba(148, 163, 184, .14);
        --sans: "Inter Tight", system-ui, -apple-system, sans-serif;
    }

    [data-theme="light"] {
        --bg: #f9f8f6;
        --surface: #ffffff;
        --surface-2: #f1f5f9;
        --pane-bg: #f4f6f9;
        --footer-bg: #f2f4f7;
        --map-bg: #eef4fa;
        --ink: #0a0a0b;
        --dim: rgba(10, 10, 11, .68);
        --line: rgba(10, 10, 11, .16);
        --amber: #0284c7;
        --emerald: #059669;
        --blue: #0284c7;
        --blue-deep: #0369a1;
        --blue-soft: rgba(2, 132, 199, .10);
        --blue-line: rgba(2, 132, 199, .38);
        --nav-pill-bg: rgba(255, 255, 255, .85);
        --motif-dot: rgba(56, 189, 248, .34);
    }

    .aqila-landing * {
        box-sizing: border-box;
    }

    .aqila-landing {
        margin: 0;
        overflow-x: clip;
        background: var(--bg);
        color: var(--ink);
        font-family: var(--sans);
        -webkit-font-smoothing: antialiased;
    }

    .aqila-landing a {
        color: inherit;
        text-decoration: none;
    }

    .aqila-landing button {
        font-family: inherit;
        color: inherit;
    }

    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }

    /* =====================================================================
       1. HERO SECTION
       ===================================================================== */
    .hero {
        position: relative;
        height: 100svh;
        min-height: 680px;
        max-height: 1040px;
        overflow: hidden;
        isolation: isolate;
        background: var(--bg);
    }

    .light {
        position: absolute;
        inset: 0;
        z-index: 0;
        background:
            radial-gradient(circle at 50% 36%, rgba(56, 189, 248, .22) 0%, transparent 44%),
            radial-gradient(circle at 14% 72%, rgba(52, 211, 153, .14) 0%, transparent 42%),
            radial-gradient(circle at 86% 24%, rgba(56, 189, 248, .12) 0%, transparent 38%),
            radial-gradient(circle at 50% 36%, transparent 150px, rgba(56, 189, 248, .14) 151px, transparent 152px),
            radial-gradient(circle at 50% 36%, transparent 250px, rgba(56, 189, 248, .09) 251px, transparent 252px),
            radial-gradient(circle at 50% 36%, transparent 360px, rgba(52, 211, 153, .07) 361px, transparent 362px),
            radial-gradient(circle, var(--motif-dot) 1px, transparent 1px) 0 0 / 28px 28px,
            radial-gradient(80% 70% at 50% 40%, #1a1a1c 0%, #0a0a0b 70%);
    }

    [data-theme="light"] .light {
        background:
            radial-gradient(circle at 50% 36%, rgba(56, 189, 248, .22) 0%, transparent 46%),
            radial-gradient(circle at 14% 72%, rgba(16, 185, 129, .14) 0%, transparent 42%),
            radial-gradient(circle at 50% 36%, transparent 150px, rgba(2, 132, 199, .14) 151px, transparent 152px),
            radial-gradient(circle at 50% 36%, transparent 250px, rgba(2, 132, 199, .09) 251px, transparent 252px),
            radial-gradient(circle, rgba(56, 189, 248, .20) 1px, transparent 1px) 0 0 / 28px 28px,
            radial-gradient(85% 75% at 50% 42%, #ffffff 0%, #eef5fb 78%);
    }

    .stage {
        position: absolute;
        z-index: 1;
        left: 0;
        right: 0;
        top: 26%;
        height: 30%;
        perspective: 1000px;
        perspective-origin: 50% 50%;
    }

    .band {
        position: absolute;
        inset: 0;
        transform-style: preserve-3d;
        will-change: transform;
    }

    .orbit-card {
        position: absolute;
        left: 50%;
        top: 50%;
        margin: 0;
        width: clamp(160px, 16vw, 270px);
        aspect-ratio: 3 / 2;
        border-radius: 12px;
        overflow: hidden;
        background: #151517;
        border: 1px solid rgba(56, 189, 248, .28);
        box-shadow: 0 24px 50px rgba(0, 0, 0, .55);
        backface-visibility: hidden;
        will-change: transform, opacity;
        padding: 14px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    [data-theme="light"] .orbit-card {
        background: #0f172a;
        box-shadow: 0 20px 40px rgba(15, 23, 42, .16);
    }

    .orbit-card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(56, 189, 248, .08), rgba(10, 10, 11, .88) 100%);
        pointer-events: none;
    }

    .card-meta {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-top: auto;
    }

    .card-tag {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #38bdf8;
    }

    .card-title {
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.3;
        color: #f2efe9;
    }

    .fig {
        position: absolute;
        z-index: 2;
        left: 50%;
        bottom: 0;
        height: 80svh;
        max-height: 820px;
        aspect-ratio: 1 / 1;
        translate: -50% 0;
        pointer-events: none;
    }

    .fig img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: contain;
        object-position: center bottom;
        filter:
            drop-shadow(0 0 18px rgba(56, 189, 248, .22))
            drop-shadow(0 24px 40px rgba(0, 0, 0, .65));
    }

    [data-theme="light"] .fig img {
        filter:
            drop-shadow(0 12px 24px rgba(15, 23, 42, .22))
            drop-shadow(0 20px 42px rgba(15, 23, 42, .28));
    }

    .grade {
        position: absolute;
        inset: 0;
        z-index: 4;
        pointer-events: none;
        background:
            linear-gradient(180deg, rgba(10, 10, 11, 0) 62%, rgba(10, 10, 11, .78) 86%, #0a0a0b 100%),
            radial-gradient(120% 90% at 50% 40%, rgba(0, 0, 0, 0) 55%, rgba(0, 0, 0, .55) 100%);
    }

    [data-theme="light"] .grade {
        background:
            linear-gradient(180deg, rgba(249, 248, 246, 0) 62%, rgba(249, 248, 246, .84) 86%, #f9f8f6 100%),
            radial-gradient(120% 90% at 50% 40%, rgba(255, 255, 255, 0) 62%, rgba(17, 24, 39, .06) 100%);
    }

    .nav {
        position: absolute;
        z-index: 6;
        top: 0;
        left: 0;
        right: 0;
        display: grid;
        grid-template-columns: 1fr auto auto auto;
        align-items: center;
        gap: 32px;
        padding: 24px 4vw;
        font-size: 13px;
    }

    .logo {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        font-weight: 600;
        font-size: 18px;
        letter-spacing: -.02em;
    }

    .logo i {
        font-style: normal;
        color: var(--amber);
    }

    .logo-badge {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--blue-soft);
        border: 1px solid var(--blue-line);
        color: var(--blue);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 15px;
    }

    .facts {
        display: flex;
        gap: 32px;
        margin: 0;
    }

    .facts dt {
        color: var(--dim);
        font-size: 11px;
        letter-spacing: .04em;
    }

    .facts dd {
        margin: 2px 0 0;
        font-weight: 500;
    }

    .links {
        display: flex;
        gap: 22px;
    }

    .links a {
        color: var(--dim);
        transition: color .2s;
    }

    .links a:hover {
        color: var(--ink);
    }

    .nav-actions {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .theme-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 99px;
        border: 1px solid var(--line);
        background: var(--nav-pill-bg);
        backdrop-filter: blur(8px);
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: border-color .2s, color .2s;
    }

    .theme-btn:hover {
        border-color: var(--blue);
        color: var(--blue);
    }

    .call {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 99px;
        border: 1px solid var(--line);
        background: var(--nav-pill-bg);
        backdrop-filter: blur(8px);
        font-weight: 500;
        transition: background .2s, color .2s;
    }

    .call:hover {
        background: var(--ink);
        color: var(--bg);
    }

    .intro {
        position: absolute;
        z-index: 6;
        left: 4vw;
        bottom: 5.5svh;
        width: min(580px, 46vw);
    }

    .kicker {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 16px;
        color: var(--dim);
        font-size: 12px;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .kicker i {
        width: 22px;
        height: 1px;
        background: var(--amber);
    }

    .intro h1 {
        margin: 0;
        font-weight: 500;
        font-size: clamp(36px, 4.2vw, 64px);
        line-height: 1.02;
        letter-spacing: -.04em;
    }

    .intro h1 em {
        display: block;
        font-style: normal;
        color: var(--amber);
    }

    .text {
        margin: 18px 0 0;
        max-width: 410px;
        color: var(--dim);
        font-size: 15px;
        line-height: 1.55;
    }

    .ctas {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-top: 24px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 13px 22px;
        border-radius: 99px;
        border: none;
        background: var(--ink);
        color: var(--bg);
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: background .2s, color .2s;
    }

    .btn:hover {
        background: var(--blue);
        color: #ffffff;
    }

    .ghost {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 20px;
        border-radius: 99px;
        border: 1px solid var(--line);
        background: var(--nav-pill-bg);
        backdrop-filter: blur(8px);
        font-size: 14px;
        cursor: pointer;
        transition: border-color .2s;
    }

    .ghost:hover {
        border-color: var(--blue);
    }

    .stats {
        position: absolute;
        z-index: 6;
        right: 4vw;
        bottom: 6.5svh;
        width: 245px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .stats li {
        display: grid;
        grid-template-columns: 92px 1fr;
        align-items: baseline;
        padding: 14px 0;
        border-top: 1px solid var(--line);
    }

    .stats li:last-child {
        border-bottom: 1px solid var(--line);
    }

    .stats b {
        font-weight: 500;
        font-size: 24px;
        letter-spacing: -.04em;
    }

    .stats span {
        color: var(--dim);
        font-size: 12px;
        line-height: 1.35;
    }

    /* =====================================================================
       2. SECTION KEUNGGULAN (1PX HAIRLINE ARCHITECTURAL MATRIX)
       ===================================================================== */
    .wrap {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 4vw;
        position: relative;
        z-index: 2;
    }

    .sec {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 88px 0;
        border-top: 1px solid var(--line);
        background-color: var(--bg);
        background-image:
            radial-gradient(circle at 88% 14%, rgba(56, 189, 248, .15) 0%, transparent 44%),
            radial-gradient(circle at 10% 84%, rgba(52, 211, 153, .11) 0%, transparent 42%),
            radial-gradient(circle, var(--motif-dot) 1px, transparent 1px);
        background-size: 100% 100%, 100% 100%, 28px 28px;
    }

    .sec-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 40px;
    }

    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--blue);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .eyebrow::before {
        content: "";
        width: 18px;
        height: 1px;
        background: var(--blue);
    }

    .sec-title {
        margin: 0;
        font-size: clamp(26px, 3.2vw, 42px);
        font-weight: 500;
        letter-spacing: -.035em;
        line-height: 1.08;
        max-width: 620px;
    }

    .sec-desc {
        margin: 0;
        color: var(--dim);
        font-size: 14.5px;
        line-height: 1.6;
        max-width: 480px;
    }

    .matrix-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        border: 1px solid var(--line);
        border-radius: 14px;
        background: var(--surface);
        overflow: hidden;
    }

    .matrix-cell {
        padding: 30px 28px;
        border-right: 1px solid var(--line);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 22px;
        transition: background .2s;
    }

    .matrix-cell:last-child {
        border-right: none;
    }

    .matrix-cell:hover {
        background: rgba(56, 189, 248, .05);
    }

    .cell-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .num-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--blue-soft);
        color: var(--blue);
        font-weight: 600;
        font-size: 13px;
        border: 1px solid var(--blue-line);
    }

    .erd-chip {
        font-size: 10.5px;
        letter-spacing: .06em;
        padding: 4px 9px;
        border-radius: 6px;
        background: var(--nav-pill-bg);
        border: 1px solid var(--line);
        color: var(--dim);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .matrix-cell h3 {
        margin: 18px 0 8px;
        font-size: 18px;
        font-weight: 500;
        letter-spacing: -.02em;
    }

    .matrix-cell p {
        margin: 0;
        color: var(--dim);
        font-size: 13.5px;
        line-height: 1.6;
    }

    .cell-foot {
        padding-top: 14px;
        border-top: 1px dashed var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 11.5px;
        color: var(--dim);
    }

    .cell-foot strong {
        color: var(--blue);
        font-weight: 500;
    }

    @media (max-width: 1100px) {
        .facts {
            display: none;
        }
        .nav {
            grid-template-columns: 1fr auto auto;
        }
    }

    @media (max-width: 760px) {
        .hero {
            min-height: 740px;
        }
        .nav {
            grid-template-columns: 1fr auto;
            padding: 18px 20px;
            gap: 12px;
        }
        .links {
            display: none;
        }
        .stage {
            top: 18%;
            height: 22%;
            perspective: 600px;
        }
        .orbit-card {
            width: 140px;
            padding: 10px;
        }
        .fig {
            height: 54svh;
            bottom: 34svh;
        }
        .intro {
            left: 20px;
            right: 20px;
            width: auto;
            bottom: 32px;
        }
        .intro h1 {
            font-size: 38px;
        }
        .stats {
            display: none;
        }
        .matrix-3 {
            grid-template-columns: 1fr;
        }
        .matrix-cell {
            border-right: none;
            border-bottom: 1px solid var(--line);
        }
        .matrix-cell:last-child {
            border-bottom: none;
        }
        .sec {
            padding: 64px 0;
        }
    }
</style>