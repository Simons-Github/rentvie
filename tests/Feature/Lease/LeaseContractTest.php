<?php

use App\Actions\Application\AcceptApplicationAction;
use App\Actions\Lease\GenerateLeaseContractAction;
use App\Actions\Lease\SignLeaseAction;
use App\Enums\LeaseStatus;
use App\Exceptions\LeaseNotSignableException;
use App\Jobs\GenerateLeaseContractJob;
use App\Livewire\LeaseSignature;
use App\Models\Application;
use App\Models\Lease;
use App\Notifications\LeaseSignedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('creates a draft lease on accept and queues pdf generation', function () {
    Queue::fake();
    Storage::fake('local');

    $application = Application::factory()->for(applicant(), 'user')->create();

    $lease = app(AcceptApplicationAction::class)->handle($application, admin());

    expect($lease->status)->toBe(LeaseStatus::Draft)
        ->and($lease->user_id)->toBe($application->user_id)
        ->and($lease->room_id)->toBe($application->room_id);

    Queue::assertPushed(GenerateLeaseContractJob::class, function (GenerateLeaseContractJob $job) use ($lease): bool {
        return $job->lease->is($lease);
    });
});

it('generates a bilingual contract pdf and marks the lease as sent', function () {
    Storage::fake('local');

    $lease = Lease::factory()->create();

    app(GenerateLeaseContractAction::class)->handle($lease);

    $lease->refresh();

    expect($lease->status)->toBe(LeaseStatus::Sent)
        ->and($lease->hasContractPdf())->toBeTrue();

    Storage::disk('local')->assertExists($lease->contract_pdf_path);
    expect(Storage::disk('local')->get($lease->contract_pdf_path))->toStartWith('%PDF');

    $html = view('leases.contract', ['lease' => $lease->load(['user', 'room.property.district'])])->render();

    expect($html)->toContain($lease->room->depositFormatted())
        ->and($html)->toContain($lease->room->monthlyRentFormatted())
        ->and($html)->toContain($lease->formattedPaymentTotal())
        ->and($html)->toContain(__('lease.payment_title', locale: 'en'))
        ->and($html)->not->toContain('later phase')
        ->and($html)->not->toContain('spätere Phase');
});

it('stores the contract pdf on the configured filesystem disk', function () {
    config(['filesystems.default' => 's3']);
    Storage::fake('s3');

    $lease = Lease::factory()->create();

    app(GenerateLeaseContractAction::class)->handle($lease);

    $lease->refresh();

    expect($lease->contract_pdf_disk)->toBe('s3')
        ->and($lease->hasContractPdf())->toBeTrue();

    Storage::disk('s3')->assertExists($lease->contract_pdf_path);
});

it('lets the tenant and an admin download the contract pdf', function () {
    Storage::fake('local');

    $tenant = applicant();
    $lease = sentLeaseFor($tenant);

    $this->actingAs($tenant)
        ->get(route('leases.contract', $lease))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs(admin())
        ->get(route('leases.contract', $lease))
        ->assertOk();
});

it('omits CSP on inline lease pdfs so the browser viewer can render in the dashboard iframe', function () {
    Storage::fake('local');

    $tenant = applicant();
    $lease = sentLeaseFor($tenant);

    $response = $this->actingAs($tenant)
        ->get(route('leases.contract', $lease))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeaderMissing('X-Frame-Options')
        ->assertHeaderMissing('X-Robots-Tag');

    expect($response->headers->get('Content-Security-Policy'))->toBe("frame-ancestors 'self'");
});

it('embeds the contract pdf with a same-origin iframe on the dashboard', function () {
    Storage::fake('local');

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = sentLeaseFor($tenant);
    $previewUrl = route('leases.contract', $lease, absolute: false);

    $this->actingAs($tenant)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee($previewUrl, false)
        ->assertSee('wire:ignore', false);

    $csp = $this->actingAs($tenant)->get(route('dashboard'))->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain("frame-src 'self' blob:")
        ->toContain("object-src 'self' blob:");
});

