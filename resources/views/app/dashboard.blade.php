<x-layouts::stitch-portal title="Portal Siswa &amp; Orang Tua (/app) — Bimbel Aqila" portalRole="Portal Siswa / Orang Tua">
    <x-slot:sidebar>
        <a href="{{ route('app.dashboard') }}" class="sb-item active">Ringkasan Belajar</a>
        <a href="{{ route('siswa.dashboard') }}" class="sb-item">Dashboard LMS</a>
        <a href="{{ route('live-gps') }}" class="sb-item">Pantau Live GPS</a>
        <a href="{{ route('katalog') }}" class="sb-item">Tambah Paket</a>
    </x-slot:sidebar>

    <div class="topbar-portal">
        <div>
            <h1 class="h1-portal">Halo, {{ $user->name }}</h1>
            <p style="margin:4px 0 0;font-size:13.5px;color:var(--dim);">Pantau jadwal les, ajukan reschedule H-6 jam / alih mode cuaca, serta kelola komplain escrow 24 jam.</p>
        </div>
        <a href="{{ route('katalog') }}" class="btn-primary">+ Daftar Paket Baru</a>
    </div>

    <div style="display:grid;gap:20px;">
        <section class="card">
            <h2 style="margin:0 0 14px;font-family:var(--serif);font-size:22px;">Paket &amp; Kuota Pertemuan</h2>
            @forelse ($pendaftarans as $p)
                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;padding:14px 0;border-top:1px solid var(--line);">
                    <div>
                        <strong style="font-size:14.5px;">{{ $p->nama_paket }} ({{ $p->jenjang }} &middot; {{ $p->mode_layanan }})</strong>
                        <div style="font-size:12.5px;color:var(--dim);">Kode: {{ $p->kode_pendaftaran }} &bull; Siswa: {{ $p->nama_siswa }}</div>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                        <span class="badge badge-blue tabular-nums">Sisa Kuota: {{ $p->sisa_kuota_pertemuan }}</span>
                        <span class="badge badge-emerald">{{ $p->status }}</span>
                    </div>
                </div>
            @empty
                <p style="margin:0;font-size:13.5px;color:var(--dim);">Belum ada pendaftaran paket aktif.</p>
            @endforelse
        </section>

        <section class="card">
            <h2 style="margin:0 0 14px;font-family:var(--serif);font-size:22px;">Jadwal Sesi &amp; Aksi Siswa</h2>
            @forelse ($jadwals as $j)
                <div style="padding:18px;border-radius:16px;background:var(--surface-soft);border:1px solid var(--line);margin-top:12px;">
                    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;margin-bottom:14px;">
                        <div>
                            <strong style="font-size:15px;">{{ $j->materi }} ({{ $j->mode_layanan }})</strong>
                            <div style="font-size:12.5px;color:var(--dim);">
                                Mentor: {{ $j->mentor_name ?? 'Menunggu Konfirmasi' }} &bull; Mulai: {{ $j->waktu_mulai }}
                            </div>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                            <span class="badge badge-blue">Dispatch: {{ $j->dispatch_status }}</span>
                            <span class="badge badge-emerald">Sesi: {{ $j->session_status }}</span>
                        </div>
                    </div>

                    @if (! in_array($j->session_status, ['berangkat', 'tiba', 'berlangsung', 'selesai'], true))
                        <form method="POST" action="{{ route('app.jadwal.schedule-change', $j->id) }}" style="display:grid;gap:10px;padding-top:12px;border-top:1px solid var(--line);">
                            @csrf
                            <strong style="font-size:12.5px;">Ajukan Reschedule (H-6 Jam) / Alih Mode Cuaca Darurat</strong>
                            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;">
                                <select name="request_type" class="field" required>
                                    <option value="reschedule">Reschedule Waktu (H-6j)</option>
                                    <option value="weather_online">Alih Mode Cuaca (HomeVisit &rarr; Online)</option>
                                </select>
                                <input type="datetime-local" name="waktu_baru" class="field">
                                <input type="text" name="alasan" class="field" placeholder="Alasan reschedule / hujan deras" required>
                            </div>
                            <div>
                                <button type="submit" class="btn-outline">Kirim Pengajuan Jadwal</button>
                            </div>
                        </form>
                    @endif

                    @if ($j->session_status === 'selesai')
                        <form method="POST" action="{{ route('app.jadwal.dispute', $j->id) }}" enctype="multipart/form-data" style="display:grid;gap:10px;padding-top:12px;margin-top:12px;border-top:1px solid var(--line);">
                            @csrf
                            <strong style="font-size:12.5px;color:var(--coral);">Ajukan Komplain Escrow (&lt; 24 Jam Pasca-Sesi)</strong>
                            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;">
                                <input type="text" name="alasan_komplain" class="field" placeholder="Jelaskan kendala sesi..." required>
                                <input type="file" name="bukti_komplain" accept=".jpg,.jpeg,.png,.pdf" class="field">
                            </div>
                            <div>
                                <button type="submit" class="btn-primary">Bekukan Escrow &amp; Kirim Komplain</button>
                            </div>
                        </form>
                    @endif
                </div>
            @empty
                <p style="margin:0;font-size:13.5px;color:var(--dim);">Belum ada jadwal sesi.</p>
            @endforelse
        </section>
    </div>
</x-layouts::stitch-portal>
