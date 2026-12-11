<div class="space-y-6 p-4 md:p-6">
    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-[#f2efe9]">
            Dashboard Belajar Siswa &amp; Orang Tua
        </h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400">
            Pantau jadwal belajar, perjalanan mentor real-time, materi &amp; tugas, rapor PDF, serta webinar Live Sharing.
        </p>
    </div>

    @if ($feedbackMessage)
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ $feedbackMessage }}
        </div>
    @endif

    @if ($errorMessage)
        <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Status Paket Aktif --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        @forelse ($pendaftarans as $daftar)
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-xs text-zinc-400">{{ $daftar->kode_pendaftaran }}</span>
                    <span class="rounded-full bg-sky-500/15 px-2.5 py-0.5 text-xs font-medium text-sky-400">
                        {{ strtoupper($daftar->status->value) }}
                    </span>
                </div>
                <h2 class="mt-2 text-base font-semibold text-zinc-900 dark:text-white">
                    {{ $daftar->paketBelajar?->nama_paket }} — {{ $daftar->materi_dipilih }}
                </h2>
                <p class="mt-1 text-xs text-zinc-400">
                    Mentor: <span class="text-zinc-200">{{ $daftar->selectedMentor?->user?->name ?? 'Sedang mencarikan mentor terbaik...' }}</span>
                    &bull; Sisa Kuota: <span class="font-semibold text-emerald-400">{{ $daftar->sisa_kuota_pertemuan }} Sesi</span>
                </p>
            </div>
        @empty
            <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5 text-sm text-zinc-400">
                Belum ada paket belajar terdaftar.
            </div>
        @endforelse
    </div>

    {{-- Jadwal, Live Tracking, Reschedule & Evaluasi Sesi --}}
    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
        <h2 class="text-base font-semibold text-zinc-900 dark:text-[#f2efe9]">Jadwal Sesi, Live Tracking &amp; Evaluasi</h2>

        <div class="mt-4 space-y-4">
            @forelse ($jadwalSiswas as $item)
                @php
                    $jadwal = $item->jadwal;
                    $zoomLeadMinutes = (int) config('bimbel.zoom_join_lead_minutes', 15);
                    $canJoinZoom = $jadwal && now()->greaterThanOrEqualTo($jadwal->waktu_mulai->copy()->subMinutes($zoomLeadMinutes));
                @endphp

                @if ($jadwal)
                    <div class="space-y-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-4">
                        <div class="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-md bg-emerald-500/15 px-2 py-0.5 text-xs font-medium text-emerald-400">
                                        {{ strtoupper($jadwal->session_status->value) }}
                                    </span>
                                    <span class="text-xs text-zinc-400">{{ $jadwal->mode_layanan->value }}</span>
                                </div>
                                <p class="font-medium text-white">{{ $jadwal->materi }} &bull; {{ $jadwal->waktu_mulai->translatedFormat('d M Y, H:i') }} WIB</p>
                                <p class="text-xs text-zinc-400">Pengajar: {{ $jadwal->mentor?->user?->name ?? 'Menunggu Konfirmasi' }}</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if ($jadwal->mode_layanan->value === 'Online')
                                    @if ($canJoinZoom && $jadwal->link_zoom)
                                        <a href="{{ $jadwal->link_zoom }}" target="_blank" class="rounded-xl bg-sky-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-sky-400">
                                            Join Zoom Sekarang
                                        </a>
                                    @else
                                        <span class="rounded-xl border border-zinc-700 px-3 py-2 text-xs text-zinc-400">
                                            Link Zoom aktif H-{{ $zoomLeadMinutes }} menit sebelum sesi
                                        </span>
                                    @endif
                                @elseif ($jadwal->mode_layanan->value === 'TempatMentor' && $jadwal->mentor?->lokasi)
                                    <a
                                        href="https://maps.google.com/?q={{ $jadwal->mentor->lokasi->latitude }},{{ $jadwal->mentor->lokasi->longitude }}"
                                        target="_blank"
                                        class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400"
                                    >
                                        Buka Google Maps Lokasi Mentor
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Panel Live GPS Tracking --}}
                        @if ($jadwal->mode_layanan->value === 'HomeVisit' && $jadwal->session_status->value === 'berangkat')
                            @php($gps = $liveTrackingData[$jadwal->id] ?? null)
                            <div class="rounded-xl border border-sky-500/30 bg-sky-500/10 p-3 text-xs text-sky-200">
                                <p class="font-semibold">Live GPS Aktif — Mentor sedang dalam perjalanan menuju rumah Anda</p>
                                @if ($gps)
                                    <p class="mt-1 font-mono">
                                        Koordinat Terkini: {{ $gps['lat'] }}, {{ $gps['lng'] }} (Update: {{ $gps['updated_at'] }})
                                    </p>
                                @endif
                            </div>
                        @endif

                        {{-- Form Ajukan Reschedule (Saat status scheduled & > H-6 jam) --}}
                        @if ($jadwal->session_status->value === 'scheduled' && $jadwal->waktu_mulai->gt(now()->addHours(6)))
                            <div class="flex flex-wrap items-center gap-2 border-t border-zinc-800 pt-3">
                                <input
                                    wire:model="rescheduleTimes.{{ $jadwal->id }}"
                                    type="datetime-local"
                                    class="rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200"
                                >
                                <input
                                    wire:model="rescheduleReasons.{{ $jadwal->id }}"
                                    type="text"
                                    placeholder="Alasan pindah jadwal (min. H-6 jam)..."
                                    class="min-w-[200px] flex-1 rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200"
                                >
                                <button
                                    wire:click="requestReschedule({{ $jadwal->id }})"
                                    type="button"
                                    class="rounded-lg border border-amber-500/40 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-300 hover:bg-amber-500/20"
                                >
                                    Ajukan Reschedule
                                </button>
                            </div>
                        @endif

                        {{-- Panel Rating & Komplain Escrow 24 Jam (Saat sesi selesai) --}}
                        @if ($jadwal->session_status->value === 'selesai')
                            <div class="grid gap-3 border-t border-zinc-800 pt-3 md:grid-cols-2">
                                <div class="flex flex-wrap items-center gap-2 rounded-lg border border-zinc-800 bg-zinc-950/60 p-2.5">
                                    <select wire:model="ratingStars.{{ $jadwal->id }}" class="rounded-lg border border-zinc-700 bg-zinc-900 px-2 py-1 text-xs text-zinc-200">
                                        <option value="5">5 Bintang</option>
                                        <option value="4">4 Bintang</option>
                                        <option value="3">3 Bintang</option>
                                        <option value="2">2 Bintang</option>
                                        <option value="1">1 Bintang</option>
                                    </select>
                                    <input
                                        wire:model="ratingComments.{{ $jadwal->id }}"
                                        type="text"
                                        placeholder="Ulasan untuk mentor..."
                                        class="min-w-[140px] flex-1 rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1 text-xs text-zinc-200"
                                    >
                                    <button
                                        wire:click="submitRating({{ $jadwal->id }})"
                                        type="button"
                                        class="rounded-lg bg-emerald-500 px-3 py-1 text-xs font-semibold text-zinc-950 hover:bg-emerald-400"
                                    >
                                        Beri Rating
                                    </button>
                                </div>

                                @if ($jadwal->dispute_deadline && now()->lte($jadwal->dispute_deadline))
                                    <div class="flex flex-wrap items-center gap-2 rounded-lg border border-rose-500/25 bg-rose-500/5 p-2.5">
                                        <input
                                            wire:model="disputeReasons.{{ $jadwal->id }}"
                                            type="text"
                                            placeholder="Laporkan kendala sesi (sebelum {{ $jadwal->dispute_deadline->format('H:i') }} WIB)..."
                                            class="min-w-[160px] flex-1 rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1 text-xs text-zinc-200"
                                        >
                                        <button
                                            wire:click="raiseDispute({{ $jadwal->id }})"
                                            type="button"
                                            class="rounded-lg bg-rose-500 px-3 py-1 text-xs font-semibold text-white hover:bg-rose-400"
                                        >
                                            Ajukan Komplain
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
            @empty
                <p class="text-sm text-zinc-500">Belum ada jadwal sesi yang terbuat.</p>
            @endforelse
        </div>
    </div>

    {{-- Tugas & Pengumpulan Jawaban --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
        <h2 class="text-base font-semibold text-[#f2efe9]">Tugas Kelas &amp; Hasil Penilaian</h2>
        <div class="mt-4 space-y-3">
            @forelse ($tugasList as $tugas)
                @php($submission = $tugas->pengumpulanTugas->first())
                <div class="flex flex-col justify-between gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-4 md:flex-row md:items-center">
                    <div>
                        <p class="text-sm font-medium text-white">{{ $tugas->judul }}</p>
                        <p class="text-xs text-zinc-400">{{ $tugas->instruksi }}</p>
                        @if ($submission)
                            <p class="mt-1 text-xs text-emerald-400">
                                Status: Terkumpul &bull; Nilai: <strong>{{ $submission->nilai !== null ? $submission->nilai : 'Menunggu Penilaian' }}</strong>
                            </p>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        <input wire:model="tugasFiles.{{ $tugas->id }}" type="file" class="text-xs text-zinc-300">
                        <button
                            wire:click="submitTugas({{ $tugas->id }})"
                            type="button"
                            class="rounded-xl bg-sky-500 px-3.5 py-2 text-xs font-semibold text-zinc-950 hover:bg-sky-400"
                        >
                            Kirim Jawaban
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Belum ada tugas pada sesi belajar Anda.</p>
            @endforelse
        </div>
    </div>

    {{-- Webinar Live Sharing Terbuka --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
        <h2 class="text-base font-semibold text-[#f2efe9]">Webinar Live Sharing (Gratis untuk Siswa)</h2>
        <div class="mt-4 space-y-3">
            @forelse ($upcomingWebinars as $webinar)
                <div class="flex flex-col justify-between gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-4 md:flex-row md:items-center">
                    <div>
                        <p class="text-sm font-medium text-white">{{ $webinar->judul }}</p>
                        <p class="text-xs text-zinc-400">
                            Mentor: {{ $webinar->mentor?->user?->name }} &bull; {{ $webinar->waktu_mulai->format('d M Y, H:i') }} WIB
                            &bull; Kuota: {{ $webinar->pesertas_count }}/{{ $webinar->kuota_maksimal }}
                        </p>
                    </div>
                    <button
                        wire:click="joinLiveSharing({{ $webinar->id }})"
                        type="button"
                        class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400"
                    >
                        Daftar Webinar
                    </button>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Belum ada jadwal webinar Live Sharing dalam waktu dekat.</p>
            @endforelse
        </div>
    </div>
</div>