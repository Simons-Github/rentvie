<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationRejectedNotification extends Notification implements ShouldQueue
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

        return (new MailMessage)
            ->subject('Update on your Bulldog Living application')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Your application for '.$this->application->room->title.' was not selected.')
            ->line($this->application->rejection_reason ?: 'Please browse other rooms — new ones open regularly.')
            ->action('Browse rooms', url('/'));
    }
}
