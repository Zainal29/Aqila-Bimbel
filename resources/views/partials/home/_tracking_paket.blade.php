{{-- 4. LIVE GPS TELEMETRY & MENTOR CONSOLE --}}
<section class="tracking-sec" id="tracking" data-scene="" data-label="Live GPS" aria-label="Konsol Live GPS Tracking Mentor">
    <div class="sec-head">
        <p class="label" data-b="fade" data-label="Label">01 · Transparansi HomeVisit</p>
        <h2 class="sec-title" data-b="type" data-label="Judul">{!! $splitChars('Live GPS Mentor') !!}</h2>
        <p class="sec-line" data-b="fade" data-label="Deskripsi">
            Pantau perjalanan mentor menuju rumah siswa secara real-time dengan geofencing kedatangan &lt; 200 meter dan kalkulasi ongkos transparan.
        </p>
    </div>

    <div class="wk-grid">
        <article class="bento-card wide" data-b="fade" data-label="Peta Rute GPS">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
                <div>
                    <span style="font:500 12px var(--mono);color:var(--c2);">SESI #5 • HOMEVISIT PEDURUNGAN</span>
                    <h3 style="margin:4px 0 0;font:400 26px/1.1 var(--display);">Rute: Tlogosari → Pedurungan Tengah</h3>
                </div>
                <span id="gps-status-badge" style="padding:7px 14px;border-radius:999px;background:color-mix(in srgb, var(--c6) 16%, transparent);color:var(--ink);font:600 12.5px var(--sans);">
                    ● Dalam Perjalanan
                </span>
            </div>

            <div class="gps-map">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div style="background:var(--paper);padding:10px 14px;border-radius:14px;border:1px solid var(--line);font-size:13px;">
                        <span style="color:var(--dim);display:block;font-size:11px;">Estimasi Tiba (ETA)</span>
                        <strong id="gps-eta" class="tabular-nums" style="font-size:18px;color:var(--c2);">8 menit</strong>
                    </div>
                    <div style="background:var(--paper);padding:10px 14px;border-radius:14px;border:1px solid var(--line);font-size:13px;">
                        <span style="color:var(--dim);display:block;font-size:11px;">Jarak Tersisa</span>
                        <strong id="gps-distance" class="tabular-nums" style="font-size:18px;">2,4 km</strong>
                    </div>
                    <div style="background:var(--paper);padding:10px 14px;border-radius:14px;border:1px solid var(--line);font-size:13px;">
                        <span style="color:var(--dim);display:block;font-size:11px;">Geofence Tiba</span>
                        <strong id="gps-geofence" class="tabular-nums" style="font-size:18px;color:var(--dim);">&lt; 200 m</strong>
                    </div>
                </div>

                <div>
                    <div style="display:flex;justify-content:space-between;font:500 12px var(--mono);color:var(--dim);margin-bottom:6px;">
                        <span>Tlogosari (Titik Mentor)</span>
                        <span id="gps-step-text">Progres Rute: 55%</span>
                        <span>Pedurungan (Rumah Siswa)</span>
                    </div>
                    <div class="gps-progress-bar">
                        <div class="gps-progress-fill" id="gps-progress-fill" style="width: 55%;"></div>
                    </div>
                </div>
            </div>

            <div class="gps-steps" role="tablist" aria-label="Simulasi Status GPS">
                <button type="button" class="gps-step-btn" data-gps-step="1">1. Mentor Berangkat</button>
                <button type="button" class="gps-step-btn active" data-gps-step="2">2. Dalam Perjalanan</button>
                <button type="button" class="gps-step-btn" data-gps-step="3">3. Tiba di Lokasi</button>
                <button type="button" class="gps-step-btn" data-gps-step="4">4. Sesi Dimulai</button>
            </div>
        </article>

        <article class="bento-card" data-b="fade" data-label="Inspektor Mentor">
            <div style="display:flex;align-items:center;gap:14px;">
                <img src="{{ asset('storage/aqila2.jpeg') }}" alt="Kak Rina Kartika" style="width:62px;height:62px;border-radius:50%;object-fit:cover;background:var(--bg);border:2px solid var(--c6);">
                <div>
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:999px;background:color-mix(in srgb, var(--c6) 18%, transparent);font:600 11.5px var(--sans);">
                        ✓ Terverifikasi CV &amp; Ijazah
                    </span>
                    <h3 style="margin:6px 0 2px;font:400 24px/1.1 var(--display);">Kak Rina Kartika, S.Pd</h3>
                    <p style="margin:0;font-size:13px;color:var(--dim);">Matematika &amp; IPA · Rating 4.95★ (142 sesi)</p>
                </div>
            </div>

            <div style="margin-top:22px;padding:18px;border-radius:18px;background:var(--bg);border:1px solid var(--line);display:grid;gap:10px;font-size:13.5px;">
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--dim);">ID Sesi Aktif</span>
                    <strong class="tabular-nums" style="font-family:var(--mono);">JDW-2026-0842</strong>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--dim);">SLA Konfirmasi Mentor</span>
                    <strong style="color:var(--c6);">Diterima (6 menit)</strong>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--dim);">Escrow Perlindungan</span>
                    <strong>24 Jam Pasca-Sesi</strong>
                </div>
            </div>

            <div style="margin-top:auto;padding-top:20px;display:flex;gap:10px;">
                <a href="{{ route('live-gps') }}" class="btn" style="flex:1;justify-content:center;height:46px;font-size:14px;">Buka Konsol GPS ↗</a>
                <a href="{{ route('mentor.register') }}" class="btn ghost" style="height:46px;font-size:14px;">Jadi Mentor</a>
            </div>
        </article>
    </div>
