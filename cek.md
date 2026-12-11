ws/livewire/siswa/dashboard-page.blade.php, resources/views/livewire/mentor/dashboard-page.blade.php, resources/views/livewire/admin/dashboard-page.blade.php
<?php

namespace App\Models;

use App\Enums\BatchPayoutStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('payout_mentors')]
#[Fillable([
    'mentor_id',
    'kode_payout',
    'total_honor',
    'total_transport',
    'grand_total',
    'bukti_transfer_path',
    'status',
    'paid_at',
])]
#[Hidden(['bukti_transfer_path'])]
class PayoutMentor extends Model
{
    protected $casts = [
        'total_honor' => 'decimal:2',
        'total_transport' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'status' => BatchPayoutStatus::class,
        'paid_at' => 'datetime',
    ];

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    /** @return HasMany<PayoutItem, $this> */
    public function payoutItems(): HasMany
    {
        return $this->hasMany(PayoutItem::class);
    }
}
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
                    {{ $daftar->paketBelajar?->nama_paket }} â€” {{ $daftar->materi_dipilih }}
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
                                <p class="font-semibold">Live GPS Aktif â€” Mentor sedang dalam perjalanan menuju rumah Anda</p>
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
            {{ $mentor->is_online ? 'ONLINE â€” Siap Order' : 'OFFLINE â€” Sedang Libur' }}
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
                            <p class="font-medium text-white">{{ $jadwal->materi }} â€” {{ $pendaftaran?->nama_siswa }}</p>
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
<div class="space-y-6 p-4 md:p-6">
    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-[#121215]">
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-[#f2efe9]">
            Admin Control Center â€” Bimbel Aqila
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