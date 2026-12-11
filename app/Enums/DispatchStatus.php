<?php

namespace App\Enums;

enum DispatchStatus: string
{
    case MenungguMentor = 'menunggu_mentor';
    case Diterima = 'diterima';
    case EskalasiAdmin = 'eskalasi_admin';

    public function label(): string
    {
        return match ($this) {
            self::MenungguMentor => 'Menunggu Konfirmasi Mentor',
            self::Diterima => 'Diterima Mentor',
            self::EskalasiAdmin => 'Eskalasi Admin',
        };
    }
}
