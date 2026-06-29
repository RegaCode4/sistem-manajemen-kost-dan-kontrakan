<?php

namespace Database\Factories;

use App\Models\TenantContract;
use App\Models\TenantRating;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TenantRating>
 */
class TenantRatingFactory extends Factory
{
    protected $model = TenantRating::class;

    public function definition(): array
    {
        return [
            'contract_id' => TenantContract::factory(),
            'payment_score' => fake()->numberBetween(1, 5),
            'cleanliness_score' => fake()->numberBetween(1, 5),
            'behavior_score' => fake()->numberBetween(1, 5),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
