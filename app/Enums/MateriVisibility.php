<?php

namespace App\Enums;

enum MateriVisibility: string
{
    case SessionOnly = 'session_only';
    case PacketOnly = 'packet_only';
    case Public = 'public';

    public function label(): string
    {
        return match ($this) {
            self::SessionOnly => 'Khusus Sesi Ini',
            self::PacketOnly => 'Khusus Paket Belajar',
            self::Public => 'Publik',
        };
    }
}
