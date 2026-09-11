<?php

namespace App\Enums;

enum ListingKind: string
{
    case SharedFlat = 'shared_flat';
    case Apartment = 'apartment';

    public function label(): string
    {
        return __('catalog.listing_kinds.'.$this->value);
    }
}
