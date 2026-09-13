<?php

use App\Actions\Application\AcceptApplicationAction;
use App\Actions\Application\SubmitApplicationAction;
use App\Enums\ApplicationStatus;
use App\Livewire\ApplicationWizard;
use App\Models\Application;
use App\Models\Room;
use App\Notifications\ApplicationSubmittedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('redirects guests from the apply page to login', function () {
    $room = Room::factory()->published()->create();

    $this->get(route('rooms.apply', $room))
        ->assertRedirect(route('login'));
});

it('lets an applicant submit a room application with documents', function () {
    Storage::fake('local');
    Notification::fake();

    $room = Room::factory()->published()->create(['title' => 'Sunny courtyard room']);
    $user = applicant();
    $flash = __('application.flash_sent', ['title' => $room->title]);

    Livewire::actingAs($user)
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', max(now()->toDateString(), $room->available_from->toDateString()))
        ->set('desired_duration_months', 6)
        ->set('motivation', 'I am moving to Vienna for a semester and need a furnished room close to campus life.')
        ->call('nextStep')
        ->set('passport', UploadedFile::fake()->image('passport.jpg'))
        ->set('student_certificate', UploadedFile::fake()->image('certificate.jpg'))
        ->call('nextStep')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $application = Application::query()->first();

    expect($application)->not->toBeNull()
        ->and($application->user_id)->toBe($user->id)
        ->and($application->room_id)->toBe($room->id)
        ->and($application->status)->toBe(ApplicationStatus::Submitted)
        ->and($application->documents)->toHaveCount(2);

    Notification::assertSentTo($user, ApplicationSubmittedNotification::class);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Sunny courtyard room')
        ->assertSee('Application sent')
        ->assertSee($flash);
});

it('keeps the wizard visible and creates no application when a required field is missing', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', max(now()->toDateString(), $room->available_from->toDateString()))
        ->set('desired_duration_months', 6)
        ->set('motivation', '')
        ->call('nextStep')
        ->assertHasErrors(['motivation'])
        ->assertSet('step', 1)
        ->assertSee(__('application.validation.motivation_required'))
        ->assertDontSee(__('application.send'))
        ->assertSee(__('application.continue'));

    expect(Application::query()->count())->toBe(0);
});

it('shows a review-step error and creates no application when submit validation fails', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', max(now()->toDateString(), $room->available_from->toDateString()))
        ->set('desired_duration_months', 6)
        ->set('motivation', 'I would really like to stay in this furnished Vienna room for my studies.')
        ->call('nextStep')
        ->set('passport', UploadedFile::fake()->image('passport.jpg'))
        ->set('student_certificate', UploadedFile::fake()->image('certificate.jpg'))
        ->call('nextStep')
        ->set('motivation', '')
        ->call('submit')
        ->assertHasErrors(['motivation'])
        ->assertNoRedirect()
        ->assertSet('step', 3)
        ->assertSee(__('application.validation.motivation_required'))
        ->assertSee(__('application.errors.heading'))
        ->assertSee(__('application.send'));

    expect(Application::query()->count())->toBe(0);
});

it('shows a generic error when sending the application fails unexpectedly', function () {
    Storage::fake('local');

    $this->mock(SubmitApplicationAction::class, function ($mock) {
        $mock->shouldReceive('handle')
            ->once()
            ->andThrow(new RuntimeException('storage is not writable'));
    });

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', max(now()->toDateString(), $room->available_from->toDateString()))
        ->set('desired_duration_months', 6)
        ->set('motivation', 'I would really like to stay in this furnished Vienna room for my studies.')
        ->call('nextStep')
        ->set('passport', UploadedFile::fake()->image('passport.jpg'))
        ->set('student_certificate', UploadedFile::fake()->image('certificate.jpg'))
        ->call('nextStep')
        ->call('submit')
        ->assertHasErrors(['form'])
        ->assertNoRedirect()
        ->assertSee(__('application.errors.generic'));

    expect(Application::query()->count())->toBe(0);
});

