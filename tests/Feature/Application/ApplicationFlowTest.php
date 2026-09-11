<?php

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
        ->assertSee('Request sent')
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
});
