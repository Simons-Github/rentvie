<?php

namespace App\Actions\Lease;

use App\Enums\LeaseStatus;
use App\Jobs\SendLeasePaymentConfirmationJob;
use App\Models\Lease;
use Illuminate\Support\Facades\DB;

class ConfirmLeasePaymentAction
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(array $payload): void
    {
        $session = $payload['data']['object'] ?? [];

        if (! is_array($session) || ($session['payment_status'] ?? null) !== 'paid') {
            return;
        }

        $sessionId = $session['id'] ?? null;

        if (! is_string($sessionId) || $sessionId === '') {
            return;
        }

        DB::transaction(function () use ($session, $sessionId): void {
            $lease = Lease::query()
                ->where('stripe_checkout_session_id', $sessionId)
                ->lockForUpdate()
                ->first();

            if (! $lease) {
                $leaseId = $session['metadata']['lease_id'] ?? $session['client_reference_id'] ?? null;

                if (filled($leaseId)) {
                    $lease = Lease::query()
                        ->whereKey($leaseId)
                        ->lockForUpdate()
                        ->first();
                }
            }

            if (! $lease || $lease->isActive()) {
                return;
            }

            if (! $lease->canStartCheckout()) {
                return;
            }

            $amountTotal = $session['amount_total'] ?? null;
            $expected = $lease->paymentTotalCents();

            if (! is_numeric($amountTotal) || (int) $amountTotal !== $expected) {
                return;
            }

            $lease->update([
                'status' => LeaseStatus::Active,
                'paid_at' => now(),
                'stripe_checkout_session_id' => $sessionId,
            ]);

            SendLeasePaymentConfirmationJob::dispatch($lease)->afterCommit();
        });
    }
}
