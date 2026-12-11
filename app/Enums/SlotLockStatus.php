<?php

namespace App\Enums;

enum SlotLockStatus: string
{
    case SoftLocked = 'soft_locked';
    case Permanent = 'permanent';
    case Released = 'released';

    public function label(): string
    {
        return match ($this) {
            self::SoftLocked => 'Soft Locked',
            self::Permanent => 'Permanent',
            self::Released => 'Released',
        };
    }
}
