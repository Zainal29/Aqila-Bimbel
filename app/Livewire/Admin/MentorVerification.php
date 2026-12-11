<?php

namespace App\Livewire\Admin;

use App\Actions\Mentor\ReviewMentorAction;
use App\Enums\VerificationStatus;
use App\Models\Mentor;
use DomainException;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Verifikasi Mitra Pengajar — Admin Bimbel Aqila')]
class MentorVerification extends Component
{
    public string $statusFilter = 'pending';

    public ?int $reviewingMentorId = null;

    public string $catatanRevisi = '';

    public string $feedbackMessage = '';

    public string $errorMessage = '';

    public function approve(int $mentorId, ReviewMentorAction $action): void
    {
        $this->reset(['feedbackMessage', 'errorMessage']);

        $mentor = Mentor::findOrFail($mentorId);

        try {
            $action->execute($mentor, VerificationStatus::Active);
            $this->feedbackMessage = "Mitra {$mentor->user->name} berhasil disetujui dan diaktifkan.";
        } catch (DomainException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openReviewModal(int $mentorId): void
    {
        $this->reset(['feedbackMessage', 'errorMessage', 'catatanRevisi']);
        $this->reviewingMentorId = $mentorId;
    }

    public function requestRevision(ReviewMentorAction $action): void
    {
        $this->reset(['feedbackMessage', 'errorMessage']);

        $this->validate([
            'reviewingMentorId' => ['required', 'integer', 'exists:mentors,id'],
            'catatanRevisi' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $mentor = Mentor::findOrFail($this->reviewingMentorId);

        try {
            $updated = $action->execute($mentor, VerificationStatus::Revision, $this->catatanRevisi);
            $this->reset(['reviewingMentorId', 'catatanRevisi']);

            $this->feedbackMessage = $updated->verification_status === VerificationStatus::Rejected
                ? "Revisi ke-{$updated->revision_count} mencapai batas maksimal. Status mitra otomatis ditolak."
                : "Permintaan revisi ke-{$updated->revision_count} telah dikirim ke {$updated->user->name}.";
        } catch (DomainException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function reject(ReviewMentorAction $action): void
    {
        $this->reset(['feedbackMessage', 'errorMessage']);

        $this->validate([
            'reviewingMentorId' => ['required', 'integer', 'exists:mentors,id'],
            'catatanRevisi' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $mentor = Mentor::findOrFail($this->reviewingMentorId);

        try {
            $action->execute($mentor, VerificationStatus::Rejected, $this->catatanRevisi);
            $this->reset(['reviewingMentorId', 'catatanRevisi']);
            $this->feedbackMessage = "Pendaftaran mitra {$mentor->user->name} telah ditolak.";
        } catch (DomainException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        $mentors = Mentor::query()
            ->with(['user', 'lokasi'])
            ->when($this->statusFilter !== 'all', fn ($q) => $q->where('verification_status', $this->statusFilter))
            ->latest()
            ->get();

        return view('livewire.admin.mentor-verification', [
            'mentors' => $mentors,
            'maxRevisions' => (int) config('bimbel.mentor_max_revisions', 3),
        ]);
    }
}
