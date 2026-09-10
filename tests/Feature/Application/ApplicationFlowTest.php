<?php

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
        ->assertSee('Request sent');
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
