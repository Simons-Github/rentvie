<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\ApplicationDocument;
use App\Models\User;

class ApplicationDocumentPolicy
{
    public function view(User $user, ApplicationDocument $applicationDocument): bool
    {
        $applicationDocument->loadMissing('application');

        return $user->hasRole(RoleName::Admin)
            || $applicationDocument->application->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Applicant);
    }

    public function delete(User $user, ApplicationDocument $applicationDocument): bool
    {
        return $user->hasRole(RoleName::Admin);
    }
}
