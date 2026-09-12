<?php

namespace Database\Factories;

use App\Models\CommunityEvent;
use App\Models\CommunityEventRsvp;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommunityEventRsvp>
 */
class CommunityEventRsvpFactory extends Factory
{
    public function definition(): array
    {
        return [
            'community_event_id' => CommunityEvent::factory(),
            'user_id' => User::factory()->applicant(),
        ];
    }
}
