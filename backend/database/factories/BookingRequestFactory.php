<?php

namespace Database\Factories;

use App\Models\BookingRequest;
use App\Models\RentalRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingRequest>
 */
class BookingRequestFactory extends Factory
{
    protected $model = BookingRequest::class;

    public function definition(): array
    {
        return [
            'room_id' => RentalRoom::factory(),
            'full_name' => fake()->name(),
            'phone' => '08'.fake()->numerify('##########'),
            'email' => fake()->safeEmail(),
            'message' => fake()->sentence(),
            'preferred_start' => fake()->dateTimeBetween('now', '+2 months'),
            'status' => BookingRequest::STATUS_NEW,
        ];
    }
}
