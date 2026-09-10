<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Room;
use App\Models\User;

class RoomPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Room $room): bool
    {
        if ($room->is_published && $room->property?->is_published) {
            return true;
        }

        return $user?->hasRole(RoleName::Admin) ?? false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function update(User $user, Room $room): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function delete(User $user, Room $room): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function restore(User $user, Room $room): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function forceDelete(User $user, Room $room): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function apply(User $user, Room $room): bool
    {
        return $user->hasRole(RoleName::Applicant);
    }
}