it('shows german upload errors without mixing in english copy', function () {
    Storage::fake('local');
    app()->setLocale('de');

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->call('_uploadErrored', 'student_certificate', json_encode([
            'message' => 'The files.0 failed to upload.',
            'errors' => ['files.0' => ['The files.0 failed to upload.']],
        ]), false)
        ->assertHasErrors(['student_certificate'])
        ->assertSee(__('application.errors.heading'))
        ->assertSee(__('application.validation.document_upload_failed'))
        ->assertDontSee('The student_certificate failed to upload.')
        ->assertDontSee('failed to upload');
});

it('rejects unsupported document uploads', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', now()->toDateString())
        ->set('motivation', 'I would really like to stay in this furnished Vienna room for my studies.')
        ->call('nextStep')
        ->set('passport', UploadedFile::fake()->create('notes.txt', 20, 'text/plain'))
        ->set('student_certificate', UploadedFile::fake()->image('certificate.jpg'))
        ->call('nextStep')
        ->assertHasErrors(['passport']);
});

it('queues the submitted application notification', function () {
    Storage::fake('local');
    Queue::fake();

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', now()->toDateString())
        ->set('motivation', 'I would really like to stay in this furnished Vienna room for my studies.')
        ->call('nextStep')
        ->set('passport', UploadedFile::fake()->image('passport.jpg'))
        ->set('student_certificate', UploadedFile::fake()->image('certificate.jpg'))
        ->call('nextStep')
        ->call('submit')
        ->assertHasNoErrors();

    Queue::assertPushed(SendQueuedNotifications::class);
});

it('lets an applicant withdraw their own open application', function () {
    $user = applicant();
    $application = Application::factory()->for($user, 'user')->create();

    $this->actingAs($user)
        ->post(route('applications.withdraw', $application))
        ->assertRedirect();

    expect($application->fresh()->status)->toBe(ApplicationStatus::Withdrawn);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.statuses.withdrawn'))
        ->assertSee(__('dashboard.stepper.request_sent'));
});

it('rejects a stay shorter than three months or longer than twelve', function (int $months) {
    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', now()->toDateString())
        ->set('desired_duration_months', $months)
        ->set('motivation', validMotivation())
        ->call('nextStep')
        ->assertHasErrors(['desired_duration_months'])
        ->assertSet('step', 1)
        ->assertSee(__('application.validation.duration_range'));
})->with([2, 13]);

it('rejects a motivation that is too short', function () {
    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', now()->toDateString())
        ->set('desired_duration_months', 6)
        ->set('motivation', 'Too short.')
        ->call('nextStep')
        ->assertHasErrors(['motivation'])
        ->assertSet('step', 1)
        ->assertSee(__('application.validation.motivation_min'));
});

it('rejects a move-in date in the past', function () {
    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', now()->subDay()->toDateString())
        ->set('desired_duration_months', 6)
        ->set('motivation', validMotivation())
        ->call('nextStep')
        ->assertHasErrors(['desired_move_in'])
        ->assertSet('step', 1);
});

it('keeps the applicant on the document step when a required file is missing', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', now()->toDateString())
        ->set('desired_duration_months', 6)
        ->set('motivation', validMotivation())
        ->call('nextStep')
        ->assertSet('step', 2)
        ->call('nextStep')
        ->assertHasErrors(['passport'])
        ->assertSet('step', 2)
        ->assertDontSee(__('application.send'));
});

it('rejects a document that is larger than five megabytes', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', now()->toDateString())
        ->set('desired_duration_months', 6)
        ->set('motivation', validMotivation())
        ->call('nextStep')
        ->set('passport', UploadedFile::fake()->create('passport.pdf', 5121, 'application/pdf'))
        ->set('student_certificate', UploadedFile::fake()->image('certificate.jpg'))
        ->call('nextStep')
        ->assertHasErrors(['passport'])
        ->assertSet('step', 2);
});

it('lets the applicant go back from documents without losing the stay details', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', now()->toDateString())
        ->set('desired_duration_months', 9)
        ->set('motivation', validMotivation())
        ->call('nextStep')
        ->assertSet('step', 2)
        ->call('previousStep')
        ->assertSet('step', 1)
        ->assertSet('desired_duration_months', 9)
        ->assertSee(__('application.continue'));
});

