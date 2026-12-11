<?php

namespace App\Enums;

enum Jenjang: string
{
    case TK = 'TK';
    case SD = 'SD';
    case SMP = 'SMP';

    public function label(): string
    {
        return $this->value;
    }
}
