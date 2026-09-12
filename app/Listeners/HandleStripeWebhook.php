<?php

namespace App\Listeners;

use App\Actions\Lease\ConfirmLeasePaymentAction;
use App\Actions\Lease\RecordExpiredLeaseCheckoutAction;
use Laravel\Cashier\Events\WebhookReceived;

class HandleStripeWebhook
{
    public function __construct(
        private ConfirmLeasePaymentAction $confirmLeasePayment,
        private RecordExpiredLeaseCheckoutAction $recordExpiredCheckout,
    ) {}

    public function handle(WebhookReceived $event): void
    {
        match ($event->payload['type'] ?? null) {
            'checkout.session.completed' => $this->confirmLeasePayment->handle($event->payload),
            'checkout.session.expired' => $this->recordExpiredCheckout->handle($event->payload),
            default => null,
        };
    }
}
