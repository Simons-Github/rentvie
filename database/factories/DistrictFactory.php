<?php

namespace Database\Factories;

use App\Models\District;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<District>
 */
class DistrictFactory extends Factory
{
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 23);
        $name = fake()->unique()->city();

        return [
            'number' => $number,
            'name' => $name,
            'slug' => Str::slug($number.'-'.$name),
        ];
    }
}
