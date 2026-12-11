<?php

declare(strict_types=1);

namespace App\Livewire\Mentor;

use App\Actions\Mentor\RegisterMentorAction;
use App\Rules\ValidTurnstileToken;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.public')]
#[Title('Daftar Mitra Pengajar — Bimbel Aqila')]
class RegisterMentor extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $no_wa = '';

    /** @var array<int, string> */
    public array $keahlian_materi = [];

    /** @var array<int, string> */
    public array $jenjang_ajar = [];

    /** @var array<int, string> */
    public array $mode_layanan = [];

    public string $alamat_lengkap = '';

    public string $latitude = '-6.99320000';

    public string $longitude = '110.42030000';

    public int $radius_km = 10;

    public mixed $cv_file = null;

    public mixed $ijazah_file = null;

    public string $turnstile_token = '';

    public function setCoordinates(float $lat, float $lng): void
    {
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            return;
        }

        $this->latitude = number_format($lat, 8, '.', '');
        $this->longitude = number_format($lng, 8, '.', '');
    }

    public function submit(RegisterMentorAction $action): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'no_wa' => ['required', 'string', 'max:25'],
            'keahlian_materi' => ['required', 'array', 'min:1'],
            'keahlian_materi.*' => ['string', 'max:100'],
            'jenjang_ajar' => ['required', 'array', 'min:1'],
            'jenjang_ajar.*' => ['in:TK,SD,SMP'],
            'mode_layanan' => ['required', 'array', 'min:1'],
            'mode_layanan.*' => ['in:HomeVisit,TempatMentor,Online'],
            'alamat_lengkap' => ['required', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_km' => ['required', 'integer', 'min:1', 'max:100'],
            'cv_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'ijazah_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'turnstile_token' => [new ValidTurnstileToken],
        ]);

        /** @var UploadedFile $cv */
        $cv = $this->cv_file;
        /** @var UploadedFile $ijazah */
        $ijazah = $this->ijazah_file;

        $mentor = $action->execute($validated, $cv, $ijazah);

        Auth::login($mentor->user);
        session()->regenerate();

        $this->redirect(route('mentor.verifikasi'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.mentor.register-mentor', [
            'materiOptions' => ['Calistung', 'Matematika', 'IPA', 'IPS', 'Bahasa Indonesia', 'Bahasa Inggris'],
            'jenjangOptions' => ['TK', 'SD', 'SMP'],
            'modeOptions' => [
                'HomeVisit' => 'Home Visit (Ke Rumah Siswa)',
                'TempatMentor' => 'Tempat Mentor',
                'Online' => 'Online (Zoom)',
            ],
        ]);
    }
}
