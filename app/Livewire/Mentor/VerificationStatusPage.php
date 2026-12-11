<?php

namespace App\Livewire\Mentor;

use App\Actions\Mentor\ResubmitMentorDocumentsAction;
use App\Models\Mentor;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Status Verifikasi Mitra — Bimbel Aqila')]
class VerificationStatusPage extends Component
{
    use WithFileUploads;

    public mixed $cv_file = null;

    public mixed $ijazah_file = null;

    public string $feedbackMessage = '';

    public string $errorMessage = '';

    public function resubmit(ResubmitMentorDocumentsAction $action): void
    {
        $this->reset(['feedbackMessage', 'errorMessage']);

        $this->validate([
            'cv_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'ijazah_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($this->cv_file === null && $this->ijazah_file === null) {
            $this->errorMessage = 'Pilih minimal satu dokumen baru (CV atau Ijazah) untuk diunggah ulang.';

            return;
        }

        $mentor = Auth::user()?->mentor;

        if (! $mentor instanceof Mentor) {
            abort(404);
        }

        try {
            /** @var UploadedFile|null $cv */
            $cv = $this->cv_file;
            /** @var UploadedFile|null $ijazah */
            $ijazah = $this->ijazah_file;

            $action->execute($mentor, $cv, $ijazah);

            $this->reset(['cv_file', 'ijazah_file']);
            $this->feedbackMessage = 'Dokumen revisi berhasil diunggah. Status Anda kembali menunggu verifikasi Admin.';
        } catch (DomainException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        $mentor = Auth::user()?->mentor?->load('lokasi');

        if (! $mentor instanceof Mentor) {
            abort(404);
        }

        return view('livewire.mentor.verification-status', [
            'mentor' => $mentor,
            'maxRevisions' => (int) config('bimbel.mentor_max_revisions', 3),
        ]);
    }
}
