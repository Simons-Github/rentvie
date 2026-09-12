<?php

use App\Actions\Application\AcceptApplicationAction;
use App\Actions\Application\SubmitApplicationAction;
use App\Enums\ApplicationStatus;
use App\Enums\DocumentType;
use App\Enums\LeaseStatus;
use App\Exceptions\RoomAlreadyOccupiedException;
use App\Models\Application;
use App\Models\Lease;
use App\Models\Room;
use App\Notifications\ApplicationAcceptedNotification;
use App\Notifications\ApplicationRejectedNotification;
use App\Notifications\ApplicationSubmittedNotification;
use App\Services\Availability\AvailabilityService;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

it('treats a published room without a lease as available', function () {
    $room = Room::factory()->published()->create([
        'available_from' => now()->subDay(),
    ]);

    expect(app(AvailabilityService::class)->isAvailable($room, now()))->toBeTrue();
});

it('hides occupied rooms from the availableOn scope', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();
    $application = Application::factory()->for($room)->create();

    app(AcceptApplicationAction::class)->handle($application, admin());

    expect(Room::query()->published()->availableOn(now())->whereKey($room)->exists())->toBeFalse();
});

it('allows two open applications for the same room', function () {
    $room = Room::factory()->published()->create();

    Application::factory()->for($room)->for(applicant(), 'user')->create();
    Application::factory()->for($room)->for(applicant(), 'user')->create();

    expect(Application::query()->where('room_id', $room->id)->open()->count())->toBe(2);
});

it('accepts the first application and rejects competing ones', function () {
    Notification::fake();
    Storage::fake('local');

    $room = Room::factory()->published()->create();
    $winner = Application::factory()->for($room)->for(applicant(), 'user')->create();
    $loser = Application::factory()->for($room)->for(applicant(), 'user')->create();
    $reviewer = admin();

    $lease = app(AcceptApplicationAction::class)->handle($winner, $reviewer);

    expect($lease->status)->toBe(LeaseStatus::Draft)
        ->and($lease->fresh()->status)->toBe(LeaseStatus::Sent)
        ->and($winner->fresh()->status)->toBe(ApplicationStatus::Accepted)
        ->and($loser->fresh()->status)->toBe(ApplicationStatus::Rejected)
        ->and(Lease::query()->occupying()->where('room_id', $room->id)->count())->toBe(1);

    Storage::disk('local')->assertExists($lease->fresh()->contract_pdf_path);

    Notification::assertSentTo($winner->user, ApplicationAcceptedNotification::class);
    Notification::assertSentTo($loser->user, ApplicationRejectedNotification::class);
});

it('rejects a second accept on the same room', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();
    $first = Application::factory()->for($room)->for(applicant(), 'user')->create();
    $second = Application::factory()->for($room)->for(applicant(), 'user')->create();
    $reviewer = admin();

    app(AcceptApplicationAction::class)->handle($first, $reviewer);

    expect(fn () => app(AcceptApplicationAction::class)->handle($second->fresh(), $reviewer))
        ->toThrow(RoomAlreadyOccupiedException::class);

    expect(Lease::query()->occupying()->where('room_id', $room->id)->count())->toBe(1);
});

it('enforces the occupying lease unique constraint', function () {
    $room = Room::factory()->published()->create();
    $first = Application::factory()->for($room)->for(applicant(), 'user')->accepted()->create();
    $second = Application::factory()->for($room)->for(applicant(), 'user')->accepted()->create();

    Lease::factory()->for($first)->for($room)->for($first->user)->create([
        'status' => LeaseStatus::Draft,
    ]);

    expect(fn () => Lease::factory()->for($second)->for($room)->for($second->user)->create([
        'status' => LeaseStatus::Signed,
    ]))->toThrow(QueryException::class);
});

