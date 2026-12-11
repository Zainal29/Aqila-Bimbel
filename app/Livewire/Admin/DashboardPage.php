<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Actions\Admin\ConfirmManualPaymentAndScheduleAction;
use App\Actions\Admin\ManualReassignMentorAction;
use App\Actions\Dispute\ResolveDisputeAction;
use App\Actions\Finance\ProcessBatchPayrollAction;
use App\Actions\Finance\ProcessProrataRefundAction;
use App\Actions\Reschedule\ReviewRescheduleAction;
use App\Enums\DispatchStatus;
use App\Enums\DisputeStatus;
use App\Enums\EscrowStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\RescheduleStatus;
use App\Enums\VerificationStatus;
use App\Models\Jadwal;
use App\Models\Mentor;
use App\Models\PayoutItem;
use App\Models\Pendaftaran;
use App\Models\RescheduleLog;
use App\Models\SessionDispute;
use App\Models\User;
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
#[Title('Admin Control Center — Bimbel Aqila')]
class DashboardPage extends Component
{
    use WithFileUploads;

    /** @var array<int, string> */
    public array $mediationNotes = [];

    /** @var array<int, mixed> */
    public array $transferProofs = [];

    /** @var array<int, int|string> */
    public array $reassignMentorIds = [];

    /** @var array<int, string> */
    public array $refundReasons = [];

    /** @var array<int, int|string> */
    public array $initialMentorIds = [];

    /** @var array<int, string> */
    public array $initialScheduleTimes = [];

    public ?string $feedbackMessage = null;

    public ?string $errorMessage = null;

