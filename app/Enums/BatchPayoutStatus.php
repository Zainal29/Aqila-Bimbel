<?php

namespace App\Enums;

enum BatchPayoutStatus: string
{
    case Draft = 'draft';
    case Processing = 'processing';
    case Paid = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Processing => 'Diproses',
            self::Paid => 'Sudah Dibayar',
        };
    }
}
