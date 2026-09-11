<?php

namespace Tests\Support;

use App\Models\Lease;
use App\Models\User;
use App\Payments\CheckoutSession;
use App\Payments\LeaseCheckoutGateway;

class FakeLeaseCheckoutGateway implements LeaseCheckoutGateway
{
    public string $sessionId = 'cs_test_123';

    public string $url = 'https://checkout.stripe.com/c/pay/cs_test_123';

    /** @var list<array{lease_id: int, user_id: int, deposit: int, rent: int}> */
    public array $created = [];

    public function createPaymentSession(
        Lease $lease,
        User $user,
        int $depositAmount,
        int $firstMonthRentAmount,
    ): CheckoutSession {
        $this->created[] = [
            'lease_id' => $lease->id,
            'user_id' => $user->id,
            'deposit' => $depositAmount,
            'rent' => $firstMonthRentAmount,
        ];

        return new CheckoutSession($this->sessionId, $this->url);
    }
}
