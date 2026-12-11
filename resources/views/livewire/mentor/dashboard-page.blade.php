<div class="space-y-6 p-4 md:p-6">
    {{-- Header & Online Toggle --}}
    <div class="flex flex-col gap-4 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215] sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-[#f2efe9]">
                Dashboard Mitra Pengajar
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                Status Verifikasi: <span class="font-medium text-emerald-500">{{ strtoupper($mentor->verification_status->value) }}</span>
                &bull; Rating: <span class="font-medium text-sky-400">&#9733; {{ number_format((float) $mentor->rating_avg, 2) }}</span>
            </p>
        </div>

        <button
            wire:click="toggleOnline"
            type="button"
            class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium transition {{ $mentor->is_online ? 'bg-emerald-500/15 text-emerald-400 ring-1 ring-emerald-500/40' : 'bg-zinc-800 text-zinc-300' }}"
        >
            <span class="h-2.5 w-2.5 rounded-full {{ $mentor->is_online ? 'bg-emerald-400 animate-pulse' : 'bg-zinc-500' }}"></span>
            {{ $mentor->is_online ? 'ONLINE — Siap Order' : 'OFFLINE — Sedang Libur' }}
        </button>
    </div>

    {{-- Alerts --}}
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

    {{-- Ringkasan Dompet Escrow --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-400">Escrow Tertahan (24 Jam)</p>
            <p class="mt-2 text-2xl font-semibold text-amber-400">Rp {{ number_format((float) $pendingEscrow, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-400">Saldo Siap Cair (Payroll)</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-400">Rp {{ number_format((float) $readyPayout, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Order Masuk (SLA 30 Menit) --}}
    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
        <h2 class="text-base font-semibold text-zinc-900 dark:text-[#f2efe9]">Order Masuk (Batas Respon SLA 30 Menit)</h2>

        <div class="mt-4 space-y-3">
            @forelse ($incomingOrders as $order)
                @php($pendaftaran = $order->siswas->first()?->pendaftaran)
                <div class="flex flex-col justify-between gap-4 rounded-xl border border-sky-500/30 bg-sky-500/5 p-4 md:flex-row md:items-center">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="rounded-md bg-sky-500/20 px-2 py-0.5 text-xs font-medium text-sky-300">
                                {{ $order->mode_layanan->value }} &bull; {{ $order->metode_belajar->value }}
                            </span>
                            <span class="text-xs text-amber-400">
                                SLA habis: {{ $order->sla_expired_at?->format('H:i') }} WIB
                            </span>
                        </div>
                        <p class="font-medium text-zinc-900 dark:text-white">
                            {{ $order->materi }} ({{ $pendaftaran?->paketBelajar?->jenjang?->value }})
                        </p>
                        <p class="text-xs text-zinc-400">
                            Jadwal Mulai: {{ $order->waktu_mulai->translatedFormat('d M Y, H:i') }} WIB
                            &bull; Estimasi Jarak: {{ number_format((float) ($pendaftaran?->estimasi_jarak_km ?? 0), 1) }} km
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            wire:click="rejectOrder({{ $order->id }})"
                            type="button"
                            class="rounded-xl border border-zinc-700 px-3.5 py-2 text-xs font-medium text-zinc-300 hover:bg-zinc-800"
                        >
                            Tolak
                        </button>
                        <button
                            wire:click="acceptOrder({{ $order->id }})"
                            type="button"
                            class="rounded-xl bg-sky-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-sky-400"
                        >
                            Terima Order
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Belum ada order baru yang menunggu konfirmasi.</p>
            @endforelse
        </div>
    </div>

    {{-- Jadwal Aktif, Kontrol GPS & Penyelesaian Sesi + Akademik --}}
    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-[#f2efe9]">Jadwal Aktif, Presensi &amp; Modul Akademik</h2>
            <div class="flex items-center gap-2 text-xs text-zinc-400">
                <label>Lat:</label>
                <input wire:model="currentLat" type="text" class="w-28 rounded-lg border border-zinc-700 bg-zinc-900 px-2 py-1 text-zinc-200">
                <label>Lng:</label>
                <input wire:model="currentLng" type="text" class="w-28 rounded-lg border border-zinc-700 bg-zinc-900 px-2 py-1 text-zinc-200">
            </div>
        </div>

        <div class="mt-4 space-y-4">
            @forelse ($activeSchedules as $jadwal)
                @php($pendaftaran = $jadwal->siswas->first()?->pendaftaran)
                <div class="space-y-4 rounded-xl border border-zinc-800 bg-zinc-900/50 p-4">
                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                        <div class="space-y-1">
                            <span class="rounded-md bg-emerald-500/15 px-2 py-0.5 text-xs font-medium text-emerald-400">
                                {{ strtoupper($jadwal->session_status->value) }}
                            </span>
                            <p class="font-medium text-white">{{ $jadwal->materi }} — {{ $pendaftaran?->nama_siswa }}</p>
                            <p class="text-xs text-zinc-400">
                                {{ $jadwal->waktu_mulai->translatedFormat('d M Y, H:i') }} WIB &bull; Alamat: {{ $pendaftaran?->alamat_siswa }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if ($jadwal->mode_layanan->value === 'HomeVisit')
                                @if ($jadwal->session_status->value === 'scheduled')
                                    <button
                                        wire:click="startJourney({{ $jadwal->id }})"
                                        type="button"
                                        class="rounded-xl bg-sky-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-sky-400"
                                    >
                                        Mulai Berangkat (Live GPS)
                                    </button>
                                @elseif ($jadwal->session_status->value === 'berangkat')
                                    <button
                                        wire:click="arriveAtLocation({{ $jadwal->id }})"
                                        type="button"
                                        class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400"
                                    >
                                        Konfirmasi Tiba (Geofence &lt; 200m)
                                    </button>
                                @endif
                            @elseif ($jadwal->mode_layanan->value === 'Online' && $jadwal->link_zoom)
                                <a
                                    href="{{ $jadwal->link_zoom }}"
                                    target="_blank"
                                    class="rounded-xl bg-sky-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-sky-400"
                                >
                                    Buka Host Zoom
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Panel Selesaikan Sesi & Masuk Escrow --}}
                    <div class="grid gap-3 border-t border-zinc-800 pt-3 lg:grid-cols-3">
                        <div class="space-y-2 rounded-lg border border-zinc-800 bg-zinc-950/60 p-3">
                            <p class="text-xs font-semibold text-emerald-400">1. Selesaikan Sesi &amp; Presensi</p>
                            <input
                                wire:model="sessionNotes.{{ $jadwal->id }}"
                                type="text"
                                placeholder="Ringkasan materi yang diajarkan..."
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200"
                            >
                            <input wire:model="sessionPhotos.{{ $jadwal->id }}" type="file" class="w-full text-[11px] text-zinc-400">
                            <button
                                wire:click="completeSession({{ $jadwal->id }})"
                                wire:loading.attr="disabled"
                                type="button"
                                class="w-full rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-semibold text-zinc-950 hover:bg-emerald-400"
                            >
                                Selesaikan Sesi
                            </button>
                        </div>

                        <div class="space-y-2 rounded-lg border border-zinc-800 bg-zinc-950/60 p-3">
                            <p class="text-xs font-semibold text-sky-400">2. Unggah Modul / Materi Ajar</p>
                            <input
                                wire:model="materiTitles.{{ $jadwal->id }}"
                                type="text"
                                placeholder="Judul modul PDF..."
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200"
                            >
                            <input wire:model="materiFiles.{{ $jadwal->id }}" type="file" class="w-full text-[11px] text-zinc-400">
                            <button
                                wire:click="uploadMateri({{ $jadwal->id }})"
                                wire:loading.attr="disabled"
                                type="button"
                                class="w-full rounded-lg bg-sky-500 px-3 py-1.5 text-xs font-semibold text-zinc-950 hover:bg-sky-400"
                            >
                                Unggah Materi
                            </button>
                        </div>

                        <div class="space-y-2 rounded-lg border border-zinc-800 bg-zinc-950/60 p-3">
                            <p class="text-xs font-semibold text-amber-400">3. Berikan Tugas Latihan</p>
                            <input
                                wire:model="tugasTitles.{{ $jadwal->id }}"
                                type="text"
                                placeholder="Judul tugas..."
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200"
                            >
                            <input
                                wire:model="tugasInstructions.{{ $jadwal->id }}"
                                type="text"
                                placeholder="Instruksi pengerjaan..."
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200"
                            >
                            <button
                                wire:click="createTugas({{ $jadwal->id }})"
                                wire:loading.attr="disabled"
                                type="button"
                                class="w-full rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-semibold text-zinc-950 hover:bg-amber-400"
                            >
                                Terbitkan Tugas
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Tidak ada jadwal aktif saat ini.</p>
            @endforelse
        </div>
    </div>

    {{-- Penilaian Tugas Siswa --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
        <h2 class="text-base font-semibold text-[#f2efe9]">Jawaban Tugas Menunggu Penilaian</h2>
        <div class="mt-4 space-y-3">
            @forelse ($ungradedSubmissions as $sub)
                <div class="flex flex-col justify-between gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-4 md:flex-row md:items-center">
                    <div>
                        <p class="text-sm font-medium text-white">{{ $sub->tugas?->judul }} &mdash; {{ $sub->siswa?->name }}</p>
                        <p class="text-xs text-zinc-400">Dikumpulkan: {{ $sub->submitted_at->format('d M Y, H:i') }} WIB</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <input
                            wire:model="gradeScores.{{ $sub->id }}"
                            type="number"
                            min="0"
                            max="100"
                            placeholder="Nilai (0-100)"
                            class="w-28 rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200"
                        >
                        <input
                            wire:model="gradeFeedbacks.{{ $sub->id }}"
                            type="text"
                            placeholder="Catatan evaluasi..."
                            class="w-48 rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200"
                        >
                        <button
                            wire:click="gradeSubmission({{ $sub->id }})"
                            type="button"
                            class="rounded-lg bg-emerald-500 px-3.5 py-1.5 text-xs font-semibold text-zinc-950 hover:bg-emerald-400"
                        >
                            Simpan Nilai
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Semua jawaban tugas siswa sudah dinilai.</p>
            @endforelse
        </div>
    </div>

    {{-- Webinar Live Sharing (Terisolasi dari Nilai Kelas) --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
        <h2 class="text-base font-semibold text-[#f2efe9]">Jadwalkan Webinar Live Sharing (Gratis / Terbuka)</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-4">
            <input wire:model="liveTitle" type="text" placeholder="Judul webinar..." class="rounded-xl border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-200 sm:col-span-2">
            <input wire:model="liveStart" type="datetime-local" class="rounded-xl border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-200">
            <button
                wire:click="createLiveSharing"
                type="button"
                class="rounded-xl bg-sky-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-sky-400"
            >
                Buat Sesi Live Sharing
            </button>
        </div>

        @if ($liveSharings->isNotEmpty())
            <div class="mt-4 space-y-2">
                @foreach ($liveSharings as $ls)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-zinc-800 bg-zinc-900/40 px-4 py-2.5 text-xs">
                        <span class="font-medium text-white">{{ $ls->judul }} ({{ $ls->waktu_mulai->format('d M Y, H:i') }} WIB)</span>
                        <span class="text-emerald-400">Peserta: {{ $ls->pesertas_count }}/{{ $ls->kuota_maksimal }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>