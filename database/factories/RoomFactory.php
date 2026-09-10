<?php

namespace Database\Factories;

use App\Enums\ListingKind;
use App\Enums\RoomType;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement(['Sunny room', 'Quiet courtyard room', 'Altbau room', 'Studio with kitchenette']).' '.fake()->unique()->numerify('##');

        return [
            'property_id' => Property::factory()->published(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'type' => RoomType::Single,
            'monthly_rent_cents' => fake()->numberBetween(65000, 110000),
            'deposit_cents' => 80000,
            'size_sqm' => fake()->numberBetween(12, 28),
            'available_from' => now()->toDateString(),
            'description' => fake()->paragraphs(3, true),
            'video_tour_url' => null,
            'is_published' => true,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => true,
        ])->for(Property::factory()->published());
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }

    public function double(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => RoomType::Double,
            'monthly_rent_cents' => fake()->numberBetween(95000, 140000),
            'size_sqm' => fake()->numberBetween(18, 32),
        ]);
    }

    public function studio(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => RoomType::Studio,
            'monthly_rent_cents' => fake()->numberBetween(110000, 160000),
            'size_sqm' => fake()->numberBetween(28, 45),
        ])->for(Property::factory()->published()->state([
            'kind' => ListingKind::Apartment,
        ]));
    }
}
