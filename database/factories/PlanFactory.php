<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->randomElement(['Starter', 'Growth', 'Pro', 'Enterprise']);

        return [
            'name' => $name,
            'slug' => str($name)->slug(),
            'description' => fake()->sentence(),
            'monthly_price' => fake()->randomElement([0, 9.99, 29.99, 99.99]),
            'yearly_price' => fake()->randomElement([0, 99.99, 299.99, 999.99]),
            'features' => [
                'reports' => true,
                'export'  => true,
            ],
            'max_users' => fake()->randomElement([1, 5, 20, 100]),
            'max_customers' => null,
            'trial_days' => 14,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    public function withCustomerLimit(int $limit): static
    {
        return $this->state(['max_customers' => $limit]);
    }

    public function withUserLimit(int $limit): static
    {
        return $this->state(['max_users' => $limit]);
    }

    public function withoutReports(): static
    {
        return $this->state(fn (array $attrs) => [
            'features' => array_merge($attrs['features'], ['reports' => false]),
        ]);
    }

    public function withoutCatalog(): static
    {
        return $this->state(fn (array $attrs) => [
            'features' => array_merge($attrs['features'], ['catalog' => false]),
        ]);
    }

    public function free(): static
    {
        return $this->state(['monthly_price' => 0, 'yearly_price' => 0]);
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
