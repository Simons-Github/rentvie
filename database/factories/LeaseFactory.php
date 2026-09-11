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
            'status' => LeaseStatus::Draft,
            'contract_pdf_disk' => null,
            'contract_pdf_path' => null,
            'signed_at' => null,
            'signature_ip' => null,
            'signature_name' => null,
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

    public function sent(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => LeaseStatus::Sent,
            'contract_pdf_disk' => 'local',
            'contract_pdf_path' => 'leases/'.fake()->uuid().'/contract.pdf',
        ]);
    }

    public function signed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => LeaseStatus::Signed,
            'contract_pdf_disk' => 'local',
            'contract_pdf_path' => 'leases/'.fake()->uuid().'/contract.pdf',
            'signed_at' => now(),
            'signature_ip' => '127.0.0.1',
            'signature_name' => 'Maya Applicant',
        ]);
    }

    public function ended(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => LeaseStatus::Ended,
        ]);
    }

    public function void(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => LeaseStatus::Void,
        ]);
    }
}
