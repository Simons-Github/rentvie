<?php

namespace App\Payments;

use App\Models\Lease;
use App\Models\User;

class StripeLeaseCheckoutGateway implements LeaseCheckoutGateway
{
    public function createPaymentSession(
        Lease $lease,
        User $user,
        int $depositAmount,
        int $firstMonthRentAmount,
    ): CheckoutSession {
        $checkout = $user->checkout([
            [
                'price_data' => [
                    'currency' => config('cashier.currency'),
                    'product_data' => [
                        'name' => __('dashboard.payment.deposit_item'),
                    ],
                    'unit_amount' => $depositAmount,
                ],
                'quantity' => 1,
            ],
            [
                'price_data' => [
                    'currency' => config('cashier.currency'),
                    'product_data' => [
                        'name' => __('dashboard.payment.first_month_item'),
                    ],
                    'unit_amount' => $firstMonthRentAmount,
                ],
                'quantity' => 1,
            ],
        ], [
            'success_url' => route('dashboard', absolute: true).'?checkout=success',
            'cancel_url' => route('dashboard', absolute: true).'?checkout=cancelled',
            'client_reference_id' => (string) $lease->id,
            'metadata' => [
                'lease_id' => (string) $lease->id,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'lease_id' => (string) $lease->id,
                ],
            ],
        ]);

        $session = $checkout->asStripeCheckoutSession();

        return new CheckoutSession($session->id, $session->url);
    }
}
