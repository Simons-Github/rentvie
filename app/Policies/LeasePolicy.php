<?php

namespace App\Policies;

use App\Enums\LeaseStatus;
use App\Enums\RoleName;
use App\Models\Lease;
use App\Models\User;

class LeasePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin) || $user->hasRole(RoleName::Applicant);
    }

    public function view(User $user, Lease $lease): bool
    {
        return $user->hasRole(RoleName::Admin) || $lease->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function update(User $user, Lease $lease): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function delete(User $user, Lease $lease): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function sign(User $user, Lease $lease): bool
    {
        return $user->hasRole(RoleName::Applicant)
            && $lease->user_id === $user->id
            && $lease->status === LeaseStatus::Sent;
    }

    public function checkout(User $user, Lease $lease): bool
    {
        return $user->hasRole(RoleName::Applicant)
            && $lease->user_id === $user->id
            && $lease->canStartCheckout();
    }
}
