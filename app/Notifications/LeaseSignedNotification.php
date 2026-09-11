<?php

namespace App\Notifications;

use App\Models\Lease;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaseSignedNotification extends Notification
{
    use Queueable;

    public function __construct(public Lease $lease, public string $audience = 'applicant') {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->lease->loadMissing(['user', 'room']);

        if ($this->audience === 'admin') {
            return (new MailMessage)
                ->subject('Lease signed: '.$this->lease->room->title)
                ->greeting('Lease signed')
                ->line($this->lease->user->name.' signed the tenancy agreement for '.$this->lease->room->title.'.')
                ->line('Signed name: '.$this->lease->signature_name)
                ->action('Open lease', url('/admin/leases/'.$this->lease->id));
        }

        return (new MailMessage)
            ->subject('Your RentVie lease is signed')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('You signed the tenancy agreement for '.$this->lease->room->title.'.')
            ->line('You can download the contract from your dashboard. Deposit collection via Stripe is a later phase.')
            ->action('See your dashboard', url('/dashboard'));
    }
}
