<?php

namespace App\Enums;

enum TemperatureStatus: string
{
    case Safe = 'safe';
    case Warning = 'warning';
    case Critical = 'critical';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
