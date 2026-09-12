<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->applicant(),
            'room_id' => Room::factory()->published(),
            'desired_move_in' => now()->addWeeks(2)->toDateString(),
            'desired_duration_months' => 6,
            'motivation' => fake()->paragraph(),
            'status' => ApplicationStatus::Submitted,
            'reviewed_at' => null,
            'reviewed_by' => null,
            'rejection_reason' => null,
        ];
    }

    public function underReview(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ApplicationStatus::UnderReview,
        ]);
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ApplicationStatus::Accepted,
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ApplicationStatus::Rejected,
            'reviewed_at' => now(),
            'rejection_reason' => 'Another applicant was selected.',
        ]);
    }

    public function withdrawn(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ApplicationStatus::Withdrawn,
        ]);
    }
}
