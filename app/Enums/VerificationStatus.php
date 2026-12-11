<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case Pending = 'pending';
    case Revision = 'revision';
    case Active = 'active';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Verifikasi',
            self::Revision => 'Perlu Revisi',
            self::Active => 'Aktif',
            self::Rejected => 'Ditolak',
        };
    }
}
