<?php

namespace Database\Factories;

use App\Enums\CommunityEventKind;
use App\Models\CommunityEvent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CommunityEvent>
 */
class CommunityEventFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Friday beer evening',
            'Courtyard barbecue',
            'Kitchen poker night',
            'Sunday brunch',
        ]).' '.fake()->unique()->numerify('##');

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'kind' => CommunityEventKind::Beer,
            'description' => 'A house event for international residents in Vienna. Demo copy only.',
            'location' => 'Shared kitchen, 7th district',
            'starts_at' => now()->addWeek(),
            'capacity' => 12,
            'residents_only' => false,
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes): array => [
            'starts_at' => now()->subWeek(),
        ]);
    }

    public function residentsOnly(): static
    {
        return $this->state(fn (array $attributes): array => [
            'residents_only' => true,
        ]);
    }

    public function unlimited(): static
    {
        return $this->state(fn (array $attributes): array => [
            'capacity' => null,
        ]);
    }
}
