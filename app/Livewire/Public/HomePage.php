<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Enums\VerificationStatus;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Bimbel Aqila Semarang — Les Privat, Reguler & Live GPS Mentor')]
class HomePage extends Component
{
    public function render(): View
    {
        $pakets = PaketBelajar::query()
            ->where('is_active', true)
            ->orderBy('harga_paket')
            ->take(3)
            ->get();

        $activeMentorsCount = Mentor::query()
            ->where('verification_status', VerificationStatus::Active)
            ->count();

        return view('livewire.public.home-page', [
            'pakets' => $pakets,
            'activeMentorsCount' => $activeMentorsCount,
        ]);
    }
}
