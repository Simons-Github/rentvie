<?php

namespace App\Actions\Application;

use App\Enums\ApplicationStatus;
use App\Exceptions\ApplicationNotReviewableException;
use App\Models\Application;

class WithdrawApplicationAction
{
    public function handle(Application $application): Application
    {
        if (! $application->status->isOpen()) {
            throw new ApplicationNotReviewableException;
        }

        $application->update([
            'status' => ApplicationStatus::Withdrawn,
        ]);

        return $application;
    }
}
