<?php

namespace App\Jobs;

use App\Enums\RoleName;
use App\Models\Lease;
use App\Models\User;
use App\Notifications\LeaseSignedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendLeaseSignedConfirmationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lease $lease) {}

    public function handle(): void
    {
        $this->lease->loadMissing(['user', 'room']);

        $this->lease->user->notify(new LeaseSignedNotification($this->lease, 'applicant'));

        User::role(RoleName::Admin)->each(function (User $admin): void {
            $admin->notify(new LeaseSignedNotification($this->lease, 'admin'));
        });
    }
}
