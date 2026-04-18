<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->company();

        return [
            'name' => $name,
            'slug' => str($name)->slug(),
            'domain' => null,
            'email' => fake()->companyEmail(),
            'status' => 'trialing',
            'trial_ends_at' => now()->addDays(14),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active', 'trial_ends_at' => null]);
    }

    public function suspended(): static
    {
        return $this->state(['status' => 'suspended']);
    }
}
