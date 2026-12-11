<?php

namespace App\Enums;

enum EscrowStatus: string
{
    case PendingSettlement = 'pending_settlement';
    case ReadyForPayout = 'ready_for_payout';
    case Disputed = 'disputed';
    case CancelledDispute = 'cancelled_dispute';
    case Paid = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::PendingSettlement => 'Menunggu Settlement (24 Jam)',
            self::ReadyForPayout => 'Siap Dicairkan',
            self::Disputed => 'Dibekukan (Dispute)',
            self::CancelledDispute => 'Dibatalkan (Dispute)',
            self::Paid => 'Sudah Dibayar',
        };
    }
}
