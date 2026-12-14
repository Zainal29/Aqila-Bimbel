{{-- 8. TESTIMONI ORANG TUA (COLOR-SHIFTING TILE) --}}
<section class="quotes" id="testimoni" data-scene="" data-label="Testimoni">
    <div class="q-tile t1" id="q-tile" style="background: var(--c2);" data-b="fade" data-label="Kartu Testimoni">
        <p class="label">05 · Cerita Nyata Orang Tua &amp; Siswa Semarang</p>
        <blockquote class="q-text" id="q-text">
            “Fitur Live GPS-nya sangat menenangkan. Saya bisa tahu persis kapan Kak Rina berangkat dan tiba di rumah Pedurungan, ditambah laporan materi tiap selesai sesi.”
        </blockquote>
        <div class="q-foot">
            <div class="q-who">
                <b id="q-who-name">Ibu Ratna Sari</b>
                <span id="q-who-role">Orang Tua Siswa Kelas 5 SD · Pedurungan, Semarang</span>
            </div>
            <div class="q-nav">
                <span class="q-count tabular-nums" id="q-count">01 / 03</span>
                <button type="button" id="q-prev" aria-label="Testimoni sebelumnya">←</button>
                <button type="button" id="q-next" aria-label="Testimoni berikutnya">→</button>
            </div>
        </div>
    </div>
</section>

{{-- 9. CONTACT & FOOTER --}}
<section class="contact" id="kontak" data-scene="" data-label="Kontak">
    <div class="ct-tile">
        <p class="label" data-b="fade" data-label="Label">06 · Konsultasi &amp; Pendaftaran</p>
        <h2 class="ct-big">
            <span class="hl">
                <span data-b="type" data-label="Judul">{!! $splitChars('Siap mulai') !!}</span>
            </span>
            <span class="hl">
                <span data-b="type" data-label="Judul">{!! $splitChars('belajar') !!}</span>
                <span class="blk" data-b="scan" data-label="Blok">lebih seru?</span>
            </span>
        </h2>
        <p class="ct-line" data-b="fade" data-label="Deskripsi">
            Konsultasikan kebutuhan belajar anak (TK, SD, SMP) bersama tim akademik kami atau daftar langsung sebagai siswa maupun mitra pengajar.
        </p>

        <div class="ct-row" data-b="fade" data-label="Kontak CTA">
            <a class="ct-mail" href="{{ route('daftar') }}">Daftar Siswa Baru →</a>
            <a class="btn ghost" href="{{ route('mentor.register') }}">Daftar Jadi Mitra Pengajar</a>
            <p class="ct-time">
                <i></i>Semarang (WIB): <span id="wib-clock">--:-- WIB</span>
            </p>
        </div>
    </div>
</section>

