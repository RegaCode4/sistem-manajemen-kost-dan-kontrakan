<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\TenantContract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $period = fake()->dateTimeBetween('-6 months', 'now');
        $amount = fake()->numberBetween(800, 2500) * 1000;

        return [
            'contract_id' => TenantContract::factory(),
            'invoice_number' => 'INV-'.fake()->unique()->numerify('######'),
            'period_month' => $period->format('Y-m-01'),
            'amount' => $amount,
            'late_fee' => 0,
            'due_date' => $period->format('Y-m-05'),
            'status' => fake()->randomElement([
                Invoice::STATUS_UNPAID,
                Invoice::STATUS_PAID,
                Invoice::STATUS_PAID,
                Invoice::STATUS_OVERDUE,
            ]),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => ['status' => Invoice::STATUS_PAID]);
    }

    public function unpaid(): static
    {
        return $this->state(fn () => ['status' => Invoice::STATUS_UNPAID]);
    }
}
