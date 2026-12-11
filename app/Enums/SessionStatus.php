<?php

namespace App\Enums;

enum SessionStatus: string
{
    case Scheduled = 'scheduled';
    case Berangkat = 'berangkat';
    case Tiba = 'tiba';
    case Berlangsung = 'berlangsung';
    case Selesai = 'selesai';
    case BatalMentor = 'batal_mentor';
    case BatalSiswa = 'batal_siswa';
    case ReschedulePending = 'reschedule_pending';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'Terjadwal',
            self::Berangkat => 'Mentor Berangkat',
            self::Tiba => 'Mentor Tiba',
            self::Berlangsung => 'Sedang Berlangsung',
            self::Selesai => 'Selesai',
            self::BatalMentor => 'Dibatalkan Mentor',
            self::BatalSiswa => 'Dibatalkan Siswa',
            self::ReschedulePending => 'Menunggu Reschedule',
        };
    }
}
