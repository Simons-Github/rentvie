<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Amenity;
use App\Models\User;

class AmenityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function view(User $user, Amenity $amenity): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function update(User $user, Amenity $amenity): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function delete(User $user, Amenity $amenity): bool
    {
        return $user->hasRole(RoleName::Admin);
    }
}
