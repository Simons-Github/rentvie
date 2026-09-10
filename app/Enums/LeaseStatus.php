<?php

namespace App\Enums;

enum LeaseStatus: string
{
    case PendingSignature = 'pending_signature';
    case Active = 'active';
    case Ended = 'ended';
    case Cancelled = 'cancelled';

    public function occupiesRoom(): bool
    {
        return in_array($this, [self::PendingSignature, self::Active], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::PendingSignature => 'Contract pending',
            self::Active => 'Move-in confirmed',
            self::Ended => 'Ended',
            self::Cancelled => 'Cancelled',
        };
    }
}
