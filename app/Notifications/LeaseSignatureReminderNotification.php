<?php

namespace App\Notifications;

use App\Models\Lease;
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

        return (new MailMessage)
            ->subject(__('mail.lease_signature_reminder.subject'))
            ->greeting(__('mail.lease_signature_reminder.greeting', ['name' => $notifiable->name]))
            ->line(__('mail.lease_signature_reminder.intro', ['room' => $this->lease->room->title]))
            ->line(__('mail.lease_signature_reminder.next'))
            ->action(__('mail.lease_signature_reminder.action'), route('dashboard'));
    }
}
