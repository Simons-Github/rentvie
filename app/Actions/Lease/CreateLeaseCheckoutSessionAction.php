<?php

namespace App\Actions\Lease;

use App\Enums\LeaseStatus;
use App\Exceptions\LeaseNotPayableException;
use App\Models\Lease;
use App\Models\User;
use App\Payments\CheckoutSession;
use App\Payments\LeaseCheckoutGateway;
use App\Support\StripeTestMode;
use Illuminate\Support\Facades\DB;

class CreateLeaseCheckoutSessionAction
{
    public function __construct(private LeaseCheckoutGateway $gateway) {}

    public function handle(Lease $lease, User $user): CheckoutSession
    {
        StripeTestMode::assertConfiguredKeysAreTestMode();

        $prepared = DB::transaction(function () use ($lease, $user): Lease {
            $locked = Lease::query()
                ->whereKey($lease->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->user_id !== $user->id || ! $locked->canStartCheckout()) {
                throw new LeaseNotPayableException;
            }

            $locked->update([
                'status' => LeaseStatus::PaymentPending,
                'deposit_amount' => $locked->deposit_cents,
                'first_month_rent_amount' => $locked->monthly_rent_cents,
            ]);

            return $locked;
        });

        $session = $this->gateway->createPaymentSession(
            $prepared,
            $user,
            (int) $prepared->deposit_amount,
            (int) $prepared->first_month_rent_amount,
        );

        $prepared->update([
            'stripe_checkout_session_id' => $session->id,
        ]);

        return $session;
    }
}
