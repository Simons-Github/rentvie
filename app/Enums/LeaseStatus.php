<?php

namespace App\Enums;

enum LeaseStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Signed = 'signed';
    case PaymentPending = 'payment_pending';
    case Active = 'active';
    case Void = 'void';
    case Ended = 'ended';

    /**
     * @return list<self>
     */
    public static function occupying(): array
    {
        return [
            self::Draft,
            self::Sent,
            self::Signed,
            self::PaymentPending,
            self::Active,
        ];
    }

    public function occupiesRoom(): bool
    {
        return in_array($this, self::occupying(), true);
    }

    public function canStartCheckout(): bool
    {
        return in_array($this, [self::Signed, self::PaymentPending], true);
    }

    public function hasBeenSigned(): bool
    {
        return in_array($this, [self::Signed, self::PaymentPending, self::Active], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Sent => 'Awaiting signature',
            self::Signed => 'Signed',
            self::PaymentPending => 'Payment pending',
            self::Active => 'Active',
            self::Void => 'Void',
            self::Ended => 'Ended',
        };
    }
}
