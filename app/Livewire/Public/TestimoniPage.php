<?php

namespace App\Livewire\Public;

use App\Models\Rating;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Testimoni Orang Tua & Siswa — Bimbel Aqila Semarang')]
class TestimoniPage extends Component
{
    public string $jenjangFilter = 'SEMUA';

    public function setJenjang(string $jenjang): void
    {
        $this->jenjangFilter = $jenjang;
    }

    public function render(): View
    {
        $ratings = Rating::query()
            ->with(['mentor.user:id,name', 'siswa:id,name'])
            ->latest('id')
            ->take(6)
            ->get();

        return view('livewire.public.testimoni-page', [
            'ratings' => $ratings,
        ]);
    }
}
