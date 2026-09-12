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
            'stripe_checkout_session_id' => null,
            'deposit_amount' => null,
            'first_month_rent_amount' => null,
            'paid_at' => null,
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

    public function paymentPending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => LeaseStatus::PaymentPending,
            'contract_pdf_disk' => 'local',
            'contract_pdf_path' => 'leases/'.fake()->uuid().'/contract.pdf',
            'signed_at' => now(),
            'signature_ip' => '127.0.0.1',
            'signature_name' => 'Maya Applicant',
            'stripe_checkout_session_id' => 'cs_test_'.fake()->uuid(),
            'deposit_amount' => 80000,
            'first_month_rent_amount' => 85000,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => LeaseStatus::Active,
            'contract_pdf_disk' => 'local',
            'contract_pdf_path' => 'leases/'.fake()->uuid().'/contract.pdf',
            'signed_at' => now(),
            'signature_ip' => '127.0.0.1',
            'signature_name' => 'Maya Applicant',
            'stripe_checkout_session_id' => 'cs_test_'.fake()->uuid(),
            'deposit_amount' => 80000,
            'first_month_rent_amount' => 85000,
            'paid_at' => now(),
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
