<?php

use App\Models\Application;
use App\Models\Lease;
use App\Notifications\ApplicationReviewReminderNotification;
use App\Notifications\LeaseSignatureReminderNotification;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Notification;

it('reminds applicants when an open application is still waiting after 48 hours', function () {
    $user = applicant();
    $application = Application::factory()->for($user, 'user')->create();

    $this->travel(48)->hours();

    Notification::fake();

    $this->artisan('follow-ups:send')
        ->expectsOutputToContain('Sent 1 application reminder(s) and 0 signature reminder(s).')
        ->assertSuccessful();

    Notification::assertSentTo($user, ApplicationReviewReminderNotification::class, function (ApplicationReviewReminderNotification $notification) use ($user, $application): bool {
        $mail = $notification->toMail($user);

        return $mail->subject === __('mail.application_review_reminder.subject')
            && str_contains(implode(' ', $mail->introLines), $application->room->title)
            && $mail->actionUrl === route('dashboard');
    });

    expect($application->fresh()->review_reminder_sent_at)->not->toBeNull();
});

it('reminds under-review applications once and skips withdrawn or fresh ones', function () {
    $staleUser = applicant();
    $freshUser = applicant();
    $withdrawnUser = applicant();
    $reviewUser = applicant();

    Application::factory()->for($staleUser, 'user')->create();
    Application::factory()->for($reviewUser, 'user')->underReview()->create();
    Application::factory()->for($withdrawnUser, 'user')->withdrawn()->create();

    $this->travel(49)->hours();

    Application::factory()->for($freshUser, 'user')->create();

    Notification::fake();

    $this->artisan('follow-ups:send')->assertSuccessful();
    $this->artisan('follow-ups:send')->assertSuccessful();

    Notification::assertSentToTimes($staleUser, ApplicationReviewReminderNotification::class, 1);
    Notification::assertSentToTimes($reviewUser, ApplicationReviewReminderNotification::class, 1);
    Notification::assertNotSentTo($freshUser, ApplicationReviewReminderNotification::class);
    Notification::assertNotSentTo($withdrawnUser, ApplicationReviewReminderNotification::class);
});

it('does not remind applications younger than the waiting period', function () {
    $user = applicant();
    Application::factory()->for($user, 'user')->create();

    $this->travel(47)->hours();

    Notification::fake();

    $this->artisan('follow-ups:send')->assertSuccessful();

    Notification::assertNothingSent();
});

it('reminds tenants when a sent lease is still unsigned after 24 hours', function () {
    $user = applicant();
    $lease = sentLeaseFor($user);

    $this->travel(24)->hours();

    Notification::fake();

    $this->artisan('follow-ups:send')
        ->expectsOutputToContain('Sent 0 application reminder(s) and 1 signature reminder(s).')
        ->assertSuccessful();

    Notification::assertSentTo($user, LeaseSignatureReminderNotification::class, function (LeaseSignatureReminderNotification $notification) use ($user, $lease): bool {
        $mail = $notification->toMail($user);

        return $mail->subject === __('mail.lease_signature_reminder.subject')
            && str_contains(implode(' ', $mail->introLines), $lease->room->title)
            && $mail->actionUrl === route('dashboard');
    });

    expect($lease->fresh()->signature_reminder_sent_at)->not->toBeNull();
});

it('sends follow-up mail in the applicant preferred locale even when the app locale is english', function () {
    $user = applicant(['locale' => 'de']);
    $application = Application::factory()->for($user, 'user')->create();

    $this->travel(48)->hours();

    Notification::fake();

    $this->artisan('follow-ups:send')->assertSuccessful();

    expect(app()->getLocale())->toBe('en');

    Notification::assertSentTo($user, ApplicationReviewReminderNotification::class, function (ApplicationReviewReminderNotification $notification) use ($user): bool {
        $mail = $notification->toMail($user);

        return $mail->subject === __('mail.application_review_reminder.subject', locale: 'de')
            && $mail->actionText === __('mail.application_review_reminder.action', locale: 'de');
    });
});

it('does not remind signed, draft, or freshly sent leases', function () {
    $unsigned = applicant();
    $signed = applicant();
    $draftUser = applicant();
    $fresh = applicant();

    sentLeaseFor($unsigned);
    signedLeaseFor($signed);
    Lease::factory()->for(Application::factory()->for($draftUser, 'user')->accepted())->create();

    $this->travel(25)->hours();

    sentLeaseFor($fresh);

    Notification::fake();

    $this->artisan('follow-ups:send')->assertSuccessful();
    $this->artisan('follow-ups:send')->assertSuccessful();

    Notification::assertSentToTimes($unsigned, LeaseSignatureReminderNotification::class, 1);
    Notification::assertNotSentTo($signed, LeaseSignatureReminderNotification::class);
    Notification::assertNotSentTo($draftUser, LeaseSignatureReminderNotification::class);
    Notification::assertNotSentTo($fresh, LeaseSignatureReminderNotification::class);
});

it('schedules follow-up reminders daily in Vienna without overlapping', function () {
    $event = collect(app(Schedule::class)->events())
        ->first(fn ($event): bool => str_contains((string) $event->command, 'follow-ups:send'));

    expect($event)->not->toBeNull()
        ->and($event->expression)->toBe('0 8 * * *')
        ->and((string) $event->timezone)->toBe('Europe/Vienna')
        ->and($event->withoutOverlapping)->toBeTrue();
});
