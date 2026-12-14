<x-layouts::stitch-public title="Kontak &amp; Konsultasi — Bimbel Aqila Semarang">
    <section class="wrap" style="padding-top:32px;">
        <p class="eyebrow">Konsultasi Akademik Semarang</p>
        <h1 class="h1">Diskusikan kebutuhan belajar anak bersama tim kami.</h1>

        <div class="grid-2" style="margin-top:24px;">
            <div class="card-white">
                <h2 style="margin:0 0 12px;font-family:var(--serif);font-size:24px;">Kantor &amp; Jam Operasional</h2>
                <ul style="margin:0;padding-left:18px;color:var(--dim);font-size:14px;line-height:1.9;">
                    <li>Area Layanan: Pedurungan, Tembalang, Banyumanik, &amp; Seluruh Semarang</li>
                    <li>Jam Layanan Admin: Senin &ndash; Sabtu, 08.00 &ndash; 20.00 WIB</li>
                    <li>WhatsApp Resmi: +62 812-3456-7890</li>
                </ul>
                <div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:10px;">
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="btn-dark">Chat WhatsApp Admin &rarr;</a>
                    <a href="{{ route('mentor.register') }}" class="btn-light">Daftar Jadi Mitra Pengajar</a>
                </div>
            </div>

            <div class="card-white">
                <h2 style="margin:0 0 12px;font-family:var(--serif);font-size:24px;">Pendaftaran Cepat</h2>
                <p style="color:var(--dim);font-size:13.5px;line-height:1.6;">
                    Sudah tahu jenjang dan materi yang dibutuhkan? Langsung pilih paket dan cari mentor terdekat di halaman Katalog.
                </p>
                <a href="{{ route('katalog') }}" class="btn-dark" style="margin-top:12px;">Buka Katalog Paket &rarr;</a>
            </div>
        </div>
    </section>
</x-layouts::stitch-public>
