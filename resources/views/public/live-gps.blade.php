<x-layouts::stitch-public title="Live GPS Mentor — Bimbel Aqila Semarang">
    <section class="wrap" style="padding-top:32px;">
        <p class="eyebrow">Transparansi HomeVisit Real-Time</p>
        <h1 class="h1">Pantau perjalanan mentor menuju rumah secara langsung.</h1>
        <p style="max-width:660px;color:var(--dim);font-size:15px;line-height:1.6;margin-bottom:28px;">
            Koordinat GPS mentor dikirim sementara melalui Redis &amp; Laravel Reverb hanya saat status <strong>Berangkat</strong>, dan otomatis terhapus setelah verifikasi tiba &lt; 200 meter.
        </p>

        <div class="grid-2">
            <div class="card-white">
                <span style="font-size:12px;font-weight:700;color:var(--blue);">RUTE SEMARANG: TLOGOSARI &rarr; PEDURUNGAN</span>
                <h2 style="margin:8px 0 14px;font-family:var(--serif);font-size:26px;">Simulasi Status Kedatangan</h2>
                <p id="gps-pub-desc" style="color:var(--dim);font-size:14px;line-height:1.6;">
                    Status saat ini: <strong>Dalam Perjalanan</strong> &bull; Estimasi tiba <strong>8 menit</strong> (jarak 2,4 km).
                </p>
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:20px;">
                    <button type="button" class="btn-light" onclick="setGpsDemo('Berangkat (15 menit, 4,8 km)')">1. Berangkat</button>
                    <button type="button" class="btn-dark" onclick="setGpsDemo('Dalam Perjalanan (8 menit, 2,4 km)')">2. Dalam Perjalanan</button>
                    <button type="button" class="btn-light" onclick="setGpsDemo('Tiba di Lokasi (Valid &lt; 200m)')">3. Tiba (&lt; 200m)</button>
                    <button type="button" class="btn-light" onclick="setGpsDemo('Sesi Berlangsung (Stream GPS Dihentikan)')">4. Sesi Dimulai</button>
                </div>
            </div>

            <div class="card-white" style="display:flex;flex-direction:column;justify-content:space-between;">
                <div>
                    <p class="eyebrow">Privasi &amp; Keamanan GPS</p>
                    <h2 style="margin:0 0 12px;font-family:var(--serif);font-size:24px;">Ephemeral Redis + Geofencing 200m</h2>
                    <ul style="margin:0;padding-left:18px;color:var(--dim);font-size:13.5px;line-height:1.8;">
                        <li>Ping GPS tidak pernah disimpan permanen di MySQL.</li>
                        <li>Channel Reverb hanya dapat diakses oleh Admin &amp; Orang Tua siswa terkait.</li>
                        <li>Jika GPS di luar 200m saat tiba, mentor wajib mengunggah foto bukti lokasi (ditandai <em>Flagged GPS</em> untuk audit Admin).</li>
                    </ul>
                </div>
                <div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:10px;">
                    <a href="{{ route('katalog') }}" class="btn-dark">Pesan Sesi HomeVisit &rarr;</a>
                    <a href="{{ route('login') }}" class="btn-light">Masuk Portal</a>
                </div>
            </div>
        </div>
    </section>

    <script>
        function setGpsDemo(label) {
            document.getElementById('gps-pub-desc').innerHTML = 'Status simulasi: <strong>' + label + '</strong>';
        }
    </script>
</x-layouts::stitch-public>
