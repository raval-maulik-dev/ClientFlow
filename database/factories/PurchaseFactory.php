<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Purchase>
 */
class PurchaseFactory extends Factory
{
    public function definition(): array
    {
        $tenant = Tenant::factory();

        return [
            'tenant_id' => $tenant,
            'customer_id' => Customer::factory()->state(fn (array $attrs) => ['tenant_id' => $attrs['tenant_id']]),
            'purchased_at' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'status' => fake()->randomElement(['pending', 'completed', 'refunded']),
            'total_amount' => fake()->randomFloat(2, 10, 500),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function completed(): static
    {
        return $this->state(['status' => 'completed']);
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }

    public function refunded(): static
    {
        return $this->state(['status' => 'refunded']);
    }
}
