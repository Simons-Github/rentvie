<?php

namespace App\Enums;

enum CommunityEventKind: string
{
    case Barbecue = 'barbecue';
    case Poker = 'poker';
    case Beer = 'beer';
    case Brunch = 'brunch';
    case Other = 'other';

    public function label(): string
    {
        return __('community.kinds.'.$this->value);
    }
}
