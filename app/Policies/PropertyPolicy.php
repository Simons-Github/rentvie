<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Property $property): bool
    {
        if ($property->is_published) {
            return true;
        }

        return $user?->hasRole(RoleName::Admin) ?? false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function update(User $user, Property $property): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->hasRole(RoleName::Admin);
    }
}
