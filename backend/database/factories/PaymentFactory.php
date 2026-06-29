<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'amount' => fake()->numberBetween(800, 2500) * 1000,
            'paid_at' => fake()->dateTimeBetween('-5 months', 'now'),
            'method' => fake()->randomElement([
                Payment::METHOD_CASH,
                Payment::METHOD_TRANSFER,
                Payment::METHOD_EWALLET,
            ]),
            'proof' => null,
            'verified_by' => null,
        ];
    }
}
