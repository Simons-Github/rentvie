<?php

use App\Support\StripeTestMode;

it('allows empty stripe keys', function () {
    config([
        'cashier.key' => '',
        'cashier.secret' => null,
    ]);

    StripeTestMode::assertConfiguredKeysAreTestMode();

    expect(true)->toBeTrue();
});

it('allows test-mode stripe keys', function () {
    config([
        'cashier.key' => 'pk_test_cashier',
        'cashier.secret' => 'sk_test_cashier',
    ]);

    StripeTestMode::assertConfiguredKeysAreTestMode();

    expect(true)->toBeTrue();
});

it('rejects live stripe secrets', function () {
    config(['cashier.secret' => 'sk_live_not_allowed']);

    expect(fn () => StripeTestMode::assertConfiguredKeysAreTestMode())
        ->toThrow(RuntimeException::class, 'STRIPE_SECRET');
});

it('rejects live stripe publishable keys', function () {
    config(['cashier.key' => 'pk_live_not_allowed']);

    expect(fn () => StripeTestMode::assertConfiguredKeysAreTestMode())
        ->toThrow(RuntimeException::class, 'STRIPE_KEY');
});
