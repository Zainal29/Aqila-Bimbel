@php
    $logoUrl = 'https://lh3.googleusercontent.com/aida/ALJJyrAeYh4vco2-5OelAeB0Y8x2Xg-sVWj6zoX67CoPORWbGMRa-JTvsAvrLylEsxoElp6LydABbiH8ezi57Decoe73JviOz8aKKoqTWml92braTCVAuX0AN4-ek8psa-yysYd1Zg5wObtwE1zXmMSPm11qF9XvZ6MMqjexMT0ZFMgWIPQy-ca4DJcyzqqGOnMjjL-PSSenx9u_tBNrPxxIX_Coq37m_2sbXz7ynBBiOvRVTdGIelccEz_OsvH0cvU';
    $logoFallback = asset('storage/aqila2.jpeg');
    $splitChars = static function (string $text): string {
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $out = '';
        foreach ($chars as $ch) {
            $escaped = e($ch);
            $out .= $ch === ' ' ? ' ' : "<span class=\"ch\">{$escaped}</span>";
        }
        return $out;
    };
@endphp

<x-layouts::stitch-public title="Aqila Persada Bimbel Semarang — Bimbel Privat, Reguler &amp; Live Mentoring Terpercaya">
    @push('styles')
        <link href="https://fonts.googleapis.com/css2?family=Gloock&family=Onest:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        @vite(['resources/css/home-crew.css', 'resources/js/home-crew.js'])
    @endpush

    @include('partials.home._hero', ['logoUrl' => $logoUrl, 'logoFallback' => $logoFallback, 'splitChars' => $splitChars])
    @include('partials.home._tracking_paket', ['splitChars' => $splitChars])
    @include('partials.home._tentang_alur', ['splitChars' => $splitChars])
    @include('partials.home._testimoni_kontak', ['logoUrl' => $logoUrl, 'logoFallback' => $logoFallback, 'splitChars' => $splitChars])

    {{-- Figma-style Hover Selection Box --}}
    <div class="you" id="you-box" aria-hidden="true"><span>Kamu</span></div>

    {{-- Scroll-build Status Pill --}}
    <div class="status sec-status" id="sec-status" aria-live="polite">
        <i></i><span class="st-text"></span><span class="st-bar"><b></b></span>
    </div>

    {{-- Booking & Invoice Calculator Modal --}}
    <div class="modal-backdrop" id="booking-modal" role="dialog" aria-modal="true" aria-labelledby="modal-pkg-title">
        <div class="modal-card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
                <div>
                    <p style="margin:0;font:500 12px var(--mono);color:var(--c2);text-transform:uppercase;letter-spacing:.08em;">Kalkulator Paket Belajar</p>
                    <h3 id="modal-pkg-title" style="margin:6px 0 0;font:400 28px/1.1 var(--display);">Program SD — Paham Konsep</h3>
                </div>
                <button type="button" id="modal-close-btn" aria-label="Tutup modal" style="width:38px;height:38px;border-radius:50%;border:1px solid var(--line);background:var(--bg);cursor:pointer;font-size:18px;">×</button>
            </div>

            <div style="margin-top:20px;display:grid;gap:14px;">
                <div>
                    <label style="display:block;font:600 13px var(--sans);margin-bottom:6px;">Metode Belajar</label>
                    <div style="display:flex;gap:8px;">
                        <button type="button" class="btn ghost modal-opt" data-metode="Privat" style="flex:1;height:42px;font-size:13.5px;justify-content:center;">Privat (1-on-1)</button>
                        <button type="button" class="btn ghost modal-opt" data-metode="Reguler" style="flex:1;height:42px;font-size:13.5px;justify-content:center;">Reguler (Kelompok)</button>
                    </div>
                </div>

                <div>
                    <label style="display:block;font:600 13px var(--sans);margin-bottom:6px;">Mode Layanan</label>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">
                        <button type="button" class="btn ghost modal-mode" data-mode="HomeVisit" style="height:40px;font-size:12.5px;padding:0 8px;justify-content:center;">HomeVisit</button>
                        <button type="button" class="btn ghost modal-mode" data-mode="TempatMentor" style="height:40px;font-size:12.5px;padding:0 8px;justify-content:center;">Tempat Mentor</button>
                        <button type="button" class="btn ghost modal-mode" data-mode="Online" style="height:40px;font-size:12.5px;padding:0 8px;justify-content:center;">Online</button>
                    </div>
                </div>

                <div style="border-radius:18px;background:var(--bg);padding:16px;border:1px solid var(--line);display:grid;gap:8px;font-size:13.5px;">
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--dim);">Biaya Paket Dasar</span>
                        <strong id="modal-base-price" class="tabular-nums">Rp 600.000</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--dim);">Estimasi Transport GPS (HomeVisit)</span>
                        <strong id="modal-transport-price" class="tabular-nums">Rp 40.000</strong>
                    </div>
                    <div style="border-top:1px solid var(--line);padding-top:8px;display:flex;justify-content:space-between;font-size:16px;">
                        <span>Total Estimasi</span>
                        <strong id="modal-total-price" style="color:var(--c2);" class="tabular-nums">Rp 640.000</strong>
                    </div>
                </div>
            </div>

            <div style="margin-top:22px;display:flex;gap:10px;">
                <a href="{{ route('daftar') }}" class="btn" style="flex:1;justify-content:center;">Lanjut Pendaftaran →</a>
                <a href="https://wa.me/6281234567890?text=Halo%20Bimbel%20Aqila,%20saya%20ingin%20konsultasi%20paket%20belajar." target="_blank" rel="noopener" class="btn ghost" style="justify-content:center;">Tanya WA</a>
            </div>
        </div>
    </div>
</x-layouts::stitch-public>
