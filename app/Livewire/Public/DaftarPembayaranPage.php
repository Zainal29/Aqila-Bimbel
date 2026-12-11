<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Actions\Booking\LockSlotAndCreateInvoiceAction;
use App\Models\PaketBelajar;
use App\Models\Pendaftaran;
use App\Rules\ValidTurnstileToken;
use App\Services\GeoMatchingService;
use DomainException;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Pendaftaran & Pembayaran — Bimbel Aqila Semarang')]
class DaftarPembayaranPage extends Component
{
    public int $paket_belajar_id = 0;

    public string $nama_siswa = '';

    public string $nama_ortu = '';

    public string $no_wa_ortu = '';

    public string $email_ortu = '';

    public string $materi_dipilih = 'Matematika';

    public string $alamat_siswa = '';

    public string $latitude = '-6.99320000';

    public string $longitude = '110.42030000';

    public string $waktu_mulai = '';

    public ?int $selected_mentor_id = null;

    public string $turnstile_token = '';

    /** @var array<int, array{id: int, nama: string, distance_km: float, rating: string, transport_total: float}> */
    public array $candidateMentors = [];

    public float $estimatedDistanceKm = 0.0;

    public float $estimatedTransportTotal = 0.0;

    public ?int $pendaftaranId = null;

    public ?string $invoiceUrl = null;

    public ?string $kodePendaftaran = null;

    public ?string $expiresAtLabel = null;

    public bool $isWaitingList = false;

    public ?string $errorMessage = null;

    public ?string $infoMessage = null;

    public function mount(GeoMatchingService $geoMatchingService): void
    {
        $requestedPaketId = (int) request()->query('paket', 0);
        $paket = $requestedPaketId > 0
            ? PaketBelajar::query()->where('is_active', true)->find($requestedPaketId)
            : PaketBelajar::query()->where('is_active', true)->orderBy('harga_paket')->first();

        if ($paket !== null) {
            $this->paket_belajar_id = $paket->id;
        }

        $this->waktu_mulai = now()->addHours(24)->format('Y-m-d\TH:00');
        $this->refreshCandidates($geoMatchingService);
    }

    public function updatedPaketBelajarId(GeoMatchingService $geoMatchingService): void
    {
        $this->selected_mentor_id = null;
        $this->refreshCandidates($geoMatchingService);
    }

    public function updatedMateriDipilih(GeoMatchingService $geoMatchingService): void
    {
        $this->selected_mentor_id = null;
        $this->refreshCandidates($geoMatchingService);
    }

    public function updatedSelectedMentorId(): void
    {
        $active = collect($this->candidateMentors)->firstWhere('id', $this->selected_mentor_id);
        if ($active !== null) {
            $this->estimatedDistanceKm = $active['distance_km'];
            $this->estimatedTransportTotal = $active['transport_total'];
        }
    }

    public function refreshCandidates(GeoMatchingService $geoMatchingService): void
    {
        $paket = PaketBelajar::query()->find($this->paket_belajar_id);
        if ($paket === null) {
            $this->candidateMentors = [];

            return;
        }

        $matches = $geoMatchingService->findMatchingMentors(
            (float) $this->latitude,
            (float) $this->longitude,
            $this->materi_dipilih,
            $paket->jenjang->value,
            $paket->mode_layanan,
        );

        $this->candidateMentors = $matches->map(function (array $item) use ($geoMatchingService, $paket): array {
            $mentor = $item['mentor'];
            $distance = $item['distance_km'];
            $transport = $geoMatchingService->calculateTransportFee($distance, $paket);

            return [
                'id' => $mentor->id,
                'nama' => $mentor->user->name ?? 'Mentor Aqila',
                'distance_km' => $distance,
                'rating' => (string) $mentor->rating_avg,
                'transport_total' => $transport['total'],
            ];
        })->all();

        if ($this->candidateMentors !== []) {
            $active = collect($this->candidateMentors)->firstWhere('id', $this->selected_mentor_id)
                ?? $this->candidateMentors[0];
            $this->selected_mentor_id = $active['id'];
            $this->estimatedDistanceKm = $active['distance_km'];
            $this->estimatedTransportTotal = $active['transport_total'];
        } else {
            $this->selected_mentor_id = null;
            $this->estimatedDistanceKm = 0.0;
            $this->estimatedTransportTotal = 0.0;
        }
    }

    public function submit(LockSlotAndCreateInvoiceAction $action): void
    {
        $this->errorMessage = null;
        $this->infoMessage = null;

        $validated = $this->validate([
            'paket_belajar_id' => ['required', 'integer', 'exists:paket_belajars,id'],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'nama_ortu' => ['required', 'string', 'max:255'],
            'no_wa_ortu' => ['required', 'string', 'max:25'],
            'email_ortu' => ['required', 'email', 'max:255'],
            'materi_dipilih' => ['required', 'string', 'max:100'],
            'alamat_siswa' => ['required', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'waktu_mulai' => ['required', 'date'],
            'selected_mentor_id' => ['nullable', 'integer', 'exists:mentors,id'],
            'turnstile_token' => [new ValidTurnstileToken],
        ]);

        $paket = PaketBelajar::query()->where('is_active', true)->findOrFail((int) $validated['paket_belajar_id']);

        try {
            $result = $action->execute($paket, $validated);
        } catch (DomainException $exception) {
            $this->errorMessage = $exception->getMessage();

            return;
        }

        $this->pendaftaranId = $result['pendaftaran']->id;
        $this->kodePendaftaran = $result['pendaftaran']->kode_pendaftaran;
        $this->isWaitingList = $result['waiting_list'];
        $this->invoiceUrl = $result['pembayaran']?->invoice_url;
        $this->expiresAtLabel = $result['slot_lock']?->expires_at?->format('d M Y, H:i').' WIB';
    }

    public function regenerateInvoice(LockSlotAndCreateInvoiceAction $action): void
    {
        $this->errorMessage = null;
        $this->infoMessage = null;

        if ($this->pendaftaranId === null) {
            return;
        }

        $pendaftaran = Pendaftaran::query()->find($this->pendaftaranId);
        if ($pendaftaran === null) {
            $this->errorMessage = 'Data pendaftaran tidak ditemukan.';

            return;
        }

        try {
            $pembayaran = $action->recreateInvoice($pendaftaran, (string) request()->ip());
        } catch (DomainException $exception) {
            $this->errorMessage = $exception->getMessage();

            return;
        }

        $this->invoiceUrl = $pembayaran->invoice_url;
        $this->expiresAtLabel = $pembayaran->expired_at?->format('d M Y, H:i').' WIB';
        $this->infoMessage = 'Invoice baru berhasil diterbitkan dan slot diperpanjang 60 menit.';
    }

    public function render(): View
    {
        $pakets = PaketBelajar::query()
            ->where('is_active', true)
            ->orderBy('jenjang')
            ->orderBy('harga_paket')
            ->get();

        $selectedPaket = $pakets->firstWhere('id', $this->paket_belajar_id);

        return view('livewire.public.daftar-pembayaran-page', [
            'pakets' => $pakets,
            'selectedPaket' => $selectedPaket,
            'materiOptions' => ['Calistung', 'Matematika', 'IPA', 'IPS', 'Bahasa Indonesia', 'Bahasa Inggris'],
        ]);
    }
}
