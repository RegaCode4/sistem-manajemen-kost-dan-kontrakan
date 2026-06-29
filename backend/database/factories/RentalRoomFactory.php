<?php

namespace Database\Factories;

use App\Models\RentalRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RentalRoom>
 */
class RentalRoomFactory extends Factory
{
    protected $model = RentalRoom::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['Standard', 'AC', 'En-Suite']);

        $price = match ($type) {
            'Standard' => fake()->numberBetween(800, 1200) * 1000,
            'AC' => fake()->numberBetween(1300, 1800) * 1000,
            default => fake()->numberBetween(1900, 2800) * 1000,
        };

        return [
            'room_code' => strtoupper(fake()->unique()->bothify('K-##?')),
            'type' => $type,
            'floor' => fake()->numberBetween(1, 3),
            'monthly_price' => $price,
            'facilities' => fake()->randomElement([
                'Kasur, Lemari, Meja belajar',
                'Kasur, Lemari, AC, WiFi',
                'Kasur, Lemari, Kamar mandi dalam, AC, WiFi',
            ]),
            'max_occupants' => fake()->numberBetween(1, 2),
            'area_m2' => fake()->randomElement([9, 12, 16, 20, 24]),
            'photo' => null,
            'status' => fake()->randomElement([
                RentalRoom::STATUS_AVAILABLE,
                RentalRoom::STATUS_AVAILABLE,
                RentalRoom::STATUS_OCCUPIED,
                RentalRoom::STATUS_MAINTENANCE,
            ]),
            'is_featured' => fake()->boolean(25),
        ];
    }

    public function available(): static
    {
        return $this->state(fn () => ['status' => RentalRoom::STATUS_AVAILABLE]);
    }

    public function occupied(): static
    {
        return $this->state(fn () => ['status' => RentalRoom::STATUS_OCCUPIED]);
    }
}
