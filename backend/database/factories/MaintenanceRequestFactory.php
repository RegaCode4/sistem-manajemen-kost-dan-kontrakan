<?php

namespace Database\Factories;

use App\Models\MaintenanceRequest;
use App\Models\RentalRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceRequest>
 */
class MaintenanceRequestFactory extends Factory
{
    protected $model = MaintenanceRequest::class;

    public function definition(): array
    {
        return [
            'room_id' => RentalRoom::factory(),
            'title' => fake()->randomElement(['AC bocor', 'Keran rusak', 'Lampu mati', 'Pintu macet', 'Cat mengelupas']),
            'description' => fake()->sentence(),
            'status' => fake()->randomElement([
                MaintenanceRequest::STATUS_OPEN,
                MaintenanceRequest::STATUS_IN_PROGRESS,
                MaintenanceRequest::STATUS_DONE,
            ]),
            'cost' => fake()->numberBetween(0, 500) * 1000,
            'reported_at' => fake()->dateTimeBetween('-3 months', 'now'),
            'resolved_at' => null,
        ];
    }
}
