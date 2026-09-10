<?php

namespace Database\Factories;

use App\Models\Amenity;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Amenity>
 */
class AmenityFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Wi-Fi',
            'Heating',
            'Washing machine',
            'Dishwasher',
            'Desk',
            'Wardrobe',
            'Balcony',
            'Bike storage',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'icon' => null,
        ];
    }
}
