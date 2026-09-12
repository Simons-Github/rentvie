<?php

namespace App\Notifications;

use App\Models\Application;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationReviewReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Application $application) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->application->loadMissing('room');
        $locale = $notifiable instanceof User
            ? $notifiable->preferredLocale()
            : app()->getLocale();

        return (new MailMessage)
            ->subject(__('mail.application_review_reminder.subject', locale: $locale))
            ->greeting(__('mail.application_review_reminder.greeting', ['name' => $notifiable->name], $locale))
            ->line(__('mail.application_review_reminder.intro', ['room' => $this->application->room->title], $locale))
            ->line(__('mail.application_review_reminder.next', locale: $locale))
            ->action(__('mail.application_review_reminder.action', locale: $locale), route('dashboard'));
    }
}
