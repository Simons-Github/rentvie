<?php

namespace Database\Factories;

use App\Enums\LeaseStatus;
use App\Models\Application;
use App\Models\Lease;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lease>
 */
class LeaseFactory extends Factory
{
    public function definition(): array
    {
        $startsOn = now()->addWeeks(2)->toDateString();

        return [
            'application_id' => Application::factory()->accepted(),
            'room_id' => Room::factory()->published(),
            'user_id' => User::factory()->applicant(),
            'starts_on' => $startsOn,
            'ends_on' => now()->addWeeks(2)->addMonths(6)->subDay()->toDateString(),
            'monthly_rent_cents' => 85000,
            'deposit_cents' => 80000,
            'status' => LeaseStatus::PendingSignature,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Lease $lease): void {
            $lease->room_id = $lease->application->room_id;
            $lease->user_id = $lease->application->user_id;
            $lease->monthly_rent_cents = $lease->application->room->monthly_rent_cents;
            $lease->deposit_cents = $lease->application->room->deposit_cents;
        });
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => LeaseStatus::Active,
        ]);
    }

    public function ended(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => LeaseStatus::Ended,
        ]);
    }
}
