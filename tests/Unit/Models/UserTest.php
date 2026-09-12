<?php

use App\Enums\LeaseStatus;
use App\Models\Application;
use Illuminate\Support\Facades\Storage;

it('hides the password from serialization', function () {
    $user = applicant();

    expect($user->toArray())->not->toHaveKey('password')
        ->and($user->toArray())->not->toHaveKey('remember_token');
});

it('falls back to the app locale when the stored locale is invalid', function () {
    $user = applicant(['locale' => 'fr']);

    expect($user->preferredLocale())->toBe('en');
});

it('cannot delete an account that still has an application or lease', function () {
    Storage::fake('local');

    $free = applicant();
    $withApplication = applicant();
    $withLease = applicant();

    Application::factory()->for($withApplication, 'user')->create();
    signedLeaseFor($withLease);

    expect($free->canDeleteAccount())->toBeTrue()
        ->and($withApplication->canDeleteAccount())->toBeFalse()
        ->and($withLease->canDeleteAccount())->toBeFalse();
});

it('treats only signed payment pending and active leases as residency', function (LeaseStatus $status, bool $resident) {
    Storage::fake('local');

    $user = applicant();
    $lease = signedLeaseFor($user);
    $lease->update(['status' => $status]);

    expect($user->fresh()->isResident())->toBe($resident);
})->with([
    [LeaseStatus::Draft, false],
    [LeaseStatus::Sent, false],
    [LeaseStatus::Signed, true],
    [LeaseStatus::PaymentPending, true],
    [LeaseStatus::Active, true],
    [LeaseStatus::Void, false],
    [LeaseStatus::Ended, false],
]);
