<?php

namespace App\Enums;

enum TrackingMilestone: string
{
    case Berangkat = 'berangkat';
    case Tiba = 'tiba';
    case Berlangsung = 'berlangsung';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Berangkat => 'Berangkat',
            self::Tiba => 'Tiba di Lokasi',
            self::Berlangsung => 'Sesi Berlangsung',
            self::Selesai => 'Sesi Selesai',
        };
    }
}
