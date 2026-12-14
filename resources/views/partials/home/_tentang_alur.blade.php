{{-- 6. KEUNGGULAN & MODUL LMS --}}
<section class="about" id="tentang" data-scene="" data-label="Tentang Bimbel Aqila">
    <div class="ab-photo" data-b="scan" data-label="Foto Belajar">
        <img src="{{ asset('storage/aqila2.jpeg') }}" alt="Suasana pendampingan belajar Bimbel Aqila Semarang">
        <span class="ab-note" data-b="pop" data-label="Catatan"><b>LMS</b>Rapor PDF &amp; Absensi Foto</span>
    </div>

    <div class="ab-main">
        <p class="label" data-b="fade" data-label="Label">03 · Metode &amp; Keunggulan</p>
        <h2 class="sec-title" data-b="type" data-label="Judul" style="margin-top:10px;">{!! $splitChars('Belajar Terarah') !!}</h2>
        <p class="ab-lead" data-b="fade" data-label="Lead">
            Setiap siswa memiliki ritme belajar unik. Kami memadukan seleksi mentor ketat, modul LMS terstruktur, dan verifikasi kehadiran berbasis GPS agar orang tua selalu tenang.
        </p>

        <dl class="ab-facts" data-b="fade" data-label="Fakta Kunci">
            <div>
                <dt>Wilayah HomeVisit</dt>
                <dd>Semarang &amp; Sekitarnya</dd>
            </div>
            <div>
                <dt>Jaminan Mutu</dt>
                <dd>Escrow 24 Jam</dd>
            </div>
            <div>
                <dt>Jenjang Pendidikan</dt>
                <dd>TK · SD · SMP</dd>
            </div>
            <div>
                <dt>Webinar Gratis</dt>
                <dd>Live Sharing Mingguan</dd>
            </div>
        </dl>

        <ul class="ab-tools" data-b="fade" data-label="Fitur LMS">
            <li style="--c: var(--c1)">Geo-Matching Haversine</li>
            <li style="--c: var(--c2)">Auto-Dispatch SLA 30m</li>
            <li style="--c: var(--c6)">Geofence &lt; 200m</li>
            <li style="--c: var(--c4)">Rapor PDF Resmi</li>
            <li style="--c: var(--c5)">Pembayaran Xendit</li>
        </ul>
    </div>
</section>

<section class="services" data-scene="" data-label="Pilar Layanan">
    <div class="sv-grid">
        <article class="sv-tile t1" data-b="fade" data-label="Layanan HomeVisit">
            <div class="sv-bg" style="background: var(--c2)"></div>
            <h3>Privat ke Rumah</h3>
            <p>Mentor datang langsung ke rumah dengan pantauan Live GPS dan verifikasi tiba &lt; 200 meter.</p>
            <ul>
                <li>1-on-1 Fokus</li>
                <li>Live Tracking</li>
                <li>Foto Sesi</li>
            </ul>
        </article>

        <article class="sv-tile t2" data-b="fade" data-label="Layanan Reguler">
            <div class="sv-bg" style="background: var(--c1)"></div>
            <h3>Kelas Reguler</h3>
            <p>Kelompok kecil interaktif di lokasi mentor terverifikasi dengan biaya lebih hemat.</p>
            <ul>
                <li>Kuota Terbatas</li>
                <li>Diskusi Aktif</li>
                <li>Tempat Mentor</li>
            </ul>
        </article>

        <article class="sv-tile t3" data-b="fade" data-label="Layanan Online">
            <div class="sv-bg" style="background: var(--c4)"></div>
            <h3>Live Mentoring</h3>
            <p>Sesi Zoom terintegrasi yang aktif otomatis 15 menit sebelum kelas dimulai.</p>
            <ul>
                <li>0 Biaya Transport</li>
                <li>Link Otomatis</li>
                <li>Fleksibel</li>
            </ul>
        </article>

        <article class="sv-tile t4" data-b="fade" data-label="Layanan LMS">
            <div class="sv-bg" style="background: var(--c3)"></div>
            <h3>Rapor &amp; LMS</h3>
            <p>Materi ajar, pengumpulan tugas, nilai, dan rapor perkembangan PDF dalam satu portal.</p>
            <ul>
                <li>Materi Terstruktur</li>
                <li>Tugas &amp; Nilai</li>
                <li>Rapor PDF</li>
            </ul>
        </article>
    </div>
</section>

{{-- 7. ALUR PENDAFTARAN & BELAJAR (HORIZONTAL SCROLL) --}}
<section class="process" id="alur" data-scene="" data-label="Alur Belajar">
    <div class="sec-head">
        <p class="label" data-b="fade" data-label="Label">04 · Alur Sistem</p>
        <h2 class="sec-title" data-b="type" data-label="Judul">{!! $splitChars('4 Langkah Mudah') !!}</h2>
        <div class="pr-bar" aria-hidden="true"><b id="pr-bar-fill"></b></div>
    </div>

    <div class="pr-track" id="pr-track">
        <article class="pr-card" data-b="fade" data-label="Langkah 01">
            <div class="pr-dot" style="background: var(--c5)"></div>
            <h3>01. Pilih Paket</h3>
            <p>Pilih jenjang TK, SD, atau SMP, metode Privat/Reguler, serta titik lokasi rumah untuk pencocokan mentor terdekat.</p>
            <div class="pr-out">Geo-Matching · Soft-Lock 60 Menit</div>
        </article>

        <article class="pr-card" data-b="fade" data-label="Langkah 02">
            <div class="pr-dot" style="background: var(--c6)"></div>
            <h3>02. Bayar &amp; Dispatch</h3>
            <p>Selesaikan pembayaran via Xendit. Akun LMS siswa aktif otomatis dan sistem mengirim order ke mentor dengan SLA 30 menit.</p>
            <div class="pr-out">Xendit Invoice · Auto-Dispatch SLA</div>
        </article>

        <article class="pr-card" data-b="fade" data-label="Langkah 03">
            <div class="pr-dot" style="background: var(--c2)"></div>
            <h3>03. Live GPS &amp; Sesi</h3>
            <p>Pantau mentor saat berangkat hingga tiba (&lt; 200m). Untuk kelas online, tombol Zoom aktif 15 menit sebelum mulai.</p>
            <div class="pr-out">Live Tracking · Presensi &amp; Dokumentasi</div>
        </article>

        <article class="pr-card" data-b="fade" data-label="Langkah 04">
            <div class="pr-dot" style="background: var(--c1)"></div>
            <h3>04. Rapor &amp; Escrow</h3>
            <p>Orang tua menerima catatan materi, tugas LMS, dan rapor PDF berkala dengan perlindungan konfirmasi sesi 24 jam.</p>
            <div class="pr-out">Escrow 24 Jam · Rating 1–5 Bintang</div>
        </article>
    </div>
</section>

