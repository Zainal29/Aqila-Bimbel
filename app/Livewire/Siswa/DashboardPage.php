<?php

declare(strict_types=1);

namespace App\Livewire\Siswa;

use App\Actions\Dispute\RaiseDisputeAction;
use App\Actions\Lms\LiveSharingAction;
use App\Actions\Lms\ManageTugasAction;
use App\Actions\Lms\SubmitRatingAction;
use App\Actions\Reschedule\RequestRescheduleAction;
use App\Enums\LiveSharingStatus;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\Laporan;
use App\Models\LiveSharing;
use App\Models\MateriAjar;
use App\Models\Pendaftaran;
use App\Models\Tugas;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use RuntimeException;
use Throwable;

#[Layout('layouts.app')]
#[Title('Dashboard Siswa & Orang Tua — Bimbel Aqila')]
class DashboardPage extends Component
{
    use WithFileUploads;

    /** @var array<int, string> */
    public array $rescheduleTimes = [];

    /** @var array<int, string> */
    public array $rescheduleReasons = [];

    /** @var array<int, string> */
    public array $disputeReasons = [];

    /** @var array<int, int> */
    public array $ratingStars = [];

    /** @var array<int, string> */
    public array $ratingComments = [];

    /** @var array<int, mixed> */
    public array $tugasFiles = [];

    public ?string $feedbackMessage = null;

    public ?string $errorMessage = null;

    public function requestReschedule(int $jadwalId, RequestRescheduleAction $action): void
    {
        try {
            $user = Auth::user();
            if (! $user instanceof User) {
                throw new RuntimeException('Sesi login tidak valid.');
            }

            $rawNewTime = $this->rescheduleTimes[$jadwalId] ?? '';
            $reason = trim((string) ($this->rescheduleReasons[$jadwalId] ?? ''));
            if ($rawNewTime === '' || $reason === '') {
                throw new RuntimeException('Waktu baru dan alasan reschedule wajib diisi.');
            }

            $jadwal = Jadwal::findOrFail($jadwalId);
            $duration = max(30, (int) $jadwal->waktu_mulai->diffInMinutes($jadwal->waktu_selesai));
            $newStart = CarbonImmutable::parse($rawNewTime);

            $action->execute($jadwal, $user, $newStart, $newStart->addMinutes($duration), $reason);

            unset($this->rescheduleTimes[$jadwalId], $this->rescheduleReasons[$jadwalId]);
            $this->feedbackMessage = "Permohonan reschedule jadwal #{$jadwalId} terkirim dan menunggu persetujuan Admin.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function raiseDispute(int $jadwalId, RaiseDisputeAction $action): void
    {
        try {
            $reason = trim((string) ($this->disputeReasons[$jadwalId] ?? ''));
            if ($reason === '') {
                throw new RuntimeException('Alasan komplain wajib diisi.');
            }

            $action->execute($jadwalId, (int) Auth::id(), $reason);

            unset($this->disputeReasons[$jadwalId]);
            $this->feedbackMessage = "Komplain sesi #{$jadwalId} tercatat. Dana honor mentor dibekukan sementara untuk mediasi Admin.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function submitRating(int $jadwalId, SubmitRatingAction $action): void
    {
        try {
            $stars = (int) ($this->ratingStars[$jadwalId] ?? 5);
            $comment = $this->ratingComments[$jadwalId] ?? null;

            $action->execute($jadwalId, (int) Auth::id(), $stars, $comment, true);

            unset($this->ratingStars[$jadwalId], $this->ratingComments[$jadwalId]);
            $this->feedbackMessage = "Terima kasih! Rating {$stars} bintang untuk sesi #{$jadwalId} telah tersimpan.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function submitTugas(int $tugasId, ManageTugasAction $action): void
    {
        try {
            $user = Auth::user();
            if (! $user instanceof User) {
                throw new RuntimeException('Sesi login tidak valid.');
            }

            $file = $this->tugasFiles[$tugasId] ?? null;
            if (! $file) {
                throw new RuntimeException('Silakan pilih file jawaban tugas terlebih dahulu.');
            }

            $tugas = Tugas::findOrFail($tugasId);
            $action->submitJawaban($tugas, $user, $file);

            unset($this->tugasFiles[$tugasId]);
            $this->feedbackMessage = "Jawaban untuk tugas \"{$tugas->judul}\" berhasil dikirim.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function joinLiveSharing(int $liveSharingId, LiveSharingAction $action): void
    {
        try {
            $user = Auth::user();
            if (! $user instanceof User) {
                throw new RuntimeException('Sesi login tidak valid.');
            }

            $session = LiveSharing::findOrFail($liveSharingId);
            $action->registerParticipant($session, $user->name, $user->email, $user->no_wa, $user);

            $this->feedbackMessage = "Anda berhasil terdaftar pada webinar \"{$session->judul}\".";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function render(): View
    {
        $userId = Auth::id();

        $pendaftarans = Pendaftaran::with(['paketBelajar', 'selectedMentor.user'])
            ->where('siswa_user_id', $userId)
            ->latest()
            ->get();

        $jadwalSiswas = JadwalSiswa::with(['jadwal.mentor.user', 'jadwal.mentor.lokasi'])
            ->where('siswa_user_id', $userId)
            ->get()
            ->sortBy(fn (JadwalSiswa $item) => $item->jadwal?->waktu_mulai);

        $jadwalIds = $jadwalSiswas->pluck('jadwal_id')->filter()->unique()->all();

        $materis = MateriAjar::whereIn('jadwal_id', $jadwalIds)
            ->latest()
            ->get();

        $tugasList = Tugas::with(['pengumpulanTugas' => fn ($q) => $q->where('siswa_user_id', $userId)])
            ->whereIn('jadwal_id', $jadwalIds)
            ->latest()
            ->get();

        $laporans = Laporan::where('siswa_user_id', $userId)
            ->latest()
            ->get();

        $upcomingWebinars = LiveSharing::with('mentor.user')
            ->withCount('pesertas')
            ->whereIn('status', [LiveSharingStatus::Upcoming, LiveSharingStatus::Live])
            ->orderBy('waktu_mulai')
            ->get();

        $liveTrackingData = [];
        foreach ($jadwalSiswas as $item) {
            $jadwal = $item->jadwal;
            if ($jadwal && $jadwal->session_status->value === 'berangkat') {
                $raw = Redis::get("geo:session:{$jadwal->id}");
                $liveTrackingData[$jadwal->id] = $raw ? json_decode($raw, true) : null;
            }
        }

        return view('livewire.siswa.dashboard-page', [
            'pendaftarans' => $pendaftarans,
            'jadwalSiswas' => $jadwalSiswas,
            'materis' => $materis,
            'tugasList' => $tugasList,
            'laporans' => $laporans,
            'upcomingWebinars' => $upcomingWebinars,
            'liveTrackingData' => $liveTrackingData,
        ]);
    }
}
