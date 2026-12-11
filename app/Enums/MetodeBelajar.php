<?php

namespace App\Enums;

enum MetodeBelajar: string
{
    case Privat = 'Privat';
    case Reguler = 'Reguler';

    public function label(): string
    {
        return match ($this) {
            self::Privat => 'Privat (1-on-1)',
            self::Reguler => 'Reguler (Kelompok)',
        };
    }
}
