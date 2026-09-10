<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin) || $user->hasRole(RoleName::Applicant);
    }

    public function view(User $user, Application $application): bool
    {
        return $user->hasRole(RoleName::Admin) || $application->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Applicant);
    }

    public function update(User $user, Application $application): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function delete(User $user, Application $application): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function review(User $user, Application $application): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function withdraw(User $user, Application $application): bool
    {
        return $application->user_id === $user->id && $application->status->isOpen();
    }
}
