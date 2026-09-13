<?php

use App\Enums\LeaseStatus;
use App\Filament\Resources\Leases\LeaseResource;
use App\Filament\Resources\Leases\Pages\ListLeases;
use App\Models\Application;
use App\Models\Lease;
use App\Notifications\LeasePaymentReceivedNotification;
use App\Payments\LeaseCheckoutGateway;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Support\FakeLeaseCheckoutGateway;

beforeEach(function () {
    Storage::fake('local');

    $this->gateway = new FakeLeaseCheckoutGateway;
    $this->app->instance(LeaseCheckoutGateway::class, $this->gateway);
});

it('creates a stripe checkout session for a signed lease', function () {
    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)
        ->post(route('leases.checkout', $lease))
        ->assertRedirect($this->gateway->url);

    $lease->refresh();

    expect($lease->status)->toBe(LeaseStatus::PaymentPending)
        ->and($lease->stripe_checkout_session_id)->toBe('cs_test_123')
        ->and($lease->deposit_amount)->toBe($lease->deposit_cents)
        ->and($lease->first_month_rent_amount)->toBe($lease->monthly_rent_cents)
        ->and($this->gateway->created)->toHaveCount(1)
        ->and($this->gateway->created[0]['deposit'] + $this->gateway->created[0]['rent'])->toBe($lease->paymentTotalCents());
});

it('refuses checkout when a live stripe secret is configured', function () {
    config(['cashier.secret' => 'sk_live_not_allowed']);

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)
        ->post(route('leases.checkout', $lease))
        ->assertServerError();
});

it('activates a lease when a signed checkout webhook has a valid signature', function () {
    Notification::fake();

    $tenant = applicant();
    $reviewer = admin();
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)->post(route('leases.checkout', $lease));

    $lease->refresh();

    stripeWebhook('checkout.session.completed', [
        'id' => $lease->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'payment_status' => 'paid',
        'status' => 'complete',
        'amount_total' => $lease->paymentTotalCents(),
        'currency' => 'eur',
        'metadata' => ['lease_id' => (string) $lease->id],
        'client_reference_id' => (string) $lease->id,
    ])->assertOk();

    $lease->refresh();

    expect($lease->status)->toBe(LeaseStatus::Active)
        ->and($lease->paid_at)->not->toBeNull();

    Notification::assertSentTo($tenant, LeasePaymentReceivedNotification::class);
    Notification::assertSentTo($reviewer, LeasePaymentReceivedNotification::class);
});

it('rejects a webhook with an invalid signature', function () {
    $lease = signedLeaseFor(applicant());

    stripeWebhook('checkout.session.completed', [
        'id' => 'cs_test_forged',
        'object' => 'checkout.session',
        'payment_status' => 'paid',
        'metadata' => ['lease_id' => (string) $lease->id],
    ], validSignature: false)->assertForbidden();

    expect($lease->fresh()->status)->toBe(LeaseStatus::Signed);
});

it('rejects a webhook with a missing signature', function () {
    $lease = signedLeaseFor(applicant());

    stripeWebhook('checkout.session.completed', [
        'id' => 'cs_test_forged',
        'object' => 'checkout.session',
        'payment_status' => 'paid',
        'metadata' => ['lease_id' => (string) $lease->id],
    ], includeSignature: false)->assertForbidden();

    expect($lease->fresh()->status)->toBe(LeaseStatus::Signed);
});

it('forbids another applicant from creating a checkout session for a foreign lease', function () {
    $owner = applicant();
    $stranger = applicant();
    $lease = signedLeaseFor($owner);

    $this->actingAs($stranger)
        ->post(route('leases.checkout', $lease))
        ->assertForbidden();

    expect($lease->fresh()->status)->toBe(LeaseStatus::Signed)
        ->and($this->gateway->created)->toBeEmpty();
});

