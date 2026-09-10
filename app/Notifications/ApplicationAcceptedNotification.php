<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationAcceptedNotification extends Notification implements ShouldQueue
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
            ->subject('Your Vienna room application was accepted')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Good news — you have been accepted for '.$this->application->room->title.'.')
            ->line('The next step is the contract. In this demo, digital signature is a later phase, so we will mark it as pending for now.')
            ->action('See your status', url('/dashboard'));
    }
}
