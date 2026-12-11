@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;1,9..144,400&family=Inter+Tight:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --bg: #0A0C10;
        --surface: #11151C;
        --surface-2: #171D26;
        --pane-bg: #0E1218;
        --map-bg: #0B0F15;
        --nav-pill-bg: rgba(243, 241, 236, 0.05);
        --ink: #F3F1EC;                 /* contrast on --bg: 17.6:1 (AAA) */
        --dim: rgba(243, 241, 236, 0.72); /* contrast on --bg: 10.4:1 (AAA) */
        --line: rgba(243, 241, 236, 0.14);
        --blue: #38BDF8;
        --on-blue: #06131E;             /* contrast on #38BDF8: 10.2:1 (AAA) */
        --blue-soft: rgba(56, 189, 248, 0.12);
        --blue-line: rgba(56, 189, 248, 0.35);
        --emerald: #34D399;
        --emerald-soft: rgba(52, 211, 153, 0.12);
        --font-display: 'Fraunces', Georgia, serif;
        --font-sans: 'Inter Tight', system-ui, sans-serif;
    }

    [data-theme="light"] {
        --bg: #F8F7F4;                  /* warm paper */
        --surface: #FFFFFF;
        --surface-2: #F1F5F9;
        --pane-bg: #F4F7FA;
        --map-bg: #EDF2F7;
        --nav-pill-bg: #F1F5F9;
        --ink: #0F172A;                 /* contrast on --bg: 16.5:1 (AAA) */
        --dim: #475569;                 /* contrast on --bg: 6.9:1 (AA+) */
        --line: rgba(15, 23, 42, 0.14);
        --blue: #0369A1;
        --on-blue: #FFFFFF;             /* contrast on #0369A1: 5.9:1 (AA) */
        --blue-soft: rgba(3, 105, 161, 0.08);
        --blue-line: rgba(3, 105, 161, 0.30);
        --emerald: #047857;
        --emerald-soft: rgba(4, 120, 87, 0.10);
    }

    body {
        font-family: var(--font-sans);
        background: var(--bg);
        color: var(--ink);
    }

    .aq-display {
        font-family: var(--font-display);
        font-variation-settings: "opsz" 72;
        letter-spacing: -0.025em;
    }

    /* === HERO 3D STAGE & ATMOSPHERIC DEPTH === */
    .aq-hero {
        position: relative;
        height: 100svh;
        min-height: 660px;
        overflow: hidden;
        isolation: isolate;
        background: var(--bg);
    }

    .aq-hero-light {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background:
            radial-gradient(circle at 50% 36%, rgba(56, 189, 248, 0.20) 0%, transparent 44%),
            radial-gradient(circle at 14% 72%, rgba(52, 211, 153, 0.13) 0%, transparent 42%),
            radial-gradient(circle at 86% 24%, rgba(56, 189, 248, 0.11) 0%, transparent 38%),
            radial-gradient(circle at 50% 36%, transparent 150px, rgba(56, 189, 248, 0.14) 151px, transparent 152px),
            radial-gradient(circle at 50% 36%, transparent 250px, rgba(56, 189, 248, 0.09) 251px, transparent 252px),
            radial-gradient(circle at 50% 36%, transparent 360px, rgba(52, 211, 153, 0.07) 361px, transparent 362px),
            radial-gradient(circle, rgba(243, 241, 236, 0.12) 1px, transparent 1px) 0 0 / 28px 28px;
    }

    [data-theme="light"] .aq-hero-light {
        background:
            radial-gradient(circle at 50% 36%, rgba(3, 105, 161, 0.16) 0%, transparent 46%),
            radial-gradient(circle at 14% 72%, rgba(4, 120, 87, 0.12) 0%, transparent 42%),
            radial-gradient(circle at 50% 36%, transparent 150px, rgba(3, 105, 161, 0.14) 151px, transparent 152px),
            radial-gradient(circle at 50% 36%, transparent 250px, rgba(3, 105, 161, 0.08) 251px, transparent 252px),
            radial-gradient(circle, rgba(15, 23, 42, 0.14) 1px, transparent 1px) 0 0 / 28px 28px;
    }

    .aq-stage {
        position: absolute;
        z-index: 1;
        left: 0;
        right: 0;
        top: 24%;
        height: 32%;
        perspective: 1000px;
        perspective-origin: 50% 50%;
        cursor: grab;
    }
    .aq-stage:active { cursor: grabbing; }

    .aq-band {
        position: absolute;
        inset: 0;
        transform-style: preserve-3d;
        will-change: transform;
    }

    .aq-card {
        position: absolute;
        left: 50%;
        top: 50%;
        width: clamp(160px, 16.5vw, 270px);
        aspect-ratio: 3 / 2;
        margin: 0;
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid var(--blue-line);
        background: linear-gradient(160deg, var(--surface-2) 0%, var(--surface) 100%);
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.45);
        backface-visibility: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        will-change: transform, opacity;
        transition: border-color 200ms cubic-bezier(0.2, 0, 0, 1);
    }
    [data-theme="light"] .aq-card {
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.10);
    }
    .aq-card-tag {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--blue);
    }
    .aq-card-title {
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.3;
        color: var(--ink);
    }

    .aq-fig {
        position: absolute;
        z-index: 2;
        left: 50%;
        bottom: 0;
        height: 82svh;
        aspect-ratio: 1 / 1;
        transform: translate3d(-50%, 0, 0);
        pointer-events: none;
        will-change: transform;
    }
    .aq-fig img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center bottom;
        filter: drop-shadow(0 0 28px rgba(56, 189, 248, 0.22)) drop-shadow(0 24px 40px rgba(0, 0, 0, 0.65));
    }
    [data-theme="light"] .aq-fig img {
        filter: drop-shadow(0 16px 32px rgba(15, 23, 42, 0.22));
    }

    .aq-grade {
        position: absolute;
        inset: 0;
        z-index: 4;
        pointer-events: none;
        background:
            linear-gradient(180deg, rgba(10, 12, 16, 0) 60%, rgba(10, 12, 16, 0.78) 86%, var(--bg) 100%),
            radial-gradient(120% 90% at 50% 40%, transparent 55%, rgba(0, 0, 0, 0.45) 100%);
    }
    [data-theme="light"] .aq-grade {
        background:
            linear-gradient(180deg, rgba(248, 247, 244, 0) 60%, rgba(248, 247, 244, 0.84) 86%, var(--bg) 100%),
            radial-gradient(120% 90% at 50% 40%, transparent 62%, rgba(15, 23, 42, 0.05) 100%);
    }

    .aq-intro {
        position: absolute;
        z-index: 6;
        left: 4vw;
        bottom: 5.5svh;
        width: min(580px, 46vw);
    }
    .aq-kicker {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 14px;
        color: var(--dim);
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }
    .aq-kicker i { width: 22px; height: 1px; background: var(--blue); }
    .aq-intro h1 {
        margin: 0;
        font-weight: 400;
        font-size: clamp(36px, 4.2vw, 62px);
        line-height: 1.03;
    }
    .aq-intro h1 em { display: block; color: var(--blue); }
    .aq-intro-text {
        margin: 18px 0 0;
        max-width: 420px;
        color: var(--dim);
        font-size: 15px;
        line-height: 1.55;
    }

    .aq-hero-stats {
        position: absolute;
        z-index: 6;
        right: 4vw;
        bottom: 6.5svh;
        width: 245px;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .aq-hero-stats li {
        display: grid;
        grid-template-columns: 92px 1fr;
        align-items: baseline;
        padding: 13px 0;
        border-top: 1px solid var(--line);
    }
    .aq-hero-stats li:last-child { border-bottom: 1px solid var(--line); }
    .aq-hero-stats b { font-weight: 500; font-size: 23px; letter-spacing: -0.03em; color: var(--ink); }
    .aq-hero-stats span { color: var(--dim); font-size: 12px; line-height: 1.35; }

    /* === SECTION HAIRLINE TOKENS & REVEAL MOTION === */
    .aq-sec {
        position: relative;
        overflow: hidden;
        border-top: 1px solid var(--line);
        background: var(--bg);
    }
    .aq-sec-even { background: var(--pane-bg); }
    .aq-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--blue);
        font-weight: 600;
    }
    .aq-eyebrow::before { content: ""; width: 18px; height: 1px; background: var(--blue); }
    .aq-num-badge {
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
    .aq-erd-chip {
        font-size: 10.5px;
        letter-spacing: 0.06em;
        padding: 4px 9px;
        border-radius: 6px;
        background: var(--nav-pill-bg);
        border: 1px solid var(--line);
        color: var(--dim);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }
    .aq-pill-live {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 13px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 500;
        background: var(--blue-soft);
        color: var(--blue);
        border: 1px solid var(--blue-line);
    }
    .aq-pill-live > span:first-child {
        animation: aq-pulse 1.8s cubic-bezier(0.2, 0, 0, 1) infinite;
    }
    @keyframes aq-pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.35; transform: scale(1.35); }
    }

    .aq-reveal {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 280ms cubic-bezier(0.2, 0, 0, 1), transform 280ms cubic-bezier(0.2, 0, 0, 1);
    }
    .aq-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* === LEAFLET DARK MODE HARMONIZATION === */
    .aq-leaflet-wrap .leaflet-tile-pane {
        filter: invert(100%) hue-rotate(180deg) brightness(92%) contrast(90%);
    }

    [data-theme="light"] .aq-leaflet-wrap .leaflet-tile-pane {
        filter: none;
    }

    .aq-leaflet-wrap .leaflet-control-attribution {
        background: rgba(10, 12, 16, 0.78) !important;
        color: rgba(243, 241, 236, 0.72) !important;
        font-size: 10px;
    }

    .aq-leaflet-wrap .leaflet-control-attribution a {
        color: #38BDF8 !important;
    }

    @media (max-width: 760px) {
        .aq-hero { min-height: 720px; }
        .aq-stage { top: 18%; height: 22%; perspective: 650px; }
        .aq-card { width: 132px; padding: 10px 12px; }
        .aq-fig { height: 56svh; bottom: 34svh; }
        .aq-intro { left: 20px; right: 20px; width: auto; bottom: 28px; }
        .aq-hero-stats { display: none; }
    }
    </style>