    public function confirmManualPayment(int $pendaftaranId, ConfirmManualPaymentAndScheduleAction $action): void
    {
        try {
            $admin = Auth::user();
            if (! $admin instanceof User) {
                throw new RuntimeException('Sesi login Admin tidak valid.');
            }

            $pendaftaran = Pendaftaran::query()->findOrFail($pendaftaranId);
            $updated = $action->confirmPayment($pendaftaran, $admin);

            $this->feedbackMessage = "Pembayaran {$updated->kode_pendaftaran} ({$updated->nama_siswa}) berhasil dikonfirmasi LUNAS & akun siswa aktif.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function assignFirstSchedule(int $pendaftaranId, ConfirmManualPaymentAndScheduleAction $action): void
    {
        try {
            $admin = Auth::user();
            if (! $admin instanceof User) {
                throw new RuntimeException('Sesi login Admin tidak valid.');
            }

            $mentorId = (int) ($this->initialMentorIds[$pendaftaranId] ?? 0);
            $rawTime = trim((string) ($this->initialScheduleTimes[$pendaftaranId] ?? ''));

            if ($mentorId <= 0 || $rawTime === '') {
                throw new RuntimeException('Pilih mentor dan waktu sesi pertama terlebih dahulu.');
            }

            $pendaftaran = Pendaftaran::query()->findOrFail($pendaftaranId);
            $mentor = Mentor::query()->with('user')->findOrFail($mentorId);
            $waktuMulai = CarbonImmutable::parse($rawTime);

            $jadwal = $action->assignMentorAndSchedule($pendaftaran, $mentor, $waktuMulai, $admin, true);
            unset($this->initialMentorIds[$pendaftaranId], $this->initialScheduleTimes[$pendaftaranId]);

            $this->feedbackMessage = "Jadwal #{$jadwal->id} ({$pendaftaran->nama_siswa}) berhasil ditetapkan ke Mentor {$mentor->user->name} pada {$waktuMulai->format('d M Y, H:i')} WIB.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function manualReassign(int $jadwalId, ManualReassignMentorAction $action): void
    {
        try {
            $admin = Auth::user();
            if (! $admin instanceof User) {
                throw new RuntimeException('Sesi login Admin tidak valid.');
            }

            $mentorId = (int) ($this->reassignMentorIds[$jadwalId] ?? 0);
            if ($mentorId <= 0) {
                throw new RuntimeException('Pilih mentor pengganti terlebih dahulu sebelum menugaskan ulang.');
            }

            $jadwal = Jadwal::query()->findOrFail($jadwalId);
            $mentor = Mentor::query()->with('user')->findOrFail($mentorId);

            $action->execute($jadwal, $mentor, $admin);
            unset($this->reassignMentorIds[$jadwalId]);

            $this->feedbackMessage = "Jadwal #{$jadwalId} berhasil ditugaskan ulang ke {$mentor->user->name} (SLA 30 menit aktif).";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function processProrataRefund(int $pendaftaranId, ProcessProrataRefundAction $action): void
    {
        try {
            $admin = Auth::user();
            if (! $admin instanceof User) {
                throw new RuntimeException('Sesi login Admin tidak valid.');
            }

            $pendaftaran = Pendaftaran::query()->findOrFail($pendaftaranId);
            $alasan = trim((string) ($this->refundReasons[$pendaftaranId] ?? 'Mentor pengganti belum tersedia; dana sisa sesi direfund penuh secara prorata.'));

            $refund = $action->execute($pendaftaran, $admin, $alasan);
            unset($this->refundReasons[$pendaftaranId]);

            $nominal = number_format((float) $refund->nominal_refund, 0, ',', '.');
            $this->feedbackMessage = "Refund prorata {$pendaftaran->kode_pendaftaran} sebesar Rp {$nominal} berhasil diproses & slot dilepas.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function reviewReschedule(int $rescheduleLogId, bool $approve, ReviewRescheduleAction $action): void
    {
        try {
            $admin = Auth::user();
            if (! $admin instanceof User) {
                throw new RuntimeException('Sesi login Admin tidak valid.');
            }

            $log = RescheduleLog::query()->findOrFail($rescheduleLogId);
            $action->execute($log, $admin, $approve);

            $label = $approve ? 'disetujui' : 'ditolak';
            $this->feedbackMessage = "Permohonan reschedule #{$rescheduleLogId} berhasil {$label}.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function resolveDispute(int $disputeId, string $outcome, ResolveDisputeAction $action): void
    {
        try {
            $decision = $outcome === 'mentor'
                ? DisputeStatus::ResolvedMentorWin
                : DisputeStatus::ResolvedStudentWin;

            $note = $this->mediationNotes[$disputeId] ?? 'Keputusan mediasi oleh Admin.';
            $action->execute($disputeId, (int) Auth::id(), $decision, $note);

            $this->feedbackMessage = "Dispute #{$disputeId} berhasil dimediasi ({$decision->value}).";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function processPayroll(int $mentorId, ProcessBatchPayrollAction $action): void
    {
        try {
            $file = $this->transferProofs[$mentorId] ?? null;
            if (! $file) {
                throw new RuntimeException('Silakan pilih file bukti transfer bank terlebih dahulu.');
            }

            $payout = $action->execute($mentorId, $file);
            unset($this->transferProofs[$mentorId]);

            $this->feedbackMessage = "Batch Payroll {$payout->kode_payout} berhasil dicairkan.";
            $this->errorMessage = null;
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
            $this->feedbackMessage = null;
        }
    }

    public function render(): View
    {
        $openDisputes = SessionDispute::with(['jadwal.mentor.user', 'raisedBy'])
            ->whereNotIn('status', [DisputeStatus::ResolvedMentorWin, DisputeStatus::ResolvedStudentWin])
            ->latest()
            ->get();

        $escalatedJadwals = Jadwal::with(['siswas.pendaftaran.paketBelajar'])
            ->where('dispatch_status', DispatchStatus::EskalasiAdmin)
            ->latest()
            ->get();

        $pendingReschedules = RescheduleLog::with(['jadwal.mentor.user', 'requestedBy'])
            ->where('status', RescheduleStatus::Pending)
            ->latest()
            ->get();

        $activeMentors = Mentor::with(['user', 'lokasi'])
            ->where('verification_status', VerificationStatus::Active)
            ->get();

        $readyPayoutGroups = PayoutItem::with('mentor.user')
            ->where('escrow_status', EscrowStatus::ReadyForPayout)
            ->whereNull('payout_mentor_id')
            ->get()
            ->groupBy('mentor_id');

        $pendingRegistrations = Pendaftaran::with(['paketBelajar', 'selectedMentor.user', 'pembayarans'])
            ->whereIn('status', [
                PendaftaranStatus::MenungguBayar,
                PendaftaranStatus::LunasMenungguMentor,
                PendaftaranStatus::WaitingList,
            ])
            ->whereDoesntHave('jadwalSiswas')
            ->latest()
            ->get();

        $mapMentors = $activeMentors
            ->filter(fn (Mentor $m): bool => $m->lokasi !== null)
            ->map(fn (Mentor $m): array => [
                'name' => $m->user->name ?? "Mentor #{$m->id}",
                'lat' => (float) $m->lokasi->latitude,
                'lng' => (float) $m->lokasi->longitude,
                'radius_m' => (int) round((float) $m->lokasi->radius_km * 1000),
                'online' => (bool) $m->is_online,
            ])
            ->values()
            ->all();

        $mapStudents = $pendingRegistrations
            ->filter(fn (Pendaftaran $p): bool => $p->latitude !== null && $p->longitude !== null)
            ->map(fn (Pendaftaran $p): array => [
                'name' => "{$p->nama_siswa} ({$p->kode_pendaftaran})",
                'lat' => (float) $p->latitude,
                'lng' => (float) $p->longitude,
                'status' => $p->status->label(),
            ])
            ->values()
            ->all();

        return view('livewire.admin.dashboard-page', [
            'pendingMentorsCount' => Mentor::where('verification_status', VerificationStatus::Pending)->count(),
            'activeStudentsCount' => Pendaftaran::where('status', PendaftaranStatus::Aktif)->count(),
            'openDisputes' => $openDisputes,
            'escalatedJadwals' => $escalatedJadwals,
            'pendingReschedules' => $pendingReschedules,
            'activeMentors' => $activeMentors,
            'readyPayoutGroups' => $readyPayoutGroups,
            'pendingRegistrations' => $pendingRegistrations,
            'mapMentors' => $mapMentors,
            'mapStudents' => $mapStudents,
        ]);
    }
}
