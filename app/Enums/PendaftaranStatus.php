<?php

namespace App\Enums;

enum PendaftaranStatus: string
{
    case WaitingList = 'waiting_list';
    case MenungguBayar = 'menunggu_bayar';
    case LunasMenungguMentor = 'lunas_menunggu_mentor';
    case EskalasiAdmin = 'eskalasi_admin';
    case Aktif = 'aktif';
    case Selesai = 'selesai';
    case BatalExpired = 'batal_expired';
    case BatalRefund = 'batal_refund';

    public function label(): string
    {
        return match ($this) {
            self::WaitingList => 'Waiting List',
            self::MenungguBayar => 'Menunggu Pembayaran',
            self::LunasMenungguMentor => 'Lunas - Menunggu Mentor',
            self::EskalasiAdmin => 'Eskalasi Admin',
            self::Aktif => 'Aktif',
            self::Selesai => 'Selesai',
            self::BatalExpired => 'Batal (Expired)',
            self::BatalRefund => 'Batal (Refund)',
        };
    }
}