@endpush


<div>
    @once
        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
            crossorigin=""
        />
        <script
            src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""
        ></script>
    @endonce

    {{-- 1. HERO SECTION --}}

    {{-- 1. HERO SECTION --}}
    <section class="aq-hero" id="hero" aria-label="Bimbel Aqila Semarang â€” Bimbingan Belajar Privat &amp; Reguler">
        <div class="aq-hero-light" aria-hidden="true"></div>
        <div class="aq-stage" aria-hidden="true">
            <div class="aq-band" id="band"></div>
        </div>
        <div class="aq-fig" id="fig">
            <img src="{{ asset('storage/Mr. Anto.svg') }}" alt="Ilustrasi siswa dan mentor Bimbel Aqila Semarang" />
        </div>
        <div class="aq-grade" aria-hidden="true"></div>

        <div class="aq-intro">
            <p class="aq-kicker"><i aria-hidden="true"></i>Bimbel TK, SD &amp; SMP Semarang</p>
            <h1 class="aq-display">Belajar lebih terarah.<em class="italic">Mentor berpengalaman.</em></h1>
            <p class="aq-intro-text">
                Bimbingan belajar privat dan reguler dengan seleksi mentor ketat, pantauan kedatangan GPS, modul LMS terstruktur, dan laporan perkembangan rutin untuk orang tua.
            </p>
            <div class="mt-[26px] flex flex-wrap items-center gap-5">
                <a class="aq-btn-primary" href="{{ route('daftar') }}" wire:navigate>Daftar Sekarang<span aria-hidden="true">&rarr;</span></a>
                <a class="aq-link-inline" href="{{ route('program') }}" wire:navigate>Jelajahi Program <span aria-hidden="true">&#8599;</span></a>
            </div>
        </div>

        <ul class="aq-hero-stats tabular-nums">
            <li><b>1.500+</b><span>siswa aktif TK, SD &amp; SMP</span></li>
            <li><b>{{ max($activeMentorsCount ?? 85, 85) }}+</b><span>mentor lulus seleksi CV</span></li>
            <li><b>4.92&#9733;</b><span>dari 1.200+ ulasan orang tua</span></li>
        </ul>
    </section>

    {{-- 2. KEUNGGULAN BIMBEL AQILA --}}
    <section id="keunggulan" class="aq-sec py-16 sm:py-[88px]">
        <div class="relative z-[2] mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-[4vw]">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
                <div>
                    <span class="aq-eyebrow mb-2.5">Keunggulan Bimbel Aqila</span>
                    <h2 class="aq-display m-0 max-w-[620px] text-[clamp(28px,3.4vw,44px)] font-normal leading-[1.08] text-[var(--ink)]">
                        Dirancang untuk ketenangan orang tua dan kemajuan siswa.
                    </h2>
                </div>
                <p class="m-0 max-w-[460px] text-[14.5px] leading-[1.6] text-[var(--dim)]">
                    Setiap sesi dari pendaftaran, pemilihan mentor, pelacakan kedatangan HomeVisit, hingga rapor nilai terhubung rapi dalam satu sistem.
                </p>
            </div>

            <div class="grid overflow-hidden rounded-[14px] border border-[var(--line)] bg-[var(--surface)] md:grid-cols-3">
                <article class="flex flex-col justify-between gap-5 border-b border-[var(--line)] p-7 transition-colors duration-200 hover:bg-[var(--blue-soft)] md:border-b-0 md:border-r">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="aq-num-badge tabular-nums">01</span>
                            <span class="aq-erd-chip">TK &middot; SD &middot; SMP</span>
                        </div>
                        <h3 class="mt-5 mb-2 text-lg font-medium tracking-[-0.02em] text-[var(--ink)]">Seleksi &amp; Verifikasi CV Mentor</h3>
                        <p class="m-0 text-[13.5px] leading-[1.6] text-[var(--dim)]">
                            Setiap calon mentor wajib mengunggah CV, ijazah, menentukan bidang ajar TKâ€“SMP, serta radius layanan HomeVisit sebelum disetujui tim Admin.
                        </p>
                    </div>
                    <div class="flex items-center justify-between border-t border-dashed border-[var(--line)] pt-3.5 text-[11.5px] tabular-nums text-[var(--dim)]">
                        <span>Gerbang Verifikasi</span>
                        <strong class="font-medium text-[var(--blue)]">100% Lolos Seleksi</strong>
                    </div>
                </article>

                <article class="flex flex-col justify-between gap-5 border-b border-[var(--line)] p-7 transition-colors duration-200 hover:bg-[var(--blue-soft)] md:border-b-0 md:border-r">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="aq-num-badge tabular-nums">02</span>
                            <span class="aq-erd-chip">HOMEVISIT &middot; LIVE GPS</span>
                        </div>
                        <h3 class="mt-5 mb-2 text-lg font-medium tracking-[-0.02em] text-[var(--ink)]">Transparansi Ongkos &amp; Live GPS</h3>
                        <p class="m-0 text-[13.5px] leading-[1.6] text-[var(--dim)]">
                            Untuk kelas HomeVisit, ongkos transport dihitung transparan sesuai jarak koordinat dan orang tua dapat memantau perjalanan mentor hingga tiba.
                        </p>
                    </div>
                    <div class="flex items-center justify-between border-t border-dashed border-[var(--line)] pt-3.5 text-[11.5px] tabular-nums text-[var(--dim)]">
                        <span>Pantauan Orang Tua</span>
                        <strong class="font-medium text-[var(--blue)]">Real-Time Tracking</strong>
                    </div>
                </article>

                <article class="flex flex-col justify-between gap-5 p-7 transition-colors duration-200 hover:bg-[var(--blue-soft)]">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="aq-num-badge tabular-nums">03</span>
                            <span class="aq-erd-chip">MODUL LMS &middot; RAPOR</span>
                        </div>
                        <h3 class="mt-5 mb-2 text-lg font-medium tracking-[-0.02em] text-[var(--ink)]">Modul LMS, Presensi &amp; Rapor Rutin</h3>
                        <p class="m-0 text-[13.5px] leading-[1.6] text-[var(--dim)]">
                            Ringkasan materi, latihan soal, dokumentasi presensi tiap pertemuan, serta laporan perkembangan belajar PDF dikirim ke dashboard orang tua.
                        </p>
                    </div>
                    <div class="flex items-center justify-between border-t border-dashed border-[var(--line)] pt-3.5 text-[11.5px] tabular-nums text-[var(--dim)]">
                        <span>Evaluasi Berkala</span>
                        <strong class="font-medium text-[var(--blue)]">Laporan Resmi PDF</strong>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 3. SIMULASI PANTAU LIVE GPS & PRESENSI --}}
    <section id="live-tracking" class="aq-sec aq-sec-even py-16 sm:py-[88px]" x-data="{ step: 1 }">
        <div class="relative z-[2] mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-[4vw]">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
                <div>
                    <span class="aq-eyebrow mb-2.5">Pantauan Real-Time HomeVisit</span>
                    <h2 class="aq-display m-0 max-w-[620px] text-[clamp(28px,3.4vw,44px)] font-normal leading-[1.08] text-[var(--ink)]">
                        Pantau perjalanan mentor menuju rumah secara langsung.
                    </h2>
                </div>
                <p class="m-0 max-w-[460px] text-[14.5px] leading-[1.6] text-[var(--dim)]">
                    Simulasikan bagaimana status kedatangan mentor Bimbel Aqila diperbarui secara langsung ke layar orang tua.
                </p>
            </div>

            <div class="grid overflow-hidden rounded-2xl border border-[var(--line)] bg-[var(--surface)] lg:grid-cols-[1.25fr_0.85fr]">
                <div class="flex flex-col justify-between gap-5 border-b border-[var(--line)] p-6 sm:p-7 lg:border-b-0 lg:border-r">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-[var(--blue)]">
                                &bull; Sesi #5 &bull; HomeVisit Pedurungan
                            </span>
                            <h3 class="mt-1 text-lg font-medium text-[var(--ink)]">Rute HomeVisit: Pedurungan, Semarang</h3>
                        </div>
                        <span class="aq-pill-live" role="status" aria-live="polite">
                            <span class="size-[7px] rounded-full bg-current"></span>
                            <span x-text="step === 1 ? '1. Mentor Berangkat' : step === 2 ? '2. Dalam Perjalanan' : step === 3 ? '3. Tiba (< 200m)' : '4. Sesi Selesai'">1. Mentor Berangkat</span>
                        </span>
                    </div>

                    <div
                        wire:ignore
                        x-data="aqilaHeroMap(() => step)"
                        x-init="initMap()"
                        class="relative h-[240px] sm:h-[260px] overflow-hidden rounded-xl border border-[var(--line)] bg-[var(--map-bg)] z-0"
                    >
                        <div x-ref="canvas" class="h-full w-full"></div>
                    </div>

                    <div class="grid overflow-hidden rounded-[10px] border border-[var(--line)] bg-[var(--surface-2)] text-xs sm:grid-cols-3">
                        <div class="border-b border-[var(--line)] px-3.5 py-3 sm:border-b-0 sm:border-r">
                            <span class="mb-1 block text-[10.5px] text-[var(--dim)]">Jarak Terhitung</span>
                            <strong class="font-medium tabular-nums text-[var(--ink)]" x-text="step === 1 ? '3.20 km' : step === 2 ? '1.40 km' : step === 3 ? '0.08 km' : '0.00 km'">3.20 km</strong>
                        </div>
                        <div class="border-b border-[var(--line)] px-3.5 py-3 sm:border-b-0 sm:border-r">
                            <span class="mb-1 block text-[10.5px] text-[var(--dim)]">Estimasi Tiba</span>
                            <strong class="font-medium tabular-nums text-[var(--blue)]" x-text="step === 1 ? '9 Menit' : step === 2 ? '4 Menit' : step === 3 ? 'Sudah Tiba' : 'Selesai'">9 Menit</strong>
                        </div>
                        <div class="px-3.5 py-3">
                            <span class="mb-1 block text-[10.5px] text-[var(--dim)]">Validasi Geofence</span>
                            <strong class="font-medium tabular-nums text-[var(--emerald)]" x-text="step >= 3 ? 'Valid (< 200m)' : 'Menunggu'">Menunggu</strong>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4" role="group" aria-label="Tahapan simulasi GPS">
                        @foreach ([
                            [1, '1. Berangkat', 'Redis Stream'],
                            [2, '2. Di Jalan', 'Reverb Broadcast'],
                            [3, '3. Tiba', 'Haversine < 200m'],
                            [4, '4. Selesai', 'Escrow 24 Jam'],
                        ] as [$idx, $label, $sub])
                            <button type="button" @click="step = {{ $idx }}" :aria-pressed="step === {{ $idx }}"
                                :class="step === {{ $idx }} ? 'border-[var(--blue)] bg-[var(--blue-soft)] text-[var(--ink)]' : 'border-[var(--line)] bg-[var(--surface-2)] text-[var(--dim)] hover:border-[var(--blue-line)]'"
                                class="flex flex-col gap-0.5 rounded-[10px] border px-3 py-2.5 text-left text-[11.5px] font-medium transition duration-200">
                                <span>{{ $label }}</span>
                                <small class="text-[10px] font-normal opacity-75">{{ $sub }}</small>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-5 bg-[var(--pane-bg)] p-6 sm:p-7">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-[var(--line)] bg-[var(--surface)] p-3.5">
                            <div class="flex items-center gap-3">
                                <div class="flex size-10 shrink-0 items-center justify-center rounded-[10px] border border-[var(--blue-line)] bg-[var(--blue-soft)] text-[13px] font-semibold text-[var(--blue)]">DP</div>
                                <div>
                                    <p class="text-sm font-medium text-[var(--ink)]">Dimas Pratama, S.Pd.</p>
                                    <p class="text-xs text-[var(--dim)]">Matematika &amp; IPA &bull; Rating 4.92</p>
                                </div>
                            </div>
                            <span class="rounded-md border border-[var(--emerald)]/30 bg-[var(--emerald-soft)] px-2.5 py-1 text-[10.5px] font-semibold text-[var(--emerald)]">Terverifikasi</span>
                        </div>

                        <div class="flex flex-col gap-3 border-t border-[var(--line)] pt-4 text-[12.5px]">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[var(--dim)]">Status Sesi</span>
                                <code class="rounded border border-[var(--blue-line)] bg-[var(--blue-soft)] px-2 py-0.5 text-[11px] text-[var(--blue)]" x-text="step === 1 ? 'berangkat' : step === 2 ? 'berangkat (live)' : step === 3 ? 'tiba_geofence' : 'selesai_escrow'">berangkat</code>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[var(--dim)]">Privasi GPS Ephemeral</span>
                                <span class="font-medium text-[var(--ink)]">Redis TTL 60m</span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[var(--dim)]">Konfirmasi Orang Tua</span>
                                <span class="font-medium text-[var(--ink)]">Jendela 24 Jam</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('live-gps') }}" wire:navigate class="aq-btn-primary w-full">
                        Buka Simulator Live GPS &amp; Ongkos <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. KATALOG PILIHAN (PAKET BELAJAR) --}}
    <section id="paket-belajar" class="aq-sec py-16 sm:py-[88px]">
        <div class="relative z-[2] mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-[4vw]">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
                <div>
                    <span class="aq-eyebrow mb-2.5">Katalog Pilihan</span>
                    <h2 class="aq-display m-0 max-w-[620px] text-[clamp(28px,3.4vw,44px)] font-normal leading-[1.08] text-[var(--ink)]">
                        Program Unggulan TK, SD &amp; SMP
                    </h2>
                </div>
                <a href="{{ route('program') }}" wire:navigate class="aq-link-inline text-sm text-[var(--blue)]">
                    Lihat Semua Program <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="grid gap-[18px] md:grid-cols-3">
                @forelse ($pakets as $index => $paket)
                    @php $isFeatured = $index === 1; @endphp
                    <article class="relative flex flex-col justify-between rounded-[14px] border p-[26px] transition-colors duration-200 {{ $isFeatured ? 'border-[var(--blue)] bg-[var(--blue-soft)]' : 'border-[var(--line)] bg-[var(--surface)] hover:border-[var(--blue-line)]' }}">
                        @if ($isFeatured)
                            <span class="absolute -top-[11px] right-[22px] rounded-full bg-[var(--blue)] px-3 py-1 text-[11px] font-semibold text-[var(--on-blue)]">Paling Diminati</span>
                        @endif
                        <div>
                            <div class="flex items-center justify-between text-xs text-[var(--dim)]">
                                <span class="rounded-md border border-[var(--line)] bg-[var(--nav-pill-bg)] px-2.5 py-1 font-medium text-[var(--ink)]">{{ $paket->jenjang->value }}</span>
                                <span>{{ $paket->metode_belajar->value }} &bull; {{ $paket->mode_layanan->value }}</span>
                            </div>
                            <h3 class="mt-[18px] mb-2 text-xl font-medium tracking-[-0.02em] text-[var(--ink)]">{{ $paket->nama_paket }}</h3>
                            <p class="m-0 text-[13.5px] leading-[1.55] text-[var(--dim)]">
                                {{ $paket->jumlah_pertemuan }}x pertemuan terstruktur, akses modul LMS, presensi &amp; laporan evaluasi orang tua.
                            </p>
                            <ul class="mt-4 flex flex-col gap-2 text-[13px] text-[var(--dim)]">
                                <li class="flex items-center gap-2"><span class="font-semibold text-[var(--blue)]" aria-hidden="true">&#10003;</span> {{ $paket->jumlah_pertemuan }}x Pertemuan Terjadwal</li>
                                <li class="flex items-center gap-2"><span class="font-semibold text-[var(--blue)]" aria-hidden="true">&#10003;</span> Akses Modul &amp; Rapor PDF</li>
                            </ul>
                        </div>
                        <div class="mt-[22px] flex items-center justify-between gap-3 border-t border-[var(--line)] pt-4 tabular-nums">
                            <div>
                                <span class="block text-[11px] text-[var(--dim)]">Biaya Paket</span>
                                <span class="text-[21px] font-semibold tracking-[-0.03em] {{ $isFeatured ? 'text-[var(--blue)]' : 'text-[var(--ink)]' }}">Rp {{ number_format((float) $paket->harga_paket, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('daftar', ['paket' => $paket->id]) }}" wire:navigate class="aq-btn-primary px-[18px] py-[11px] text-[13px]">
                                Pilih Paket
                            </a>
                        </div>
                    </article>
                @empty
                    @foreach ([
                        ['jenjang' => 'TK', 'nama' => 'Calistung & Motorik Ceria', 'mode' => 'HomeVisit', 'harga' => '640.000', 'featured' => false],
                        ['jenjang' => 'SD', 'nama' => 'Matematika & IPA Paham Konsep', 'mode' => 'HomeVisit', 'harga' => '800.000', 'featured' => true],
                        ['jenjang' => 'SMP', 'nama' => 'Pendalaman Materi & Persiapan AKM', 'mode' => 'Online', 'harga' => '960.000', 'featured' => false],
                    ] as $sample)
                        <article class="relative flex flex-col justify-between rounded-[14px] border p-[26px] transition-colors duration-200 {{ $sample['featured'] ? 'border-[var(--blue)] bg-[var(--blue-soft)]' : 'border-[var(--line)] bg-[var(--surface)] hover:border-[var(--blue-line)]' }}">
                            @if ($sample['featured'])
                                <span class="absolute -top-[11px] right-[22px] rounded-full bg-[var(--blue)] px-3 py-1 text-[11px] font-semibold text-[var(--on-blue)]">Paling Diminati</span>
                            @endif
                            <div>
                                <div class="flex items-center justify-between text-xs text-[var(--dim)]">
                                    <span class="rounded-md border border-[var(--line)] bg-[var(--nav-pill-bg)] px-2.5 py-1 font-medium text-[var(--ink)]">{{ $sample['jenjang'] }}</span>
                                    <span>Privat &bull; {{ $sample['mode'] }}</span>
                                </div>
                                <h3 class="mt-[18px] mb-2 text-xl font-medium tracking-[-0.02em] text-[var(--ink)]">{{ $sample['nama'] }}</h3>
                                <p class="m-0 text-[13.5px] leading-[1.55] text-[var(--dim)]">
                                    8x pertemuan terstruktur, akses LMS &amp; laporan evaluasi orang tua.
                                </p>
                            </div>
                            <div class="mt-[22px] flex items-center justify-between gap-3 border-t border-[var(--line)] pt-4 tabular-nums">
                                <div>
                                    <span class="block text-[11px] text-[var(--dim)]">Mulai dari</span>
                                    <span class="text-[21px] font-semibold tracking-[-0.03em] {{ $sample['featured'] ? 'text-[var(--blue)]' : 'text-[var(--ink)]' }}">Rp {{ $sample['harga'] }}</span>
                                </div>
                                <a href="{{ route('daftar') }}" wire:navigate class="aq-btn-primary px-[18px] py-[11px] text-[13px]">
                                    Daftar
                                </a>
                            </div>
                        </article>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- 5. ALUR BELAJAR & KEMITRAAN (LENGKAP 3 PERSPECTIVE TABS) --}}
    <section id="alur-sistem" class="aq-sec aq-sec-even py-16 sm:py-[88px]" x-data="{ tab: '4.1' }">
        <div class="relative z-[2] mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-[4vw]">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
                <div>
                    <span class="aq-eyebrow mb-2.5">Alur Belajar &amp; Kemitraan</span>
                    <h2 class="aq-display m-0 max-w-[620px] text-[clamp(28px,3.4vw,44px)] font-normal leading-[1.08] text-[var(--ink)]">
                        Dari pendaftaran hingga rapor perkembangan siswa.
                    </h2>
                </div>

                <div class="inline-flex flex-wrap gap-1 rounded-full border border-[var(--line)] bg-[var(--surface)] p-[5px]" role="tablist" aria-label="Pilih Perspektif Alur">
                    <button type="button" role="tab" :aria-selected="tab === '4.1'" @click="tab = '4.1'" :class="tab === '4.1' ? 'bg-[var(--blue)] text-[var(--on-blue)] font-semibold' : 'text-[var(--dim)] hover:text-[var(--ink)]'" class="rounded-full px-3.5 py-1.5 text-xs font-medium transition duration-200">4.1 Orang Tua &amp; Siswa</button>
                    <button type="button" role="tab" :aria-selected="tab === '4.2'" @click="tab = '4.2'" :class="tab === '4.2' ? 'bg-[var(--blue)] text-[var(--on-blue)] font-semibold' : 'text-[var(--dim)] hover:text-[var(--ink)]'" class="rounded-full px-3.5 py-1.5 text-xs font-medium transition duration-200">4.2 Tim Admin Aqila</button>
                    <button type="button" role="tab" :aria-selected="tab === '4.3'" @click="tab = '4.3'" :class="tab === '4.3' ? 'bg-[var(--blue)] text-[var(--on-blue)] font-semibold' : 'text-[var(--dim)] hover:text-[var(--ink)]'" class="rounded-full px-3.5 py-1.5 text-xs font-medium transition duration-200">4.3 Mitra Mentor</button>
                </div>
            </div>

            @php
                $flows = [
                    '4.1' => [
                        'actor' => 'Orang Tua & Siswa Bimbel Aqila',
                        'code' => 'TK, SD, SMP â€¢ PRIVAT & REGULER',
                        'steps' => [
                            ['01', 'Pilih Jenjang & Mode Belajar', 'Tentukan jenjang TK, SD, atau SMP, pilih Privat atau Reguler, serta mode HomeVisit, Tempat Mentor, atau Online.'],
                            ['02', 'Hitung Jarak & Verifikasi Biaya', 'Sistem menghitung jarak koordinat rumah ke lokasi mentor secara transparan sebelum pembayaran paket dikonfirmasi.'],
                            ['03', 'Pantau Kedatangan Live GPS', 'Terima notifikasi saat mentor berangkat hingga tiba di geofence rumah (< 200m) dengan jendela konfirmasi 24 jam.'],
                            ['04', 'Akses Modul & Rapor PDF', 'Pantau presensi tiap pertemuan, materi latihan LMS, serta unduh laporan perkembangan belajar berkala.'],
                        ],
                    ],
                    '4.2' => [
                        'actor' => 'Tim Akademik & Operasional Aqila',
                        'code' => 'KURASI â€¢ MATCHING â€¢ ESCROW AUDIT',
                        'steps' => [
                            ['01', 'Kurasi Berkas & Micro-Teaching', 'Validasi CV, ijazah, bidang keahlian jenjang, serta wawancara kesiapan mengajar calon mentor Semarang.'],
                            ['02', 'Konfigurasi Radius & Tarif', 'Menetapkan zona cakupan kecamatan, ongkos transport per kilometer, dan struktur paket belajar aktif.'],
                            ['03', 'Monitoring Sesi & SLA Kehadiran', 'Memantau ketepatan waktu check-in geofence serta menangani penjadwalan ulang apabila terjadi kendala lapangan.'],
                            ['04', 'Pencairan Honor & Audit Rapor', 'Melepaskan dana escrow setelah masa konfirmasi 24 jam selesai dan memverifikasi kualitas rapor akhir siswa.'],
                        ],
                    ],
                    '4.3' => [
                        'actor' => 'Mitra Mentor Terverifikasi',
                        'code' => 'JADWAL â€¢ GEOFENCE â€¢ LMS REPORT',
                        'steps' => [
                            ['01', 'Lengkapi Profil & Radius Ajar', 'Unggah portofolio mengajar, pilih mata pelajaran TKâ€“SMP, serta atur titik awal keberangkatan HomeVisit.'],
                            ['02', 'Terima Penugasan & Susun Jadwal', 'Konfirmasi permintaan siswa yang sesuai keahlian dan sepakati slot hari belajar bersama orang tua.'],
                            ['03', 'Aktifkan Live GPS & Presensi', 'Nyalakan pelacakan menuju rumah siswa dan lakukan validasi kehadiran otomatis saat tiba di radius geofence.'],
                            ['04', 'Input Catatan & Terima Honor', 'Isi ringkasan capaian belajar di LMS setelah sesi berakhir; honor dicairkan otomatis pasca konfirmasi orang tua.'],
                        ],
                    ],
                ];
            @endphp

            @foreach ($flows as $key => $flow)
                <div x-show="tab === '{{ $key }}'" role="tabpanel" class="overflow-hidden rounded-[14px] border border-[var(--line)] bg-[var(--surface)]">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--line)] bg-[var(--surface-2)] px-6 py-3.5 text-[12.5px]">
                        <span><strong>Aktor:</strong> {{ $flow['actor'] }}</span>
                        <span class="text-[var(--dim)]">Scope: <code class="text-[var(--blue)]">{{ $flow['code'] }}</code></span>
                    </div>
                    <div class="grid md:grid-cols-2 lg:grid-cols-4">
                        @foreach ($flow['steps'] as $i => [$num, $title, $desc])
                            <div class="flex flex-col justify-between gap-4 p-6 {{ $i < 3 ? 'border-b border-[var(--line)] lg:border-b-0 lg:border-r' : '' }} {{ $i === 1 ? 'md:border-r-0 lg:border-r' : '' }}">
                                <div>
                                    <span class="mb-2 inline-block text-[10.5px] font-semibold uppercase tracking-[0.06em] text-[var(--blue)]">Langkah {{ $num }}</span>
                                    <h4 class="mb-2 text-base font-medium tracking-[-0.02em] text-[var(--ink)]">{{ $title }}</h4>
                                    <p class="m-0 text-[13px] leading-[1.55] text-[var(--dim)]">{{ $desc }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>

@push('scripts')
<script>
window.aqilaHeroMap = function (getStep) {
    return {
        map: null,
        mentorMarker: null,
        traveledLine: null,
        waypoints: [
            [-6.9825, 110.4565], // Step 1: Berangkat (Tlogosari)
            [-6.9942, 110.4628], // Step 2: Di Jalan (Jl. Majapahit)
            [-7.0046, 110.4679], // Step 3: Tiba (< 200m dari Rumah Siswa)
            [-7.0052, 110.4683], // Step 4: Selesai di lokasi siswa
        ],
        studentCoords: [-7.0055, 110.4685], // Rumah Siswa (Pedurungan)

        initMap() {
            if (typeof L === 'undefined' || !this.$refs.canvas) {
                setTimeout(() => this.initMap(), 150);
                return;
            }

            if (this.map) {
                this.map.remove();
                this.map = null;
            }

            this.map = L.map(this.$refs.canvas, {
                zoomControl: true,
                scrollWheelZoom: false,
            }).setView([-6.9940, 110.4625], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(this.map);

            L.circle(this.studentCoords, {
                color: '#10b981',
                fillColor: '#10b981',
                fillOpacity: 0.18,
                weight: 2,
                radius: 200,
            }).addTo(this.map);

            const studentIcon = L.divIcon({
                className: '',
                html: '<div style="width:15px;height:15px;border-radius:9999px;background:#10b981;border:3px solid #ecfdf5;box-shadow:0 0 10px rgba(16,185,129,0.85);"></div>',
                iconSize: [15, 15],
                iconAnchor: [7.5, 7.5],
            });

            L.marker(this.studentCoords, { icon: studentIcon })
                .addTo(this.map)
                .bindTooltip('Rumah Siswa (Geofence < 200m)', {
                    permanent: true,
                    direction: 'top',
                    offset: [0, -10],
                });

            L.polyline([...this.waypoints, this.studentCoords], {
                color: '#64748b',
                weight: 3,
                dashArray: '6, 8',
            }).addTo(this.map);

            this.traveledLine = L.polyline([this.waypoints[0]], {
                color: '#38bdf8',
                weight: 4,
            }).addTo(this.map);

            const mentorIcon = L.divIcon({
                className: '',
                html: '<div style="width:15px;height:15px;border-radius:9999px;background:#38bdf8;border:3px solid #f0f9ff;box-shadow:0 0 12px rgba(56,189,248,0.9);"></div>',
                iconSize: [15, 15],
                iconAnchor: [7.5, 7.5],
            });

            this.mentorMarker = L.marker(this.waypoints[0], { icon: mentorIcon })
                .addTo(this.map)
                .bindTooltip('Titik Mentor (Tlogosari)', {
                    permanent: true,
                    direction: 'bottom',
                    offset: [0, 10],
                });

            this.$watch(() => getStep(), (newStep) => {
                this.syncStep(newStep);
            });

            this.syncStep(getStep());

            setTimeout(() => {
                if (this.map) this.map.invalidateSize();
            }, 250);
        },

        syncStep(currentStep) {
            if (!this.map || !this.mentorMarker) return;

            const idx = Math.min(Math.max((currentStep || 1) - 1, 0), 3);
            const pos = this.waypoints[idx];
            const pathSoFar = this.waypoints.slice(0, idx + 1);

            this.mentorMarker.setLatLng(pos);
            this.traveledLine.setLatLngs(pathSoFar);

            const labels = [
                'Titik Mentor (Tlogosari)',
                'Mentor di Jl. Majapahit',
                'Mentor Tiba (< 200m)',
                'Sesi Selesai di Lokasi',
            ];

            this.mentorMarker.setTooltipContent(labels[idx]);
            this.map.panTo(pos, { animate: true });
        },
    };
};

(() => {
    let rafId = null;
    let observer = null;

    function initAqilaMotion() {
        if (rafId) cancelAnimationFrame(rafId);
        if (observer) observer.disconnect();

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const hero = document.getElementById('hero');
        const band = document.getElementById('band');
        const fig = document.getElementById('fig');

        if (!hero || !band) return;

        const ringItems = [
            { tag: 'KURASI MENTOR', title: '100% Verifikasi CV, Ijazah & Micro-Teaching' },
            { tag: 'LIVE GPS', title: 'Pantau Perjalanan HomeVisit Real-Time' },
            { tag: 'GEOFENCE < 200M', title: 'Validasi Presensi Otomatis Berbasis Radius' },
            { tag: 'MODUL LMS', title: 'Kurikulum Terstruktur Jenjang TK, SD & SMP' },
            { tag: 'ESCROW 24 JAM', title: 'Transparansi Ongkos & Perlindungan Sesi' },
            { tag: 'RAPOR PDF', title: 'Evaluasi Capaian Belajar Berkala Orang Tua' },
            { tag: 'PRIVASI EPHEMERAL', title: 'Data Koordinat GPS Otomatis Terhapus 60m' },
            { tag: 'SEMARANG & ONLINE', title: 'Cakupan Seluruh Kecamatan & Kelas Daring' },
        ];

        band.innerHTML = ringItems.map(item => `
            <div class="aq-card">
                <span class="aq-card-tag">${item.tag}</span>
                <span class="aq-card-title">${item.title}</span>
            </div>
        `).join('');

        const cards = Array.from(band.children);
        const total = cards.length;
        let angle = 0;
        let velocity = 0.011;
        let isDragging = false;
        let lastX = 0;
        let targetMouseX = 0;
        let currentMouseX = 0;

        const stage = band.parentElement;
        stage.addEventListener('pointerdown', (e) => {
            isDragging = true;
            lastX = e.clientX;
            stage.setPointerCapture(e.pointerId);
        });
        stage.addEventListener('pointermove', (e) => {
            if (!isDragging) return;
            const dx = e.clientX - lastX;
            lastX = e.clientX;
            angle += dx * 0.0045;
            velocity = dx * 0.0008;
        });
        stage.addEventListener('pointerup', () => { isDragging = false; });
        stage.addEventListener('pointercancel', () => { isDragging = false; });

        hero.addEventListener('pointermove', (e) => {
            if (prefersReduced) return;
            const rect = hero.getBoundingClientRect();
            targetMouseX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
        }, { passive: true });

        function renderLoop() {
            const radius = Math.min(Math.max(window.innerWidth * 0.34, 240), 520);

            if (!prefersReduced) {
                if (!isDragging) {
                    velocity += (0.0085 - velocity) * 0.04;
                    angle += velocity;
                }
                currentMouseX += (targetMouseX - currentMouseX) * 0.08;
            }

            cards.forEach((card, i) => {
                const theta = angle + (i / total) * Math.PI * 2;
                const x = Math.sin(theta) * radius;
                const z = Math.cos(theta) * radius;
                const depthRatio = (z + radius) / (2 * radius);
                const scale = 0.72 + depthRatio * 0.34;
                const opacity = 0.22 + depthRatio * 0.78;

                card.style.transform = `translate3d(${x.toFixed(1)}px, -50%, ${z.toFixed(1)}px) translateX(-50%) scale(${scale.toFixed(3)})`;
                card.style.opacity = opacity.toFixed(3);
                card.style.zIndex = Math.round(depthRatio * 10);
            });

            if (fig && !prefersReduced) {
                const scrollY = Math.min(window.scrollY, window.innerHeight);
                const parallaxX = currentMouseX * -14;
                const parallaxY = scrollY * 0.14;
                fig.style.transform = `translate3d(calc(-50% + ${parallaxX.toFixed(1)}px), ${parallaxY.toFixed(1)}px, 0)`;
            }

            rafId = requestAnimationFrame(renderLoop);
        }

        renderLoop();

        if (!prefersReduced && 'IntersectionObserver' in window) {
            const targets = document.querySelectorAll('.aq-sec article');
            targets.forEach((el, idx) => {
                el.classList.add('aq-reveal');
                el.style.transitionDelay = `${(idx % 4) * 55}ms`;
            });

            observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });

            targets.forEach(el => observer.observe(el));
        }
    }

    document.addEventListener('DOMContentLoaded', initAqilaMotion);
    document.addEventListener('livewire:navigated', initAqilaMotion);
})();
</script>
@endpush
