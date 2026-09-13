<?php

namespace App\Support;

use RuntimeException;

final class StripeTestMode
{
    public static function assertConfiguredKeysAreTestMode(): void
    {
        self::assertPrefixed(config('cashier.key'), 'pk_test_', 'STRIPE_KEY');
        self::assertPrefixed(config('cashier.secret'), 'sk_test_', 'STRIPE_SECRET');
    }

    private static function assertPrefixed(mixed $value, string $prefix, string $name): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        if (! str_starts_with($value, $prefix)) {
            throw new RuntimeException(
                "RentVie only accepts Stripe test-mode keys. {$name} must start with {$prefix}."
            );
        }
    }
}
