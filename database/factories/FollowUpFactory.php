<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FollowUp>
 */
class FollowUpFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'customer_id' => Customer::factory()->state(fn (array $attrs) => ['tenant_id' => $attrs['tenant_id']]),
            'user_id' => null,
            'type' => fake()->randomElement(['call', 'email', 'whatsapp', 'meeting', 'other']),
            'due_at' => fake()->dateTimeBetween('now', '+30 days'),
            'notes' => fake()->optional()->sentence(),
            'status' => 'pending',
            'completed_at' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending', 'completed_at' => null]);
    }

    public function completed(): static
    {
        return $this->state(['status' => 'completed', 'completed_at' => now()]);
    }

    public function skipped(): static
    {
        return $this->state(['status' => 'skipped', 'completed_at' => null]);
    }

    public function overdue(): static
    {
        return $this->state(['status' => 'pending', 'due_at' => fake()->dateTimeBetween('-30 days', '-1 day')]);
    }

    public function dueToday(): static
    {
        return $this->state(['due_at' => now()->setTime(10, 0)]);
    }
}
