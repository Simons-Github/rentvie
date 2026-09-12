<?php

namespace App\Actions\FollowUp;

use App\Models\Application;
use App\Models\Lease;
use App\Notifications\ApplicationReviewReminderNotification;
use App\Notifications\LeaseSignatureReminderNotification;
use Illuminate\Support\Facades\DB;

class SendFollowUpRemindersAction
{
    /**
     * @return array{applications: int, leases: int}
     */
    public function handle(): array
    {
        return [
            'applications' => $this->remindStaleApplications(),
            'leases' => $this->remindUnsignedLeases(),
        ];
    }

    private function remindStaleApplications(): int
    {
        $sent = 0;
        $hours = (int) config('follow_ups.application_hours');

        Application::query()
            ->dueForReviewReminder($hours)
            ->with(['user', 'room'])
            ->lazyById(100)
            ->each(function (Application $application) use (&$sent): void {
                if ($this->remindApplication($application)) {
                    $sent++;
                }
            });

        return $sent;
    }

    private function remindUnsignedLeases(): int
    {
        $sent = 0;
        $hours = (int) config('follow_ups.lease_hours');

        Lease::query()
            ->dueForSignatureReminder($hours)
            ->with(['user', 'room'])
            ->lazyById(100)
            ->each(function (Lease $lease) use (&$sent): void {
                if ($this->remindLease($lease)) {
                    $sent++;
                }
            });

        return $sent;
    }

    private function remindApplication(Application $application): bool
    {
        $locked = DB::transaction(function () use ($application): ?Application {
            $locked = Application::query()
                ->whereKey($application->id)
                ->lockForUpdate()
                ->first();

            if ($locked === null || ! $locked->status->isOpen() || $locked->review_reminder_sent_at !== null) {
                return null;
            }

            $locked->update(['review_reminder_sent_at' => now()]);

            return $locked;
        });

        if ($locked === null) {
            return false;
        }

        $locked->loadMissing(['user', 'room']);
        $locked->user->notify((new ApplicationReviewReminderNotification($locked))->afterCommit());

        return true;
    }

    private function remindLease(Lease $lease): bool
    {
        $locked = DB::transaction(function () use ($lease): ?Lease {
            $locked = Lease::query()
                ->whereKey($lease->id)
                ->lockForUpdate()
                ->first();

            if ($locked === null || ! $locked->isAwaitingSignature() || $locked->signature_reminder_sent_at !== null) {
                return null;
            }

            $locked->update(['signature_reminder_sent_at' => now()]);

            return $locked;
        });

        if ($locked === null) {
            return false;
        }

        $locked->loadMissing(['user', 'room']);
        $locked->user->notify((new LeaseSignatureReminderNotification($locked))->afterCommit());

        return true;
    }
}
