<x-layouts::stitch-portal title="Panel Mitra Mentor (/staf/mentor) — Bimbel Aqila" portalRole="Panel Mitra Pengajar">
    <x-slot:sidebar>
        <a href="{{ route('staf.mentor.index') }}" class="sb-item active">Order &amp; Live GPS Sesi</a>
        <a href="{{ route('mentor.verifikasi') }}" class="sb-item">Status Verifikasi</a>
        <a href="{{ route('mentor.dashboard') }}" class="sb-item">Dashboard Mentor</a>
    </x-slot:sidebar>

    <div class="topbar-portal">
        <div>
            <h1 class="h1-portal">Panel Mitra Pengajar</h1>
            <p style="margin:4px 0 0;font-size:13.5px;color:var(--dim);">Terima order masuk (SLA 30 menit), perbarui milestone GPS (&lt; 200m), dan pantau saldo escrow.</p>
        </div>
        @if ($mentor)
            <span class="badge badge-emerald">Status Mentor: {{ $mentor->verification_status }}</span>
        @endif
    </div>

    <div style="display:grid;gap:20px;">
        <section class="card">
            <h2 style="margin:0 0 14px;font-family:var(--serif);font-size:22px;">Daftar Jadwal &amp; Kontrol Sesi</h2>
            @forelse ($jadwals as $j)
                <div style="padding:18px;border-radius:16px;background:var(--surface-soft);border:1px solid var(--line);margin-top:12px;">
                    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;margin-bottom:12px;">
                        <div>
                            <strong>Jadwal #{{ $j->id }} &bull; {{ $j->materi }} ({{ $j->mode_layanan }})</strong>
                            <div style="font-size:12.5px;color:var(--dim);">Waktu: {{ $j->waktu_mulai }}</div>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;">
                            <span class="badge badge-blue">Dispatch: {{ $j->dispatch_status }}</span>
                            <span class="badge badge-emerald">Sesi: {{ $j->session_status }}</span>
                        </div>
                    </div>

                    @if ($j->dispatch_status === 'menunggu_mentor')
                        <div style="display:flex;flex-wrap:wrap;gap:10px;padding-top:10px;border-top:1px solid var(--line);">
                            <form method="POST" action="{{ route('staf.mentor.jadwal.respond', $j->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="accept">
                                <button type="submit" class="btn-primary">Terima Order (SLA 30m)</button>
                            </form>
                            <form method="POST" action="{{ route('staf.mentor.jadwal.respond', $j->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn-outline">Tolak Order</button>
                            </form>
                        </div>
                    @elseif ($j->dispatch_status === 'diterima' && $j->session_status !== 'selesai')
                        <form method="POST" action="{{ route('staf.mentor.jadwal.milestone', $j->id) }}" enctype="multipart/form-data" style="display:grid;gap:10px;padding-top:12px;border-top:1px solid var(--line);">
                            @csrf
                            <strong style="font-size:12.5px;">Update Milestone Sesi &amp; Geofence GPS</strong>
                            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;">
                                <select name="milestone" class="field" required>
                                    <option value="berangkat">1. Berangkat</option>
                                    <option value="tiba">2. Tiba (&lt; 200m)</option>
                                    <option value="berlangsung">3. Berlangsung</option>
                                    <option value="selesai">4. Selesai (Masuk Escrow 24j)</option>
                                </select>
                                <input type="text" name="latitude" class="field tabular-nums" value="-7.00514500" placeholder="Latitude" required>
                                <input type="text" name="longitude" class="field tabular-nums" value="110.43812500" placeholder="Longitude" required>
                                <input type="text" name="catatan_materi" class="field" placeholder="Catatan materi (saat selesai)">
                            </div>
                            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;">
                                <div>
                                    <label style="font-size:11px;color:var(--dim);">Foto Fallback (jika GPS &gt; 200m)</label>
                                    <input type="file" name="fallback_photo" accept="image/*" class="field">
                                </div>
                                <div>
                                    <label style="font-size:11px;color:var(--dim);">Foto Dokumentasi Sesi</label>
                                    <input type="file" name="foto_dokumentasi" accept="image/*" class="field">
                                </div>
                            </div>
                            <div>
                                <button type="submit" class="btn-primary">Kirim Milestone GPS</button>
                            </div>
                        </form>
                    @endif
                </div>
            @empty
                <p style="margin:0;font-size:13.5px;color:var(--dim);">Belum ada jadwal mengajar.</p>
            @endforelse
        </section>

        <section class="card">
            <h2 style="margin:0 0 12px;font-family:var(--serif);font-size:20px;">Dompet Escrow Honor</h2>
            @forelse ($payouts as $pay)
                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;padding:10px 0;border-top:1px solid var(--line);font-size:13.5px;">
                    <span>Jadwal #{{ $pay->jadwal_id }} &bull; Honor + Transport</span>
                    <strong class="tabular-nums">Rp {{ number_format((float) $pay->nominal_honor + (float) $pay->nominal_transport, 0, ',', '.') }} ({{ $pay->escrow_status }})</strong>
                </div>
            @empty
                <p style="margin:0;font-size:13px;color:var(--dim);">Belum ada item escrow.</p>
            @endforelse
        </section>
    </div>
</x-layouts::stitch-portal>
