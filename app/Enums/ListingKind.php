<?php

namespace App\Enums;

enum ListingKind: string
{
    case SharedFlat = 'shared_flat';
    case Apartment = 'apartment';

    public function label(): string
    {
        return match ($this) {
            self::SharedFlat => 'Shared flat (WG)',
            self::Apartment => 'Private apartment',
        };
    }
}
