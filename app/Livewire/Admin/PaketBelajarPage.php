<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\Jenjang;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Models\PaketBelajar;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Manajemen Paket Belajar — Admin Bimbel Aqila')]
class PaketBelajarPage extends Component
{
    public ?int $editingId = null;

    public string $nama_paket = '';

    public string $metode_belajar = 'Privat';

    public string $mode_layanan = 'HomeVisit';

    public string $jenjang = 'SD';

    public int $jumlah_pertemuan = 8;

    public int $kapasitas_maksimal = 1;

    public string $harga_paket = '600000';

    public string $tarif_transport_per_km = '2500';

    public bool $is_active = true;

    public ?string $feedbackMessage = null;

    public ?string $errorMessage = null;

    public function updatedMetodeBelajar(string $value): void
    {
        if ($value === MetodeBelajar::Privat->value) {
            $this->kapasitas_maksimal = 1;
        } elseif ($this->kapasitas_maksimal < 2) {
            $this->kapasitas_maksimal = 3;
        }
    }

    public function save(): void
    {
        $this->errorMessage = null;
        $this->feedbackMessage = null;

        $validated = $this->validate([
            'nama_paket' => ['required', 'string', 'max:150'],
            'metode_belajar' => ['required', Rule::enum(MetodeBelajar::class)],
            'mode_layanan' => ['required', Rule::enum(ModeLayanan::class)],
            'jenjang' => ['required', Rule::enum(Jenjang::class)],
            'jumlah_pertemuan' => ['required', 'integer', 'min:1', 'max:100'],
            'kapasitas_maksimal' => ['required', 'integer', 'min:1', 'max:20'],
            'harga_paket' => ['required', 'numeric', 'min:0'],
            'tarif_transport_per_km' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        if ($validated['metode_belajar'] === MetodeBelajar::Privat->value) {
            $validated['kapasitas_maksimal'] = 1;
        }

        if ($validated['mode_layanan'] === ModeLayanan::Online->value) {
            $validated['tarif_transport_per_km'] = 0;
        }

        if ($this->editingId !== null) {
            $paket = PaketBelajar::query()->findOrFail($this->editingId);
            $paket->update($validated);
            $this->feedbackMessage = "Paket '{$paket->nama_paket}' berhasil diperbarui.";
        } else {
            $paket = PaketBelajar::create($validated);
            $this->feedbackMessage = "Paket baru '{$paket->nama_paket}' berhasil ditambahkan.";
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $this->errorMessage = null;
        $this->feedbackMessage = null;

        $paket = PaketBelajar::query()->findOrFail($id);
        $this->editingId = $paket->id;
        $this->nama_paket = $paket->nama_paket;
        $this->metode_belajar = $paket->metode_belajar->value;
        $this->mode_layanan = $paket->mode_layanan->value;
        $this->jenjang = $paket->jenjang->value;
        $this->jumlah_pertemuan = $paket->jumlah_pertemuan;
        $this->kapasitas_maksimal = $paket->kapasitas_maksimal;
        $this->harga_paket = (string) ((int) round((float) $paket->harga_paket));
        $this->tarif_transport_per_km = (string) ((int) round((float) $paket->tarif_transport_per_km));
        $this->is_active = $paket->is_active;
    }

    public function toggleActive(int $id): void
    {
        $paket = PaketBelajar::query()->findOrFail($id);
        $paket->update(['is_active' => ! $paket->is_active]);

        $statusLabel = $paket->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $this->feedbackMessage = "Paket '{$paket->nama_paket}' berhasil {$statusLabel}.";
        $this->errorMessage = null;
    }

    public function delete(int $id): void
    {
        $paket = PaketBelajar::query()->withCount('pendaftarans')->findOrFail($id);

        if ($paket->pendaftarans_count > 0) {
            $this->errorMessage = "Paket '{$paket->nama_paket}' sudah memiliki {$paket->pendaftarans_count} riwayat pendaftaran dan tidak dapat dihapus. Nonaktifkan saja statusnya.";
            $this->feedbackMessage = null;

            return;
        }

        $nama = $paket->nama_paket;
        $paket->delete();

        if ($this->editingId === $id) {
            $this->resetForm();
        }

        $this->feedbackMessage = "Paket '{$nama}' berhasil dihapus permanen.";
        $this->errorMessage = null;
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->nama_paket = '';
        $this->metode_belajar = MetodeBelajar::Privat->value;
        $this->mode_layanan = ModeLayanan::HomeVisit->value;
        $this->jenjang = Jenjang::SD->value;
        $this->jumlah_pertemuan = 8;
        $this->kapasitas_maksimal = 1;
        $this->harga_paket = '600000';
        $this->tarif_transport_per_km = '2500';
        $this->is_active = true;
    }

    public function render(): View
    {
        $pakets = PaketBelajar::query()
            ->withCount('pendaftarans')
            ->orderBy('jenjang')
            ->orderBy('harga_paket')
            ->get();

        return view('livewire.admin.paket-belajar-page', [
            'pakets' => $pakets,
            'jenjangOptions' => Jenjang::cases(),
            'metodeOptions' => MetodeBelajar::cases(),
            'modeOptions' => ModeLayanan::cases(),
        ]);
    }
}