it('forbids another applicant from downloading a lease pdf', function () {
    Storage::fake('local');

    $lease = sentLeaseFor(applicant());

    $this->actingAs(applicant())
        ->get(route('leases.contract', $lease))
        ->assertForbidden();
});

it('redirects guests away from the lease pdf', function () {
    Storage::fake('local');

    $lease = sentLeaseFor(applicant());

    $this->get(route('leases.contract', $lease))
        ->assertRedirect(route('login'));
});

it('stores the request ip when a lease is signed through the action', function () {
    Storage::fake('local');
    Notification::fake();

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = sentLeaseFor($tenant);

    $signed = app(SignLeaseAction::class)->handle($lease, $tenant, 'Maya Applicant', '203.0.113.10');

    expect($signed->signature_ip)->toBe('203.0.113.10')
        ->and($signed->status)->toBe(LeaseStatus::Signed);
});

it('lets the tenant sign a sent lease and notifies tenant and admin', function () {
    Storage::fake('local');
    Notification::fake();

    $tenant = applicant(['name' => 'Maya Applicant']);
    $reviewer = admin();
    $lease = sentLeaseFor($tenant);

    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10']);

    Livewire::actingAs($tenant)
        ->test(LeaseSignature::class, ['lease' => $lease])
        ->set('signature_name', 'Maya Applicant')
        ->set('accepted_terms', true)
        ->call('sign')
        ->assertHasNoErrors();

    $lease->refresh();

    expect($lease->status)->toBe(LeaseStatus::Signed)
        ->and($lease->signature_name)->toBe('Maya Applicant')
        ->and($lease->signature_ip)->not->toBeEmpty()
        ->and($lease->signed_at)->not->toBeNull();

    Notification::assertSentTo($tenant, LeaseSignedNotification::class);
    Notification::assertSentTo($reviewer, LeaseSignedNotification::class);
});

it('rejects a signature that does not match the account name', function () {
    Storage::fake('local');

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = sentLeaseFor($tenant);

    Livewire::actingAs($tenant)
        ->test(LeaseSignature::class, ['lease' => $lease])
        ->set('signature_name', 'Someone Else')
        ->set('accepted_terms', true)
        ->call('sign')
        ->assertHasErrors(['signature_name']);

    expect($lease->fresh()->status)->toBe(LeaseStatus::Sent);
});

it('prevents signing a lease twice', function () {
    Storage::fake('local');
    Notification::fake();

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = sentLeaseFor($tenant);

    app(SignLeaseAction::class)->handle($lease, $tenant, 'Maya Applicant', '127.0.0.1');

    expect(fn () => app(SignLeaseAction::class)->handle($lease->fresh(), $tenant, 'Maya Applicant', '127.0.0.1'))
        ->toThrow(LeaseNotSignableException::class);

    Livewire::actingAs($tenant)
        ->test(LeaseSignature::class, ['lease' => $lease->fresh()])
        ->assertSee(__('dashboard.lease.completed'))
        ->assertDontSee(__('dashboard.lease.submit'))
        ->call('sign')
        ->assertForbidden();
});

it('forbids another applicant from signing a foreign lease', function () {
    Storage::fake('local');

    $owner = applicant(['name' => 'Maya Applicant']);
    $stranger = applicant(['name' => 'Jonas Applicant']);
    $lease = sentLeaseFor($owner);

    Livewire::actingAs($stranger)
        ->test(LeaseSignature::class, ['lease' => $lease])
        ->assertForbidden();

    expect(fn () => app(SignLeaseAction::class)->handle($lease, $stranger, 'Jonas Applicant', '127.0.0.1'))
        ->toThrow(LeaseNotSignableException::class);
});

it('shows the contract step and signature form on the applicant dashboard', function () {
    Storage::fake('local');

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = sentLeaseFor($tenant);

    $this->actingAs($tenant)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.stepper.please_sign'))
        ->assertSee(__('dashboard.lease.submit'))
        ->assertSee(__('dashboard.lease.download'));

    $lease->update([
        'status' => LeaseStatus::Signed,
        'signed_at' => now(),
        'signature_name' => 'Maya Applicant',
    ]);

    $this->actingAs($tenant)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.stepper.contract_complete'))
        ->assertDontSee(__('dashboard.lease.submit'));
});

