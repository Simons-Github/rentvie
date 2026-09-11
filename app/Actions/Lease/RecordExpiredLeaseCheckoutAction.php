<?php

namespace App\Actions\Lease;

use App\Models\Lease;

class RecordExpiredLeaseCheckoutAction
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(array $payload): void
    {
        $session = $payload['data']['object'] ?? [];
        $sessionId = $session['id'] ?? null;

        if (! is_string($sessionId) || $sessionId === '') {
            return;
        }

        $lease = Lease::query()
            ->where('stripe_checkout_session_id', $sessionId)
            ->first();

        if (! $lease || ! $lease->isPaymentPending()) {
            return;
        }

        // Keep payment_pending so the applicant can retry checkout from the dashboard.
    }
}
