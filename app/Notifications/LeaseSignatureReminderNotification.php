<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaseSignatureReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lease $lease) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->lease->loadMissing('room');
        $locale = $notifiable instanceof User
            ? $notifiable->preferredLocale()
            : app()->getLocale();

        return (new MailMessage)
            ->subject(__('mail.lease_signature_reminder.subject', locale: $locale))
            ->greeting(__('mail.lease_signature_reminder.greeting', ['name' => $notifiable->name], $locale))
            ->line(__('mail.lease_signature_reminder.intro', ['room' => $this->lease->room->title], $locale))
            ->line(__('mail.lease_signature_reminder.next', locale: $locale))
            ->action(__('mail.lease_signature_reminder.action', locale: $locale), route('dashboard'));
    }
}
