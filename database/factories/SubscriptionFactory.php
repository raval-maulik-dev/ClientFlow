<?php

namespace Database\Factories;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'plan_id' => Plan::factory(),
            'status' => SubscriptionStatus::Trialing,
            'billing_cycle' => BillingCycle::Monthly,
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
            'trial_ends_at' => now()->addDays(14),
            'canceled_at' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => SubscriptionStatus::Active, 'trial_ends_at' => null]);
    }

    public function canceled(): static
    {
        return $this->state(['status' => SubscriptionStatus::Canceled, 'canceled_at' => now()]);
    }

    public function yearly(): static
    {
        return $this->state(['billing_cycle' => BillingCycle::Yearly, 'ends_at' => now()->addYear()]);
    }
}
