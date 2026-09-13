<?php

use App\Enums\ApplicationStatus;
use App\Enums\LeaseStatus;

it('treats submitted and under review applications as open', function (ApplicationStatus $status, bool $open) {
    expect($status->isOpen())->toBe($open);
})->with([
    [ApplicationStatus::Submitted, true],
    [ApplicationStatus::UnderReview, true],
    [ApplicationStatus::Accepted, false],
    [ApplicationStatus::Rejected, false],
    [ApplicationStatus::Withdrawn, false],
]);

it('occupies a room from draft through active', function (LeaseStatus $status, bool $occupies) {
    expect($status->occupiesRoom())->toBe($occupies);
})->with([
    [LeaseStatus::Draft, true],
    [LeaseStatus::Sent, true],
    [LeaseStatus::Signed, true],
    [LeaseStatus::PaymentPending, true],
    [LeaseStatus::Active, true],
    [LeaseStatus::Void, false],
    [LeaseStatus::Ended, false],
]);

it('allows checkout only after the lease is signed and before it is active', function (LeaseStatus $status, bool $canStart) {
    expect($status->canStartCheckout())->toBe($canStart);
})->with([
    [LeaseStatus::Draft, false],
    [LeaseStatus::Sent, false],
    [LeaseStatus::Signed, true],
    [LeaseStatus::PaymentPending, true],
    [LeaseStatus::Active, false],
    [LeaseStatus::Void, false],
    [LeaseStatus::Ended, false],
]);
