<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomImage>
 */
class RoomImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'path' => null,
            'disk' => 'public',
            'external_url' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
            'sort_order' => 0,
            'is_cover' => true,
        ];
    }
}
