<?php

namespace App\Enums;

enum ModeLayanan: string
{
    case HomeVisit = 'HomeVisit';
    case TempatMentor = 'TempatMentor';
    case Online = 'Online';

    public function label(): string
    {
        return match ($this) {
            self::HomeVisit => 'Home Visit (Ke Rumah)',
            self::TempatMentor => 'Tempat Mentor',
            self::Online => 'Online (Zoom)',
        };
    }
}
