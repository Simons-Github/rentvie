<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\District;
use App\Models\User;

class DistrictPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function view(User $user, District $district): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function update(User $user, District $district): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function delete(User $user, District $district): bool
    {
        return $user->hasRole(RoleName::Admin);
    }
}
