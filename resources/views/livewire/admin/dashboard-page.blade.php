<div class="space-y-6 p-4 md:p-6">
    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-[#f2efe9]">
            Admin Control Center — Bimbel Aqila
        </h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400">
            Pantau verifikasi mitra, eskalasi dispatch &amp; refund prorata, persetujuan reschedule, mediasi komplain escrow, dan batch payroll.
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

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.verifikasi-mitra') }}" class="rounded-2xl border border-zinc-800 bg-[#121215] p-5 hover:border-sky-500/40">
            <p class="text-xs uppercase tracking-wider text-zinc-400">Mitra Pending Verifikasi</p>
            <p class="mt-2 text-2xl font-semibold text-sky-400">{{ $pendingMentorsCount }}</p>
        </a>
        <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
            <p class="text-xs uppercase tracking-wider text-zinc-400">Pendaftaran Aktif</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-400">{{ $activeStudentsCount }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
            <p class="text-xs uppercase tracking-wider text-zinc-400">Eskalasi Auto-Dispatch</p>
            <p class="mt-2 text-2xl font-semibold text-amber-400">{{ $escalatedJadwals->count() }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
            <p class="text-xs uppercase tracking-wider text-zinc-400">Komplain / Reschedule</p>
            <p class="mt-2 text-2xl font-semibold text-rose-400">{{ $openDisputes->count() + $pendingReschedules->count() }}</p>
        </div>
    </div>

    {{-- Panel Eskalasi Auto-Dispatch: Manual Re-assign & Refund Prorata --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
        <h2 class="text-base font-semibold text-[#f2efe9]">Antrean Eskalasi Mentor (Manual Re-assign / Refund Prorata)</h2>
        <div class="mt-4 space-y-4">
            @forelse ($escalatedJadwals as $jadwal)
                @php
                    $pendaftaran = $jadwal->siswas->first()?->pendaftaran;
                    $totalSesi = max(1, (int) ($pendaftaran?->paketBelajar?->jumlah_pertemuan ?? 1));
                    $sisaSesi = (int) ($pendaftaran?->sisa_kuota_pertemuan ?? 0);
                    $estimasiRefund = $pendaftaran
                        ? round(((float) $pendaftaran->total_tagihan / $totalSesi) * $sisaSesi, 2)
                        : 0;
                @endphp
                <div class="space-y-3 rounded-xl border border-amber-500/30 bg-amber-500/5 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-mono text-xs text-amber-300">
                            Jadwal #{{ $jadwal->id }} &bull; {{ $jadwal->materi }} ({{ $jadwal->mode_layanan->value }})
                        </span>
                        <span class="text-xs text-zinc-400">
                            Waktu: {{ $jadwal->waktu_mulai->format('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    @if ($pendaftaran)
                        <p class="text-xs text-zinc-300">
                            Siswa: <strong class="text-white">{{ $pendaftaran->nama_siswa }}</strong> ({{ $pendaftaran->kode_pendaftaran }})
                            &bull; Sisa Kuota: <strong class="text-amber-300">{{ $sisaSesi }}/{{ $totalSesi }} sesi</strong>
                            &bull; Estimasi Refund Prorata: <strong class="text-emerald-400">Rp {{ number_format($estimasiRefund, 0, ',', '.') }}</strong>
                        </p>
                    @endif

                    <div class="grid gap-3 pt-1 lg:grid-cols-2">
                        {{-- Opsi A: Manual Re-assign Mentor --}}
                        <div class="flex flex-wrap items-center gap-2 rounded-xl border border-zinc-800 bg-zinc-900/70 p-3">
                            <select
                                wire:model="reassignMentorIds.{{ $jadwal->id }}"
                                class="min-w-[200px] flex-1 rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-200"
                            >
                                <option value="">-- Pilih Mentor Pengganti Aktif --</option>
                                @foreach ($activeMentors as $candMentor)
                                    <option value="{{ $candMentor->id }}">
                                        {{ $candMentor->user?->name ?? "Mentor #{$candMentor->id}" }} (Rating {{ $candMentor->rating_avg }})
                                    </option>
                                @endforeach
                            </select>
                            <button
                                wire:click="manualReassign({{ $jadwal->id }})"
                                wire:loading.attr="disabled"
                                type="button"
                                class="rounded-lg bg-sky-500 px-3.5 py-2 text-xs font-semibold text-zinc-950 hover:bg-sky-400 disabled:opacity-50"
                            >
                                Tugaskan Mentor
                            </button>
                        </div>

                        {{-- Opsi B: Refund Prorata & Batalkan Sisa Slot --}}
                        @if ($pendaftaran)
                            <div class="flex flex-wrap items-center gap-2 rounded-xl border border-zinc-800 bg-zinc-900/70 p-3">
                                <input
                                    wire:model="refundReasons.{{ $pendaftaran->id }}"
                                    type="text"
                                    placeholder="Alasan refund prorata..."
                                    class="min-w-[180px] flex-1 rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-200"
                                >
                                <button
                                    wire:click="processProrataRefund({{ $pendaftaran->id }})"
                                    wire:loading.attr="disabled"
                                    type="button"
                                    class="rounded-lg bg-rose-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-rose-400 disabled:opacity-50"
                                >
                                    Refund Prorata &amp; Lepas Slot
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Tidak ada jadwal dalam status eskalasi admin.</p>
            @endforelse
        </div>
    </div>

    {{-- Panel Persetujuan Reschedule --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
        <h2 class="text-base font-semibold text-[#f2efe9]">Permohonan Reschedule Menunggu Persetujuan</h2>
        <div class="mt-4 space-y-4">
            @forelse ($pendingReschedules as $reschedule)
                <div class="flex flex-col justify-between gap-4 rounded-xl border border-zinc-800 bg-zinc-900/50 p-4 md:flex-row md:items-center">
                    <div class="space-y-1">
                        <p class="text-xs font-mono text-sky-400">
                            Reschedule #{{ $reschedule->id }} &bull; Jadwal #{{ $reschedule->jadwal_id }} ({{ $reschedule->jadwal?->materi }})
                        </p>
                        <p class="text-sm text-zinc-200">
                            Pemohon: <strong>{{ $reschedule->requestedBy?->name }}</strong> &mdash; {{ $reschedule->alasan }}
                        </p>
                        <p class="text-xs text-zinc-400">
                            Jadwal Lama: <span class="line-through">{{ $reschedule->waktu_lama->format('d M Y, H:i') }}</span>
                            &rarr; Jadwal Baru: <strong class="text-emerald-400">{{ $reschedule->waktu_baru->format('d M Y, H:i') }} WIB</strong>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button
                            wire:click="reviewReschedule({{ $reschedule->id }}, true)"
                            wire:loading.attr="disabled"
                            type="button"
                            class="rounded-xl bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400 disabled:opacity-50"
                        >
                            Setujui Jadwal Baru
                        </button>
                        <button
                            wire:click="reviewReschedule({{ $reschedule->id }}, false)"
                            wire:loading.attr="disabled"
                            type="button"
                            class="rounded-xl border border-zinc-700 bg-zinc-800 px-3.5 py-2 text-xs font-semibold text-zinc-200 hover:border-rose-500/50 disabled:opacity-50"
                        >
                            Tolak
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Tidak ada permohonan reschedule yang tertunda.</p>
            @endforelse
        </div>
    </div>

    {{-- Panel Mediasi Komplain Escrow --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
        <h2 class="text-base font-semibold text-[#f2efe9]">Mediasi Komplain Sesi (Escrow Frozen)</h2>
        <div class="mt-4 space-y-4">
            @forelse ($openDisputes as $dispute)
                <div class="space-y-3 rounded-xl border border-rose-500/30 bg-rose-500/5 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-mono text-xs text-rose-300">Dispute #{{ $dispute->id }} &bull; Jadwal #{{ $dispute->jadwal_id }}</span>
                        <span class="text-xs text-zinc-400">Pelapor: {{ $dispute->raisedBy?->name }}</span>
                    </div>
                    <p class="text-sm text-zinc-200">{{ $dispute->alasan_komplain }}</p>
                    <input
                        wire:model="mediationNotes.{{ $dispute->id }}"
                        type="text"
                        placeholder="Catatan keputusan mediasi..."
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-200"
                    >
                    <div class="flex flex-wrap gap-2">
                        <button
                            wire:click="resolveDispute({{ $dispute->id }}, 'mentor')"
                            type="button"
                            class="rounded-xl bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400"
                        >
                            Menangkan Mentor (Cairkan Honor)
                        </button>
                        <button
                            wire:click="resolveDispute({{ $dispute->id }}, 'student')"
                            type="button"
                            class="rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-semibold text-zinc-950 hover:bg-amber-400"
                        >
                            Menangkan Siswa (+1 Kuota Pengganti)
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Tidak ada sengketa sesi yang perlu dimediasi.</p>
            @endforelse
        </div>
    </div>

    {{-- Panel Batch Payroll Mentor --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#121215] p-5">
        <h2 class="text-base font-semibold text-[#f2efe9]">Pencairan Batch Payroll Mentor (Ready for Payout)</h2>
        <div class="mt-4 space-y-4">
            @forelse ($readyPayoutGroups as $mentorId => $items)
                @php
                    $mentor = $items->first()?->mentor;
                    $grandTotal = (float) $items->sum('nominal_honor') + (float) $items->sum('nominal_transport');
                @endphp
                <div class="flex flex-col justify-between gap-4 rounded-xl border border-zinc-800 bg-zinc-900/50 p-4 md:flex-row md:items-center">
                    <div>
                        <p class="font-medium text-white">{{ $mentor?->user?->name ?? "Mentor #{$mentorId}" }}</p>
                        <p class="text-xs text-zinc-400">
                            {{ $items->count() }} sesi siap cair &bull; Total Transfer:
                            <span class="font-semibold text-emerald-400">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <input wire:model="transferProofs.{{ $mentorId }}" type="file" class="text-xs text-zinc-300">
                        <button
                            wire:click="processPayroll({{ $mentorId }})"
                            type="button"
                            class="rounded-xl bg-sky-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-sky-400"
                        >
                            Cairkan &amp; Simpan Bukti
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">Semua saldo siap cair mentor telah diproses.</p>
            @endforelse
        </div>
    </div>
</div>