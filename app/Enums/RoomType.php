<?php

namespace App\Enums;

enum RoomType: string
{
    case Single = 'single';
    case Double = 'double';
    case Studio = 'studio';

    public function label(): string
    {
        return match ($this) {
            self::Single => 'Single room',
            self::Double => 'Double room',
            self::Studio => 'Studio',
        };
    }
}
