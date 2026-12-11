<?php

namespace App\Enums;

enum StatusHadir: string
{
    case Hadir = 'hadir';
    case Izin = 'izin';
    case Alfa = 'alfa';

    public function label(): string
    {
        return match ($this) {
            self::Hadir => 'Hadir',
            self::Izin => 'Izin',
            self::Alfa => 'Alfa',
        };
    }
}
