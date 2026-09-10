<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationSubmittedNotification extends Notification implements ShouldQueue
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
            ->subject('We received your Bulldog Living application')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Your application for '.$this->application->room->title.' is in.')
            ->line('We will review it and email you as soon as there is a decision.')
            ->action('Track your application', url('/dashboard'));
    }
}
