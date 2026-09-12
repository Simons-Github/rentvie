<?php

namespace App\Actions\Community;

use App\Exceptions\EventFullException;
use App\Exceptions\EventNotRsvpableException;
use App\Models\CommunityEvent;
use App\Models\CommunityEventRsvp;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RsvpToCommunityEventAction
{
    public function handle(CommunityEvent $event, User $user): CommunityEventRsvp
    {
        return DB::transaction(function () use ($event, $user): CommunityEventRsvp {
            $locked = CommunityEvent::query()
                ->whereKey($event->id)
                ->lockForUpdate()
                ->first();

            if ($locked === null || ! $locked->is_published || ! $locked->isUpcoming()) {
                throw new EventNotRsvpableException;
            }

            if ($locked->residents_only && ! $user->isResident()) {
                throw new EventNotRsvpableException;
            }

            if ($locked->capacity !== null && $locked->rsvps()->count() >= $locked->capacity) {
                throw new EventFullException;
            }

            return CommunityEventRsvp::query()->firstOrCreate([
                'community_event_id' => $locked->id,
                'user_id' => $user->id,
            ]);
        });
    }
}
