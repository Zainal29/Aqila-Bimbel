<x-layouts::stitch-public title="Katalog Paket Belajar — Bimbel Aqila Semarang">
    <section class="wrap" style="padding-top:32px;">
        <p class="eyebrow">Katalog Paket &amp; Geo-Matching</p>
        <h1 class="h1">Pilih Paket Belajar &amp; Cari Mentor Terdekat</h1>
        <p style="max-width:680px;color:var(--dim);font-size:15px;line-height:1.6;margin-bottom:28px;">
            Pilih paket belajar aktif di bawah ini, lalu gunakan pencocokan lokasi Haversine untuk menemukan mentor Semarang terdekat sesuai mode layanan.
        </p>

        <div class="grid-3" style="margin-bottom:36px;">
            @forelse ($pakets as $paket)
                <article class="card-white" style="display:flex;flex-direction:column;justify-content:space-between;">
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:12px;">
                            <span style="padding:4px 10px;border-radius:999px;background:rgba(37,68,250,0.1);color:var(--blue);font-size:11px;font-weight:700;">
                                {{ $paket->jenjang }} &middot; {{ $paket->metode_belajar }}
                            </span>
                            <span style="font-size:12px;color:var(--dim);">{{ $paket->mode_layanan }}</span>
                        </div>
                        <h2 style="margin:0 0 8px;font-family:var(--serif);font-size:22px;">{{ $paket->nama_paket }}</h2>
                        <p style="margin:0;font-size:13px;color:var(--dim);">
                            {{ $paket->jumlah_pertemuan }}x pertemuan &bull; Kapasitas maks {{ $paket->kapasitas_maksimal }} siswa
                        </p>
                    </div>
                    <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--line);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
                        <strong class="tabular-nums" style="font-size:20px;">Rp {{ number_format((float) $paket->harga_paket, 0, ',', '.') }}</strong>
                        <button type="button" class="btn-dark" onclick="selectPaket({{ $paket->id }})">
                            Pilih Paket
                        </button>
                    </div>
                </article>
            @empty
                <div class="card-white" style="grid-column:1 / -1;">
                    <p style="margin:0;color:var(--dim);">Belum ada paket belajar aktif.</p>
                </div>
            @endforelse
        </div>

        <div class="card-white" id="form-pendaftaran">
            <p class="eyebrow">Formulir Pendaftaran &amp; Pencocokan Mentor</p>
            <h2 style="margin:0 0 18px;font-family:var(--serif);font-size:28px;">Lengkapi Data Siswa &amp; Titik Lokasi</h2>

            <form method="POST" action="{{ route('enrollment.store') }}" id="enrollment-form" style="display:grid;gap:16px;">
                @csrf
                <div class="grid-2">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Paket Belajar</label>
                        <select name="paket_belajar_id" id="paket_belajar_id" class="field" required>
                            @foreach ($pakets as $paket)
                                <option value="{{ $paket->id }}">{{ $paket->nama_paket }} ({{ $paket->jenjang }} &middot; {{ $paket->mode_layanan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Materi Dipilih</label>
                        <input type="text" name="materi_dipilih" id="materi_dipilih" class="field" value="Matematika" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Nama Siswa</label>
                        <input type="text" name="nama_siswa" class="field" placeholder="Rafi Pratama" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Nama Orang Tua</label>
                        <input type="text" name="nama_ortu" class="field" placeholder="Ibu Ratna" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">No. WhatsApp Orang Tua</label>
                        <input type="text" name="no_wa_ortu" class="field" placeholder="081234567890" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Email Orang Tua</label>
                        <input type="email" name="email_ortu" class="field" placeholder="ortu@example.com" required>
                    </div>
                </div>

                <div>
                    <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Alamat Lengkap (Semarang)</label>
                    <input type="text" name="alamat_siswa" class="field" placeholder="Jl. Majapahit No. 10, Pedurungan, Semarang" required>
                </div>

                <div class="grid-3">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Latitude</label>
                        <input type="text" name="latitude" id="siswa_lat" class="field tabular-nums" value="-7.00514500" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Longitude</label>
                        <input type="text" name="longitude" id="siswa_lng" class="field tabular-nums" value="110.43812500" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Pilih Mentor (Opsional)</label>
                        <select name="selected_mentor_id" id="selected_mentor_id" class="field">
                            <option value="">Otomatis (Auto-Dispatch)</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
                    <button type="button" class="btn-light" onclick="matchNearestMentors()">Cari Mentor Terdekat (Haversine)</button>
                    <button type="submit" class="btn-dark">Kirim Pendaftaran &amp; Buat Tagihan &rarr;</button>
                    <span id="match-status" style="font-size:12.5px;color:var(--dim);"></span>
                </div>
            </form>
        </div>
    </section>

    <script>
        function selectPaket(id) {
            document.getElementById('paket_belajar_id').value = id;
            document.getElementById('form-pendaftaran').scrollIntoView({ behavior: 'smooth' });
        }

        async function matchNearestMentors() {
            const statusEl = document.getElementById('match-status');
            statusEl.textContent = 'Mencari mentor terdekat...';
            try {
                const res = await fetch('{{ route('enrollment.match') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        paket_belajar_id: document.getElementById('paket_belajar_id').value,
                        materi_dipilih: document.getElementById('materi_dipilih').value,
                        latitude: document.getElementById('siswa_lat').value,
                        longitude: document.getElementById('siswa_lng').value
                    })
                });
                const json = await res.json();
                const sel = document.getElementById('selected_mentor_id');
                sel.innerHTML = '<option value="">Otomatis (Auto-Dispatch)</option>';
                const list = json.data || json.mentors || [];
                list.forEach((m) => {
                    const opt = document.createElement('option');
                    opt.value = m.mentor_id || m.id;
                    opt.textContent = `${m.name || 'Mentor'} (${Number(m.distance_km || 0).toFixed(2)} km)`;
                    sel.appendChild(opt);
                });
                statusEl.textContent = `Ditemukan ${list.length} mentor tersedia.`;
            } catch (e) {
                statusEl.textContent = 'Gagal memuat daftar mentor.';
            }
        }
    </script>
</x-layouts::stitch-public>
