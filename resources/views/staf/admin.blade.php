<x-layouts::stitch-portal title="Panel Staf Admin (/staf/admin) — Bimbel Aqila" portalRole="Panel Admin Operasional">
    <x-slot:sidebar>
        <a href="{{ route('staf.admin') }}" class="sb-item active">Operasional &amp; Pembayaran</a>
        <a href="{{ route('admin.verifikasi-mitra') }}" class="sb-item">Verifikasi Mitra</a>
        <a href="{{ route('admin.dashboard') }}" class="sb-item">Dashboard Analitik</a>
        <a href="{{ route('admin.paket-belajar') }}" class="sb-item">Kelola Paket</a>
    </x-slot:sidebar>

    <div class="topbar-portal">
        <div>
            <h1 class="h1-portal">Panel Staf Admin</h1>
            <p style="margin:4px 0 0;font-size:13.5px;color:var(--dim);">Konfirmasi pembayaran manual, pantau Flagged GPS (&gt; 200m), dan mediasi komplain escrow.</p>
        </div>
        <a href="{{ route('admin.verifikasi-mitra') }}" class="btn-primary">Verifikasi Mitra Pengajar &rarr;</a>
    </div>

    <div style="display:grid;gap:20px;">
        <section class="card">
            <h2 style="margin:0 0 14px;font-family:var(--serif);font-size:22px;">Antrean Pembayaran &amp; Aktivasi</h2>
            @forelse ($pembayarans as $p)
                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;padding:14px 0;border-top:1px solid var(--line);">
                    <div>
                        <strong>{{ $p->kode_pendaftaran }} &bull; {{ $p->nama_siswa }}</strong>
                        <div style="font-size:12.5px;color:var(--dim);">
                            Total: Rp {{ number_format((float) $p->amount, 0, ',', '.') }} &bull; Status: {{ $p->status }}
                        </div>
                    </div>
                    @if ($p->status === 'PENDING')
                        <form method="POST" action="{{ route('staf.pembayaran.confirm', $p->id) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                            @csrf
                            <input type="datetime-local" name="first_session_start" class="field" style="width:auto;max-width:100%;" value="{{ now()->addHours(14)->format('Y-m-d\TH:i') }}" required>
                            <button type="submit" class="btn-primary">Konfirmasi Lunas Manual</button>
                        </form>
                    @else
                        <span class="badge badge-emerald">{{ $p->status }}</span>
                    @endif
                </div>
            @empty
                <p style="margin:0;font-size:13.5px;color:var(--dim);">Belum ada transaksi pembayaran.</p>
            @endforelse
        </section>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%, 280px),1fr));gap:18px;">
            <section class="card">
                <h2 style="margin:0 0 12px;font-family:var(--serif);font-size:20px;">Komplain Escrow (Disputes)</h2>
                @forelse ($disputes as $d)
                    <div style="padding:10px 0;border-top:1px solid var(--line);font-size:13px;">
                        <strong>Jadwal #{{ $d->jadwal_id }} ({{ $d->materi }})</strong>
                        <p style="margin:4px 0;color:var(--dim);">{{ $d->alasan_komplain }}</p>
                        <span class="badge badge-coral">{{ $d->status }}</span>
                    </div>
                @empty
                    <p style="margin:0;font-size:13px;color:var(--dim);">Tidak ada komplain terbuka.</p>
                @endforelse
            </section>

            <section class="card">
                <h2 style="margin:0 0 12px;font-family:var(--serif);font-size:20px;">Flagged GPS (&gt; 200m)</h2>
                @forelse ($flaggedGps as $fg)
                    <div style="padding:10px 0;border-top:1px solid var(--line);font-size:13px;">
                        <strong>Jadwal #{{ $fg->jadwal_id }} &bull; {{ $fg->milestone }}</strong>
                        <div style="color:var(--dim);">Jarak: {{ $fg->distance_to_target_m }} m &bull; {{ $fg->recorded_at }}</div>
                    </div>
                @empty
                    <p style="margin:0;font-size:13px;color:var(--dim);">Tidak ada anomali geofence GPS.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-layouts::stitch-portal>