it('keeps unique occupancy after checkout moves a lease to payment pending', function () {
    $tenant = applicant();
    $lease = signedLeaseFor($tenant);
    $room = $lease->room;
    $other = Application::factory()->for($room)->for(applicant(), 'user')->accepted()->create();

    $this->actingAs($tenant)->post(route('leases.checkout', $lease))->assertRedirect();

    expect($lease->fresh()->status)->toBe(LeaseStatus::PaymentPending)
        ->and(Lease::query()->occupying()->where('room_id', $room->id)->count())->toBe(1);

    expect(fn () => Lease::factory()->for($other)->for($room)->for($other->user)->create([
        'status' => LeaseStatus::Draft,
    ]))->toThrow(QueryException::class);
});

it('keeps a lease payment pending when checkout expires so the applicant can retry', function () {
    $tenant = applicant();
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)->post(route('leases.checkout', $lease));
    $lease->refresh();

    stripeWebhook('checkout.session.expired', [
        'id' => $lease->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'status' => 'expired',
        'payment_status' => 'unpaid',
        'metadata' => ['lease_id' => (string) $lease->id],
    ])->assertOk();

    expect($lease->fresh()->status)->toBe(LeaseStatus::PaymentPending)
        ->and($lease->fresh()->paid_at)->toBeNull();

    $this->actingAs($tenant)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.payment.retry'));
});

it('shows the payment step after a lease is signed', function () {
    $tenant = applicant();
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.stepper.payment'))
        ->assertSee(__('dashboard.payment.pay'))
        ->assertDontSee(__('dashboard.lease.submit'));

    $lease->update([
        'status' => LeaseStatus::Active,
        'paid_at' => now(),
        'deposit_amount' => $lease->deposit_cents,
        'first_month_rent_amount' => $lease->monthly_rent_cents,
    ]);

    $this->actingAs($tenant)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.stepper.payment_complete'))
        ->assertSee(__('dashboard.payment.completed'))
        ->assertDontSee(__('dashboard.payment.pay'));
});

it('redirects guests away from checkout', function () {
    $lease = signedLeaseFor(applicant());

    $this->post(route('leases.checkout', $lease))
        ->assertRedirect(route('login'));
});

it('does not activate a lease when the webhook omits amount_total', function () {
    $tenant = applicant();
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)->post(route('leases.checkout', $lease));
    $lease->refresh();

    stripeWebhook('checkout.session.completed', [
        'id' => $lease->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'payment_status' => 'paid',
        'status' => 'complete',
        'currency' => 'eur',
        'metadata' => ['lease_id' => (string) $lease->id],
        'client_reference_id' => (string) $lease->id,
    ])->assertOk();

    expect($lease->fresh()->status)->toBe(LeaseStatus::PaymentPending)
        ->and($lease->fresh()->paid_at)->toBeNull();
});

it('does not activate a lease when the webhook amount does not match', function () {
    $tenant = applicant();
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)->post(route('leases.checkout', $lease));
    $lease->refresh();

    stripeWebhook('checkout.session.completed', [
        'id' => $lease->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'payment_status' => 'paid',
        'status' => 'complete',
        'amount_total' => 1,
        'currency' => 'eur',
        'metadata' => ['lease_id' => (string) $lease->id],
        'client_reference_id' => (string) $lease->id,
    ])->assertOk();

    expect($lease->fresh()->status)->toBe(LeaseStatus::PaymentPending)
        ->and($lease->fresh()->paid_at)->toBeNull();
});

it('does not expose lease create or edit pages', function () {
    $lease = signedLeaseFor(applicant());

    $this->actingAs(admin())
        ->get('/admin/leases/create')
        ->assertNotFound();

    $this->actingAs(admin())
        ->get('/admin/leases/'.$lease->getKey().'/edit')
        ->assertNotFound();

    expect(LeaseResource::canEdit($lease))->toBeFalse();
});

it('shows payment status in the filament lease table', function () {
    $lease = Lease::factory()->paymentPending()->create();

    $this->actingAs(admin());

    Livewire::test(ListLeases::class)
        ->assertOk()
        ->assertSee($lease->room->title)
        ->assertSee('Payment pending')
        ->assertSee('Pending');
});

