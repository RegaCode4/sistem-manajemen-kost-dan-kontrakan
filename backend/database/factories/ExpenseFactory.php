<?php

namespace Database\Factories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition(): array
    {
        return [
            'room_id' => null,
            'category' => fake()->randomElement(['Listrik', 'Air', 'Kebersihan', 'Perbaikan', 'Internet', 'Gaji Staff']),
            'description' => fake()->sentence(),
            'amount' => fake()->numberBetween(50, 1500) * 1000,
            'spent_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
