<?php

namespace App\Enums;

enum BloodBagStatus: string
{
    case Available = 'available';
    case Reserved = 'reserved';
    case Dispatched = 'dispatched';
    case Expired = 'expired';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