it('blocks a second open application for the same room from the wizard', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();
    $user = applicant();
    Application::factory()->for($room)->for($user, 'user')->create();

    wizardOnReview($user, $room)
        ->call('submit')
        ->assertHasErrors(['form'])
        ->assertSee(__('application.errors.duplicate'))
        ->assertNoRedirect();

    expect(Application::query()->where('user_id', $user->id)->where('room_id', $room->id)->count())->toBe(1);
});

it('does not submit when the room is no longer available', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();
    $user = applicant();
    $competing = Application::factory()->for($room)->for(applicant(), 'user')->create();

    app(AcceptApplicationAction::class)->handle($competing, admin());

    wizardOnReview($user, $room)
        ->call('submit')
        ->assertHasErrors(['desired_move_in'])
        ->assertSee(__('application.errors.unavailable'))
        ->assertNoRedirect();

    expect(Application::query()->where('user_id', $user->id)->count())->toBe(0);
});

it('rate limits repeated application submits', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();
    $user = applicant();
    $key = 'applications:'.$user->id;

    foreach (range(1, 5) as $ignored) {
        RateLimiter::hit($key, 60);
    }

    wizardOnReview($user, $room)
        ->call('submit')
        ->assertHasErrors(['form'])
        ->assertSee(__('application.rate_limited'));

    expect(Application::query()->count())->toBe(0);
});

it('returns 404 when applying to an unpublished or occupied room', function () {
    Storage::fake('local');

    $unpublished = Room::factory()->unpublished()->create();
    $occupied = Room::factory()->published()->create();
    $winner = Application::factory()->for($occupied)->for(applicant(), 'user')->create();

    app(AcceptApplicationAction::class)->handle($winner, admin());

    $this->actingAs(applicant())
        ->get(route('rooms.apply', $unpublished))
        ->assertNotFound();

    $this->actingAs(applicant())
        ->get(route('rooms.apply', $occupied))
        ->assertNotFound();
});

it('returns the applicant to the apply page after logging in from a guest redirect', function () {
    $room = Room::factory()->published()->create();
    $user = applicant();

    $this->get(route('rooms.apply', $room))
        ->assertRedirect(route('login'));

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('rooms.apply', $room));
});

it('forbids withdrawing an application that is no longer open', function (ApplicationStatus $status) {
    $user = applicant();
    $application = Application::factory()->for($user, 'user')->create(['status' => $status]);

    $this->actingAs($user)
        ->post(route('applications.withdraw', $application))
        ->assertForbidden();

    expect($application->fresh()->status)->toBe($status);
})->with([
    ApplicationStatus::Accepted,
    ApplicationStatus::Rejected,
    ApplicationStatus::Withdrawn,
]);

it('attaches sample documents instead of accepting uploads on the public demo', function () {
    config(['rentvie.sample_documents_only' => true]);
    Storage::fake('local');
    Notification::fake();

    $room = Room::factory()->published()->create();
    $user = applicant();

    Livewire::actingAs($user)
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', max(now()->toDateString(), $room->available_from->toDateString()))
        ->set('desired_duration_months', 6)
        ->set('motivation', validMotivation())
        ->call('nextStep')
        ->assertSee(__('application.documents_sample_help'))
        ->assertDontSee(__('application.document_types.passport_id'))
        ->call('nextStep')
        ->assertSee(__('application.documents_sample_files'))
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $application = Application::query()->first();

    expect($application)->not->toBeNull()
        ->and($application->documents)->toHaveCount(2)
        ->and($application->documents->pluck('original_name')->all())->toEqualCanonicalizing([
            'sample-passport.pdf',
            'sample-student-certificate.pdf',
        ]);
});

it('rejects identity file bindings when sample documents are required', function () {
    config(['rentvie.sample_documents_only' => true]);
    Storage::fake('local');

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('passport', UploadedFile::fake()->image('passport.jpg'))
        ->assertHasErrors(['form']);
});

it('does not issue a livewire upload url when sample documents are required', function () {
    config(['rentvie.sample_documents_only' => true]);

    $room = Room::factory()->published()->create();

    Livewire::actingAs(applicant())
        ->test(ApplicationWizard::class, ['room' => $room])
        ->call('_startUpload', 'passport', [
            ['name' => 'id.pdf', 'size' => 100, 'type' => 'application/pdf'],
        ], false)
        ->assertHasErrors(['form'])
        ->assertNotDispatched('upload:generatedSignedUrl');
});
