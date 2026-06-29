<?php

namespace Database\Factories;

use App\Models\RentalRoom;
use App\Models\RoomPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomPhoto>
 */
class RoomPhotoFactory extends Factory
{
    protected $model = RoomPhoto::class;

    public function definition(): array
    {
        return [
            'room_id' => RentalRoom::factory(),
            'path' => 'rooms/sample-'.fake()->numberBetween(1, 5).'.jpg',
            'is_primary' => false,
        ];
    }

    public function primary(): static
    {
        return $this->state(fn () => ['is_primary' => true]);
    }
}
