<?php

namespace App\Actions\Community;

use App\Exceptions\EventNotRsvpableException;
use App\Models\CommunityEvent;
use App\Models\User;

class CancelCommunityEventRsvpAction
{
    public function handle(CommunityEvent $event, User $user): void
    {
        $deleted = $event->rsvps()->where('user_id', $user->id)->delete();

        if ($deleted === 0) {
            throw new EventNotRsvpableException;
        }
    }
}
