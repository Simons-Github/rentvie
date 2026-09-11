<?php

namespace App\Enums;

enum LeaseStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Signed = 'signed';
    case Void = 'void';
    case Ended = 'ended';

    /**
     * @return list<self>
     */
    public static function occupying(): array
    {
        return [self::Draft, self::Sent, self::Signed];
    }

    public function occupiesRoom(): bool
    {
        return in_array($this, self::occupying(), true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Sent => 'Awaiting signature',
            self::Signed => 'Signed',
            self::Void => 'Void',
            self::Ended => 'Ended',
        };
    }
}
