<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Mentor = 'mentor';
    case Siswa = 'siswa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin Operasional',
            self::Mentor => 'Mitra Pengajar',
            self::Siswa => 'Siswa / Orang Tua',
        };
    }
}
