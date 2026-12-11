<?php

namespace App\Enums;

enum LiveSharingStatus: string
{
    case Upcoming = 'upcoming';
    case Live = 'live';
    case Ended = 'ended';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Upcoming => 'Akan Datang',
            self::Live => 'Sedang Berlangsung',
            self::Ended => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }
}
