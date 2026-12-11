<?php

declare(strict_types=1);

namespace App\Livewire\Mentor;

use App\Actions\Dispatch\AcceptOrderAction;
use App\Actions\Dispatch\RejectOrderAction;
use App\Actions\Lms\LiveSharingAction;
use App\Actions\Lms\ManageTugasAction;
use App\Actions\Lms\UploadMateriAjarAction;
use App\Actions\Session\CompleteSessionAction;
use App\Actions\Session\StartLiveTrackingAction;
use App\Actions\Session\ValidateGeofenceAction;
use App\Enums\DispatchStatus;
use App\Enums\EscrowStatus;
use App\Enums\MateriVisibility;
use App\Enums\SessionStatus;
use App\Enums\StatusHadir;
use App\Models\Jadwal;
use App\Models\LiveSharing;
use App\Models\Mentor;
use App\Models\PayoutItem;
use App\Models\PengumpulanTugas;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use RuntimeException;
use Throwable;

#[Layout('layouts.app')]
#[Title('Dashboard Mentor — Bimbel Aqila')]
class DashboardPage extends Component
{
    use WithFileUploads;

    public float $currentLat = -6.99320000;

    public float $currentLng = 110.42030000;

    /** @var array<int, string> */
    public array $sessionNotes = [];

    /** @var array<int, mixed> */
    public array $sessionPhotos = [];

    /** @var array<int, string> */
    public array $materiTitles = [];

    /** @var array<int, mixed> */
    public array $materiFiles = [];

    /** @var array<int, string> */
    public array $tugasTitles = [];

    /** @var array<int, string> */
    public array $tugasInstructions = [];

    /** @var array<int, string> */
    public array $tugasDeadlines = [];

    /** @var array<int, string|float> */
    public array $gradeScores = [];

    /** @var array<int, string> */
    public array $gradeFeedbacks = [];

    public string $liveTitle = '';

    public string $liveJenjang = 'SMP';

    public string $liveStart = '';

    public int $liveQuota = 50;

