<?php

namespace App\Enums;

enum RoomType: string
{
    case Single = 'single';
    case Double = 'double';
    case Studio = 'studio';

    public function label(): string
    {
        return __('catalog.room_types.'.$this->value);
    }
}
