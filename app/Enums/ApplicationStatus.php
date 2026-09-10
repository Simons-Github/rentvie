<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';

    public function isOpen(): bool
    {
        return in_array($this, [self::Submitted, self::UnderReview], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Request sent',
            self::UnderReview => 'In review',
            self::Accepted => 'Accepted',
            self::Rejected => 'Declined',
            self::Withdrawn => 'Withdrawn',
        };
    }
}