it('renders german lease copy on the dashboard after a locale switch', function () {
    Storage::fake('local');

    $tenant = applicant();
    sentLeaseFor($tenant);

    $this->from(route('dashboard'))
        ->get(route('locale.switch', 'de'))
        ->assertSessionHas('locale', 'de');

    $this->actingAs($tenant)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.stepper.please_sign', locale: 'de'))
        ->assertSee(__('dashboard.lease.accept_terms', locale: 'de'));
});

it('accepts a signature that matches after trimming and case folding', function () {
    Storage::fake('local');
    Notification::fake();

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = sentLeaseFor($tenant);

    Livewire::actingAs($tenant)
        ->test(LeaseSignature::class, ['lease' => $lease])
        ->set('signature_name', '  maya applicant  ')
        ->set('accepted_terms', true)
        ->call('sign')
        ->assertHasNoErrors();

    expect($lease->fresh()->status)->toBe(LeaseStatus::Signed)
        ->and($lease->fresh()->signature_name)->toBe('  maya applicant  ');
});

it('requires the applicant to accept the contract terms', function () {
    Storage::fake('local');

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = sentLeaseFor($tenant);

    Livewire::actingAs($tenant)
        ->test(LeaseSignature::class, ['lease' => $lease])
        ->set('signature_name', 'Maya Applicant')
        ->set('accepted_terms', false)
        ->call('sign')
        ->assertHasErrors(['accepted_terms']);

    expect($lease->fresh()->status)->toBe(LeaseStatus::Sent);
});

it('rate limits repeated signature attempts', function () {
    Storage::fake('local');

    $tenant = applicant(['name' => 'Maya Applicant']);
    $lease = sentLeaseFor($tenant);
    $key = 'leases:'.$tenant->id;

    foreach (range(1, 5) as $ignored) {
        RateLimiter::hit($key, 60);
    }

    Livewire::actingAs($tenant)
        ->test(LeaseSignature::class, ['lease' => $lease])
        ->set('signature_name', 'Maya Applicant')
        ->set('accepted_terms', true)
        ->call('sign')
        ->assertHasErrors(['signature_name'])
        ->assertSee(__('dashboard.lease.rate_limited'));

    expect($lease->fresh()->status)->toBe(LeaseStatus::Sent);
});

it('is a no-op when generating a contract for a lease that is already sent or signed', function () {
    Storage::fake('local');

    $sent = sentLeaseFor(applicant());
    $signed = signedLeaseFor(applicant());
    $originalPath = $sent->contract_pdf_path;

    expect(app(GenerateLeaseContractAction::class)->handle($sent)->status)->toBe(LeaseStatus::Sent)
        ->and($sent->fresh()->contract_pdf_path)->toBe($originalPath)
        ->and(app(GenerateLeaseContractAction::class)->handle($signed)->status)->toBe(LeaseStatus::Signed);
});

it('returns 404 when the contract pdf is missing', function () {
    Storage::fake('local');

    $tenant = applicant();
    $lease = Lease::factory()->for(Application::factory()->for($tenant, 'user')->accepted())->create();

    $this->actingAs($tenant)
        ->get(route('leases.contract', $lease))
        ->assertNotFound();
});

it('shows a checkout flash on the dashboard after stripe redirects back', function (string $query, string $message) {
    Storage::fake('local');

    $tenant = applicant();
    signedLeaseFor($tenant);

    $this->actingAs($tenant)
        ->get(route('dashboard', ['checkout' => $query]))
        ->assertOk()
        ->assertSee($message);
})->with([
    ['success', 'Payment submitted. We will confirm it shortly.'],
    ['cancelled', 'Payment was cancelled. You can try the payment again when you are ready.'],
]);