    public ?string $feedbackMessage = null;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->liveStart = now()->addDays(2)->setHour(19)->startOfHour()->format('Y-m-d\TH:00');
    }

    public function toggleOnline(): void
    {
        $mentor = $this->getMentor();
        $mentor->update(['is_online' => ! $mentor->is_online]);

        $this->feedbackMessage = $mentor->is_online
            ? 'Status Anda sekarang ONLINE dan siap menerima auto-order.'
            : 'Status Anda sekarang OFFLINE (Libur).';
        $this->errorMessage = null;
    }

    public function acceptOrder(int $jadwalId, AcceptOrderAction $action): void
    {
        try {
            $action->execute($jadwalId, $this->getMentor()->id);
            $this->feedbackMessage = 'Order berhasil diterima! Alamat lengkap siswa telah dibuka.';
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function rejectOrder(int $jadwalId, RejectOrderAction $action): void
    {
        $action->execute($jadwalId, $this->getMentor()->id);
        $this->feedbackMessage = 'Order ditolak dan dialihkan ke kandidat mentor berikutnya.';
        $this->errorMessage = null;
    }

    public function startJourney(int $jadwalId, StartLiveTrackingAction $action): void
    {
        try {
            $action->execute($jadwalId, $this->getMentor()->id, $this->currentLat, $this->currentLng);
            $this->feedbackMessage = 'Live GPS tracking dimulai. Lokasi Anda kini terpantau orang tua.';
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function arriveAtLocation(int $jadwalId, ValidateGeofenceAction $action): void
    {
        try {
            $action->execute($jadwalId, $this->getMentor()->id, $this->currentLat, $this->currentLng);
            $this->feedbackMessage = 'Geofencing valid (< 200m)! GPS stream dihentikan dan sesi siap dimulai.';
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function completeSession(int $jadwalId, CompleteSessionAction $action): void
    {
        try {
            $mentor = $this->getMentor();
            $jadwal = Jadwal::with('siswas')->findOrFail($jadwalId);

            $note = trim((string) ($this->sessionNotes[$jadwalId] ?? ''));
            if ($note === '') {
                throw new RuntimeException('Ringkasan materi pertemuan wajib diisi sebelum menyelesaikan sesi.');
            }

            $attendances = $jadwal->siswas->map(fn ($js): array => [
                'siswa_user_id' => (int) $js->siswa_user_id,
                'status_hadir' => StatusHadir::Hadir,
            ])->all();

            $photo = $this->sessionPhotos[$jadwalId] ?? null;
            $action->execute($jadwalId, $mentor->id, $attendances, $note, $photo);

            unset($this->sessionNotes[$jadwalId], $this->sessionPhotos[$jadwalId]);
            $this->feedbackMessage = "Sesi #{$jadwalId} selesai dicatat! Honor masuk escrow 24 jam.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function uploadMateri(int $jadwalId, UploadMateriAjarAction $action): void
    {
        try {
            $mentor = $this->getMentor();
            $jadwal = Jadwal::with('siswas.pendaftaran.paketBelajar')->findOrFail($jadwalId);
            $pendaftaran = $jadwal->siswas->first()?->pendaftaran;

            $judul = trim((string) ($this->materiTitles[$jadwalId] ?? ''));
            $file = $this->materiFiles[$jadwalId] ?? null;

            if ($judul === '' || ! $file) {
                throw new RuntimeException('Judul materi dan file PDF/modul wajib diisi.');
            }

            $jenjang = $pendaftaran?->paketBelajar?->jenjang->value ?? 'SMP';
            $action->execute(
                $mentor,
                $judul,
                $jenjang,
                $jadwal->materi,
                $file,
                MateriVisibility::SessionOnly,
                $jadwal,
                $pendaftaran?->paket_belajar_id,
            );

            unset($this->materiTitles[$jadwalId], $this->materiFiles[$jadwalId]);
            $this->feedbackMessage = "Materi \"{$judul}\" berhasil diunggah untuk sesi #{$jadwalId}.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function createTugas(int $jadwalId, ManageTugasAction $action): void
    {
        try {
            $mentor = $this->getMentor();
            $jadwal = Jadwal::findOrFail($jadwalId);

            $judul = trim((string) ($this->tugasTitles[$jadwalId] ?? ''));
            $instruksi = trim((string) ($this->tugasInstructions[$jadwalId] ?? ''));
            $rawDeadline = $this->tugasDeadlines[$jadwalId] ?? null;
            $deadline = $rawDeadline ? CarbonImmutable::parse($rawDeadline) : now()->addDays(3);

            $action->createTugas($mentor, $jadwal, $judul, $instruksi, $deadline);

            unset($this->tugasTitles[$jadwalId], $this->tugasInstructions[$jadwalId], $this->tugasDeadlines[$jadwalId]);
            $this->feedbackMessage = "Tugas \"{$judul}\" berhasil diterbitkan ke siswa.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function gradeSubmission(int $pengumpulanId, ManageTugasAction $action): void
    {
        try {
            $mentor = $this->getMentor();
            $pengumpulan = PengumpulanTugas::findOrFail($pengumpulanId);
            $score = (float) ($this->gradeScores[$pengumpulanId] ?? -1);
            $feedback = $this->gradeFeedbacks[$pengumpulanId] ?? null;

            $action->gradeJawaban($pengumpulan, $mentor, $score, $feedback);

            unset($this->gradeScores[$pengumpulanId], $this->gradeFeedbacks[$pengumpulanId]);
            $this->feedbackMessage = "Nilai tugas #{$pengumpulanId} berhasil disimpan.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function createLiveSharing(LiveSharingAction $action): void
    {
        try {
            $mentor = $this->getMentor();
            $start = CarbonImmutable::parse($this->liveStart);

            $session = $action->createSession(
                $mentor,
                $this->liveTitle,
                $start,
                $start->addMinutes(90),
                'Sesi webinar berbagi materi terbuka bersama mentor Bimbel Aqila.',
                $this->liveJenjang,
                null,
                $this->liveQuota,
            );

            $this->liveTitle = '';
            $this->feedbackMessage = "Webinar \"{$session->judul}\" berhasil dijadwalkan dengan link Zoom otomatis.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    private function getMentor(): Mentor
    {
        /** @var Mentor $mentor */
        $mentor = Mentor::where('user_id', Auth::id())->firstOrFail();

        return $mentor;
    }

    public function render(): View
    {
        $mentor = $this->getMentor();

        $incomingOrders = Jadwal::with('siswas.pendaftaran.paketBelajar')
            ->where('mentor_id', $mentor->id)
            ->where('dispatch_status', DispatchStatus::MenungguMentor)
            ->orderBy('sla_expired_at')
            ->get();

        $activeSchedules = Jadwal::with('siswas.pendaftaran.paketBelajar')
            ->where('mentor_id', $mentor->id)
            ->where('dispatch_status', DispatchStatus::Diterima)
            ->whereIn('session_status', [
                SessionStatus::Scheduled,
                SessionStatus::Berangkat,
                SessionStatus::Tiba,
                SessionStatus::Berlangsung,
            ])
            ->orderBy('waktu_mulai')
            ->get();

        $ungradedSubmissions = PengumpulanTugas::with(['tugas', 'siswa'])
            ->whereHas('tugas', fn ($q) => $q->where('mentor_id', $mentor->id))
            ->whereNull('graded_at')
            ->latest('submitted_at')
            ->get();

        $liveSharings = LiveSharing::withCount('pesertas')
            ->where('mentor_id', $mentor->id)
            ->latest('waktu_mulai')
            ->take(5)
            ->get();

        $pendingEscrow = PayoutItem::where('mentor_id', $mentor->id)
            ->where('escrow_status', EscrowStatus::PendingSettlement)
            ->sum('nominal_honor');

        $readyPayout = PayoutItem::where('mentor_id', $mentor->id)
            ->where('escrow_status', EscrowStatus::ReadyForPayout)
            ->sum('nominal_honor');

        return view('livewire.mentor.dashboard-page', [
            'mentor' => $mentor,
            'incomingOrders' => $incomingOrders,
            'activeSchedules' => $activeSchedules,
            'ungradedSubmissions' => $ungradedSubmissions,
            'liveSharings' => $liveSharings,
            'pendingEscrow' => $pendingEscrow,
            'readyPayout' => $readyPayout,
        ]);
    }
}
