<?php

namespace App\Notifications;

use App\Models\Lease;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeasePaymentReceivedNotification extends Notification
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
                ->subject('Lease payment received: '.$this->lease->room->title)
                ->greeting('Payment received')
                ->line($this->lease->user->name.' paid the deposit and first month’s rent for '.$this->lease->room->title.'.')
                ->line('Amount: '.$this->lease->formattedPaymentTotal())
                ->action('Open lease', url('/admin/leases/'.$this->lease->id));
        }

        return (new MailMessage)
            ->subject('Your RentVie payment is confirmed')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('We received your payment of '.$this->lease->formattedPaymentTotal().' for '.$this->lease->room->title.'.')
            ->line('Move-in is confirmed. You can review the details on your dashboard.')
            ->action('See your dashboard', url('/dashboard'));
    }
}
