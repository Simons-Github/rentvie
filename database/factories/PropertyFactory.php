<?php

namespace Database\Factories;

use App\Enums\ListingKind;
use App\Models\District;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->streetName().' House';

        return [
            'district_id' => District::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'kind' => fake()->randomElement(ListingKind::cases()),
            'street_address' => fake()->numberBetween(1, 80).' '.fake()->streetName(),
            'postal_code' => (string) fake()->numberBetween(1010, 1230),
            'latitude' => fake()->latitude(48.15, 48.28),
            'longitude' => fake()->longitude(16.28, 16.45),
            'registration_possible' => true,
            'community_note' => 'International housemates, shared kitchen, and occasional community dinners.',
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => true,
        ]);
    }
}