it('lets the tenant retry checkout after the stripe session expires', function () {
    $tenant = applicant();
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)->post(route('leases.checkout', $lease))->assertRedirect();
    $lease->refresh();

    stripeWebhook('checkout.session.expired', [
        'id' => $lease->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'status' => 'expired',
        'payment_status' => 'unpaid',
        'metadata' => ['lease_id' => (string) $lease->id],
    ])->assertOk();

    $this->actingAs($tenant)
        ->post(route('leases.checkout', $lease))
        ->assertRedirect($this->gateway->url);

    expect($lease->fresh()->status)->toBe(LeaseStatus::PaymentPending)
        ->and($this->gateway->created)->toHaveCount(2);
});

it('does not activate a lease twice from a repeated paid webhook', function () {
    Notification::fake();

    $tenant = applicant();
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)->post(route('leases.checkout', $lease));
    $lease->refresh();

    $payload = [
        'id' => $lease->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'payment_status' => 'paid',
        'status' => 'complete',
        'amount_total' => $lease->paymentTotalCents(),
        'currency' => 'eur',
        'metadata' => ['lease_id' => (string) $lease->id],
        'client_reference_id' => (string) $lease->id,
    ];

    stripeWebhook('checkout.session.completed', $payload)->assertOk();
    $paidAt = $lease->fresh()->paid_at;

    stripeWebhook('checkout.session.completed', $payload)->assertOk();

    expect($lease->fresh()->status)->toBe(LeaseStatus::Active)
        ->and($lease->fresh()->paid_at?->equalTo($paidAt))->toBeTrue();

    Notification::assertSentToTimes($tenant, LeasePaymentReceivedNotification::class, 1);
});

it('ignores a completed webhook that is not marked paid', function () {
    $tenant = applicant();
    $lease = signedLeaseFor($tenant);

    $this->actingAs($tenant)->post(route('leases.checkout', $lease));
    $lease->refresh();

    stripeWebhook('checkout.session.completed', [
        'id' => $lease->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'payment_status' => 'unpaid',
        'status' => 'complete',
        'amount_total' => $lease->paymentTotalCents(),
        'currency' => 'eur',
        'metadata' => ['lease_id' => (string) $lease->id],
        'client_reference_id' => (string) $lease->id,
    ])->assertOk();

    expect($lease->fresh()->status)->toBe(LeaseStatus::PaymentPending)
        ->and($lease->fresh()->paid_at)->toBeNull();
});

it('does not activate an unsigned lease from a paid webhook', function () {
    $lease = sentLeaseFor(applicant());

    stripeWebhook('checkout.session.completed', [
        'id' => 'cs_test_unsigned',
        'object' => 'checkout.session',
        'payment_status' => 'paid',
        'status' => 'complete',
        'amount_total' => $lease->paymentTotalCents(),
        'currency' => 'eur',
        'metadata' => ['lease_id' => (string) $lease->id],
        'client_reference_id' => (string) $lease->id,
    ])->assertOk();

    expect($lease->fresh()->status)->toBe(LeaseStatus::Sent)
        ->and($lease->fresh()->paid_at)->toBeNull();
});

it('ignores paid webhooks for an unknown lease', function () {
    stripeWebhook('checkout.session.completed', [
        'id' => 'cs_test_unknown',
        'object' => 'checkout.session',
        'payment_status' => 'paid',
        'status' => 'complete',
        'amount_total' => 165000,
        'currency' => 'eur',
        'metadata' => ['lease_id' => '999999'],
        'client_reference_id' => '999999',
    ])->assertOk();

    expect(Lease::query()->where('status', LeaseStatus::Active)->count())->toBe(0);
});

it('forbids checkout on leases that are not signed or payment pending', function () {
    $tenant = applicant();
    $sent = sentLeaseFor($tenant);
    $active = signedLeaseFor($tenant);
    $active->update([
        'status' => LeaseStatus::Active,
        'paid_at' => now(),
    ]);

    $this->actingAs($tenant)
        ->post(route('leases.checkout', $sent))
        ->assertForbidden();

    $this->actingAs($tenant)
        ->post(route('leases.checkout', $active))
        ->assertForbidden();
});
