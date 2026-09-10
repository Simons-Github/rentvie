<?php

namespace App\Actions\Application;

use App\Enums\ApplicationStatus;
use App\Exceptions\ApplicationNotReviewableException;
use App\Models\Application;
use App\Models\User;
use App\Notifications\ApplicationRejectedNotification;

class RejectApplicationAction
{
    public function handle(Application $application, User $reviewer, ?string $reason = null): Application
    {
        if (! $application->status->isOpen()) {
            throw new ApplicationNotReviewableException;
        }

        $application->update([
            'status' => ApplicationStatus::Rejected,
            'reviewed_at' => now(),
            'reviewed_by' => $reviewer->id,
            'rejection_reason' => $reason ?: 'The landlord declined this application.',
        ]);

        $application->user->notify((new ApplicationRejectedNotification($application))->afterCommit());

        return $application;
    }
}