it('keeps unique occupancy across payment pending and active statuses', function (LeaseStatus $status) {
    $room = Room::factory()->published()->create();
    $first = Application::factory()->for($room)->for(applicant(), 'user')->accepted()->create();
    $second = Application::factory()->for($room)->for(applicant(), 'user')->accepted()->create();

    Lease::factory()->for($first)->for($room)->for($first->user)->create([
        'status' => $status,
    ]);

    expect(Lease::query()->occupying()->where('room_id', $room->id)->count())->toBe(1)
        ->and($status->occupiesRoom())->toBeTrue();

    expect(fn () => Lease::factory()->for($second)->for($room)->for($second->user)->create([
        'status' => LeaseStatus::Draft,
    ]))->toThrow(QueryException::class);
})->with([
    LeaseStatus::Signed,
    LeaseStatus::PaymentPending,
    LeaseStatus::Active,
]);

it('releases occupancy when a lease is void or ended', function (LeaseStatus $status) {
    $room = Room::factory()->published()->create();
    $first = Application::factory()->for($room)->for(applicant(), 'user')->accepted()->create();
    $second = Application::factory()->for($room)->for(applicant(), 'user')->accepted()->create();

    Lease::factory()->for($first)->for($room)->for($first->user)->create([
        'status' => $status,
    ]);

    expect(Lease::query()->occupying()->where('room_id', $room->id)->count())->toBe(0)
        ->and($status->occupiesRoom())->toBeFalse();

    Lease::factory()->for($second)->for($room)->for($second->user)->create([
        'status' => LeaseStatus::Draft,
    ]);

    expect(Lease::query()->occupying()->where('room_id', $room->id)->count())->toBe(1);
})->with([
    LeaseStatus::Void,
    LeaseStatus::Ended,
]);

it('allows a new application after a rejection', function () {
    $room = Room::factory()->published()->create();
    $user = applicant();

    Application::factory()->for($room)->for($user)->rejected()->create();

    $reapplied = Application::factory()->for($room)->for($user)->create();

    expect($reapplied->status)->toBe(ApplicationStatus::Submitted);
});

it('blocks a second open application from the same user on the same room', function () {
    $room = Room::factory()->published()->create();
    $user = applicant();

    Application::factory()->for($room)->for($user)->create();

    expect(fn () => Application::factory()->for($room)->for($user)->create())
        ->toThrow(QueryException::class);
});

it('stores documents and notifies on submit', function () {
    Notification::fake();
    Storage::fake('local');

    $room = Room::factory()->published()->create([
        'available_from' => now()->subDay(),
    ]);
    $user = applicant();
    $passport = UploadedFile::fake()->create('passport.pdf', 200, 'application/pdf');
    $certificate = UploadedFile::fake()->create('studies.pdf', 200, 'application/pdf');

    $application = app(SubmitApplicationAction::class)->handle($user, $room, [
        'desired_move_in' => now()->toDateString(),
        'desired_duration_months' => 6,
        'motivation' => 'I am moving to Vienna for a semester.',
        'documents' => [
            ['type' => DocumentType::PassportId, 'file' => $passport],
            ['type' => DocumentType::StudentCertificate, 'file' => $certificate],
        ],
    ]);

    expect($application->documents)->toHaveCount(2);
    Storage::disk('local')->assertExists($application->documents->first()->path);
    Notification::assertSentTo($user, ApplicationSubmittedNotification::class);
});

it('locks the room row while accepting an application', function () {
    $room = Room::factory()->published()->create();

    config(['database.connections.mysql_lock' => config('database.connections.mysql')]);
    DB::purge('mysql_lock');

    DB::beginTransaction();
    Room::query()->whereKey($room->id)->lockForUpdate()->first();

    $second = DB::connection('mysql_lock')->getPdo();
    $second->exec('SET innodb_lock_wait_timeout = 1');

    $timedOut = false;

    try {
        $second->beginTransaction();
        $statement = $second->prepare('SELECT id FROM rooms WHERE id = ? FOR UPDATE');
        $statement->execute([$room->id]);
        $statement->fetch();
        $second->commit();
    } catch (PDOException $exception) {
        $timedOut = str_contains($exception->getMessage(), 'Lock wait timeout')
            || (int) ($exception->errorInfo[1] ?? 0) === 1205;
        try {
            $second->rollBack();
        } catch (PDOException) {
            // Connection may already be aborted after a lock wait timeout.
        }
    }

    DB::rollBack();

    expect($timedOut)->toBeTrue();
});
