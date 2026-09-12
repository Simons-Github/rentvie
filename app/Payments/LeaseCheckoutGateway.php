<?php

namespace App\Payments;

use App\Models\Lease;
use App\Models\User;

interface LeaseCheckoutGateway
{
    public function createPaymentSession(
        Lease $lease,
        User $user,
        int $depositAmount,
        int $firstMonthRentAmount,
    ): CheckoutSession;
}