</section>

{{-- 5. PAKET BELAJAR & FILTER --}}
<section class="work" id="paket" data-scene="" data-label="Paket Belajar" aria-label="Katalog Paket Belajar Bimbel Aqila">
    <div class="sec-head">
        <p class="label" data-b="fade" data-label="Label">02 · Katalog Program</p>
        <h2 class="sec-title" data-b="type" data-label="Judul">{!! $splitChars('Paket Belajar') !!}</h2>
        <div class="filters" role="tablist" aria-label="Filter Jenjang Paket" data-b="fade" data-label="Filter">
            <button type="button" aria-selected="true" data-filter="ALL">Semua</button>
            <button type="button" aria-selected="false" data-filter="TK">TK</button>
            <button type="button" aria-selected="false" data-filter="SD">SD</button>
            <button type="button" aria-selected="false" data-filter="SMP">SMP</button>
            <button type="button" aria-selected="false" data-filter="Online">Online</button>
        </div>
    </div>

    @php
        $pakets = [
            [
                'jenjang' => 'TK',
                'online' => true,
                'tone' => 't1',
                'wide' => false,
                'tag' => 'TK • Usia 4–6 Tahun',
                'title' => 'Calistung Menyenangkan',
                'desc' => 'Membaca, menulis, dan berhitung dengan kartu kata & permainan motorik agar anak percaya diri masuk SD.',
                'items' => ['Pendampingan literasi awal', 'HomeVisit, Tempat Mentor, atau Online', 'Laporan kemajuan bulanan'],
                'price' => 450000,
                'price_fmt' => 'Rp 450.000',
            ],
            [
                'jenjang' => 'SD',
                'online' => true,
                'tone' => 't2',
                'wide' => true,
                'tag' => 'SD • Kelas 1–6 • Paling Diminati',
                'title' => 'Paham Konsep, Bukan Hafalan',
                'desc' => 'Pendampingan Matematika, IPA, IPS, Bahasa Indonesia & Inggris untuk membangun logika dan kebiasaan belajar mandiri.',
                'items' => ['Bimbingan PR harian & ulangan', 'Bank soal & modul LMS interaktif', 'Privat 1-on-1 atau Reguler kelompok kecil'],
                'price' => 600000,
                'price_fmt' => 'Rp 600.000',
            ],
            [
                'jenjang' => 'SMP',
                'online' => true,
                'tone' => 't6',
                'wide' => true,
                'tag' => 'SMP • Kelas 7–9 • Strategi AKM',
                'title' => 'Pendalaman Materi & Mindset Prestasi',
                'desc' => 'Latihan soal HOTS, Try Out AKM berkala, dan strategi belajar terstruktur menuju SMA favorit.',
                'items' => ['Matematika, IPA, B. Inggris & Indonesia', 'Try Out & pembahasan AKM', 'Konsultasi materi bersama mentor privat'],
                'price' => 750000,
                'price_fmt' => 'Rp 750.000',
            ],
            [
                'jenjang' => 'Online',
                'online' => true,
                'tone' => 't3',
                'wide' => false,
                'tag' => 'TK–SMP • Live Zoom Interaktif',
                'title' => 'Live Mentoring Online',
                'desc' => 'Kelas privat & kelompok via Zoom otomatis (link aktif H-15 menit) tanpa biaya transport.',
                'items' => ['Tanpa biaya transport (0 km)', 'Rekaman ringkasan & tugas LMS', 'Fleksibel dari mana saja'],
                'price' => 400000,
                'price_fmt' => 'Rp 400.000',
            ],
        ];
    @endphp

    <div class="wk-grid" id="paket-grid">
        @foreach ($pakets as $pkg)
            <article class="pkg-tile{{ $pkg['wide'] ? ' wide' : '' }}" data-jenjang="{{ $pkg['jenjang'] }}" data-online="{{ $pkg['online'] ? 'true' : 'false' }}" data-b="fade" data-label="{{ $pkg['title'] }}">
                <div>
                    <div class="pkg-banner {{ $pkg['tone'] }}">
                        <span style="font:600 12px var(--mono);opacity:.9;">{{ $pkg['tag'] }}</span>
                        <div>
                            <h3>{{ $pkg['title'] }}</h3>
                            <p style="margin:0;font-size:14px;line-height:1.5;opacity:.9;">{{ $pkg['desc'] }}</p>
                        </div>
                    </div>
                    <ul class="pkg-list" style="padding:0 10px;">
                        @foreach ($pkg['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="pkg-foot tabular-nums">
                    <div>
                        <span style="display:block;font-size:11.5px;color:var(--dim);">Mulai dari / bulan</span>
                        <span class="pkg-price">{{ $pkg['price_fmt'] }}</span>
                    </div>
                    <button type="button" class="btn js-open-booking" data-pkg-title="{{ $pkg['title'] }}" data-pkg-price="{{ $pkg['price'] }}" style="height:44px;padding:0 18px;font-size:13.5px;">
                        Pilih Paket ↗
                    </button>
                </div>
            </article>
        @endforeach
    </div>
</section>

