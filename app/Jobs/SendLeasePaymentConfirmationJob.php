<?php

namespace App\Jobs;

use App\Enums\RoleName;
use App\Models\Lease;
use App\Models\User;
use App\Notifications\LeasePaymentReceivedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendLeasePaymentConfirmationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lease $lease) {}

    public function handle(): void
    {
        $this->lease->loadMissing(['user', 'room']);

        $this->lease->user->notify(new LeasePaymentReceivedNotification($this->lease, 'applicant'));

        User::role(RoleName::Admin)->each(function (User $admin): void {
            $admin->notify(new LeasePaymentReceivedNotification($this->lease, 'admin'));
        });
    }
}
