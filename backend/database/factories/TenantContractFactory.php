<?php

namespace Database\Factories;

use App\Models\RentalRoom;
use App\Models\TenantContract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TenantContract>
 */
class TenantContractFactory extends Factory
{
    protected $model = TenantContract::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-10 months', '-1 month');
        $end = (clone $start)->modify('+12 months');
        $rent = fake()->numberBetween(800, 2500) * 1000;

        return [
            'room_id' => RentalRoom::factory(),
            'tenant_name' => fake()->name(),
            'id_number' => fake()->numerify('32##############'),
            'id_document' => null,
            'phone' => '08'.fake()->numerify('##########'),
            'emergency_contact' => '08'.fake()->numerify('##########'),
            'contract_start' => $start,
            'contract_end' => $end,
            'monthly_rent' => $rent,
            'deposit_paid' => $rent,
            'payment_status' => fake()->randomElement([
                TenantContract::PAYMENT_CURRENT,
                TenantContract::PAYMENT_CURRENT,
                TenantContract::PAYMENT_OVERDUE,
            ]),
            'status' => TenantContract::STATUS_ACTIVE,
            'is_blacklisted' => false,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function ending(): static
    {
        return $this->state(fn () => [
            'contract_start' => now()->subMonths(11),
            'contract_end' => now()->addDays(10),
        ]);
    }
}
