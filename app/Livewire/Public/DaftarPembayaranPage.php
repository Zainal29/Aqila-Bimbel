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
#[Title('Pendaftaran Program — Bimbel Aqila Semarang')]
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

    public string $payment_mode = 'manual';

    public string $turnstile_token = '';

    public float $estimatedDistanceKm = 0.0;

    public float $estimatedTransportTotal = 0.0;

    public float $totalTagihanPreview = 0.0;

    public int $availableMentorsCount = 0;

    public ?int $pendaftaranId = null;

    public ?string $invoiceUrl = null;

    public ?string $kodePendaftaran = null;

    public ?string $expiresAtLabel = null;

    public bool $isWaitingList = false;

    public bool $isManualPayment = true;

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

        $this->refreshEstimate($geoMatchingService);
    }

    public function updatedPaketBelajarId(GeoMatchingService $geoMatchingService): void
    {
        $this->refreshEstimate($geoMatchingService);
    }

    public function updatedMateriDipilih(GeoMatchingService $geoMatchingService): void
    {
        $this->refreshEstimate($geoMatchingService);
    }

    public function setCoordinates(float $lat, float $lng, GeoMatchingService $geoMatchingService): void
    {
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            return;
        }

        $this->latitude = number_format($lat, 8, '.', '');
        $this->longitude = number_format($lng, 8, '.', '');
        $this->refreshEstimate($geoMatchingService);
    }

    public function refreshEstimate(GeoMatchingService $geoMatchingService): void
    {
        $paket = PaketBelajar::query()->find($this->paket_belajar_id);
        if ($paket === null) {
            $this->availableMentorsCount = 0;
            $this->estimatedDistanceKm = 0.0;
            $this->estimatedTransportTotal = 0.0;
            $this->totalTagihanPreview = 0.0;

            return;
        }

        $matches = $geoMatchingService->findMatchingMentors(
            (float) $this->latitude,
            (float) $this->longitude,
            $this->materi_dipilih,
            $paket->jenjang->value,
            $paket->mode_layanan,
        );

        $this->availableMentorsCount = $matches->count();
        $nearest = $matches->first();

        if ($nearest !== null) {
            $this->estimatedDistanceKm = (float) $nearest['distance_km'];
            $transport = $geoMatchingService->calculateTransportFee($this->estimatedDistanceKm, $paket);
            $this->estimatedTransportTotal = (float) $transport['total'];
        } else {
            $this->estimatedDistanceKm = 0.0;
            $this->estimatedTransportTotal = 0.0;
        }

        $this->totalTagihanPreview = (float) $paket->harga_paket + $this->estimatedTransportTotal;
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
            'payment_mode' => ['required', 'in:manual,xendit'],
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
        $this->totalTagihanPreview = (float) $result['pendaftaran']->total_tagihan;
        $this->isWaitingList = $result['waiting_list'];
        $this->isManualPayment = $result['is_manual_payment'];
        $this->invoiceUrl = $result['pembayaran']?->invoice_url;
        $this->expiresAtLabel = $result['pembayaran']?->expired_at?->format('d M Y, H:i').' WIB';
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

        $this->isManualPayment = false;
        $this->invoiceUrl = $pembayaran->invoice_url;
        $this->expiresAtLabel = $pembayaran->expired_at?->format('d M Y, H:i').' WIB';
        $this->infoMessage = 'Invoice Xendit baru berhasil diterbitkan.';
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
            'adminWaNumber' => (string) config('bimbel.admin_wa', '6281200000000'),
        ]);
    }
}
