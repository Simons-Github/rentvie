<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\CommunityEvent;
use App\Models\User;

class CommunityEventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function view(User $user, CommunityEvent $communityEvent): bool
    {
        return $user->hasRole(RoleName::Admin) || $communityEvent->is_published;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function update(User $user, CommunityEvent $communityEvent): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function delete(User $user, CommunityEvent $communityEvent): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function rsvp(User $user, CommunityEvent $communityEvent): bool
    {
        if (! $user->isApplicant() || ! $communityEvent->is_published || ! $communityEvent->isUpcoming()) {
            return false;
        }

        if ($communityEvent->residents_only && ! $user->isResident()) {
            return false;
        }

        return true;
    }

    public function cancelRsvp(User $user, CommunityEvent $communityEvent): bool
    {
        return $communityEvent->hasRsvpFrom($user);
    }
}
