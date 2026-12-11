<?php

namespace App\Enums;

enum RefundStatus: string
{
    case Pending = 'pending';
    case Processed = 'processed';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Proses',
            self::Processed => 'Sudah Direfund',
            self::Rejected => 'Ditolak',
        };
    }
}
