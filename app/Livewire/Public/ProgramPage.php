<?php

namespace App\Livewire\Public;

use App\Models\PaketBelajar;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Program TK, SD & SMP — Bimbel Aqila Semarang')]
class ProgramPage extends Component
{
    public string $jenjangFilter = 'SEMUA';

    public string $modeFilter = 'SEMUA';

    public function setJenjang(string $jenjang): void
    {
        $this->jenjangFilter = $jenjang;
    }

    public function setMode(string $mode): void
    {
        $this->modeFilter = $mode;
    }

    public function render(): View
    {
        $pakets = PaketBelajar::query()
            ->where('is_active', true)
            ->when($this->jenjangFilter !== 'SEMUA', fn ($q) => $q->where('jenjang', $this->jenjangFilter))
            ->when($this->modeFilter !== 'SEMUA', fn ($q) => $q->where('mode_layanan', $this->modeFilter))
            ->orderBy('jenjang')
            ->orderBy('harga_paket')
            ->get();

        return view('livewire.public.program-page', [
            'pakets' => $pakets,
        ]);
    }
}
