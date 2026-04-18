<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::upsert([
            [
                'name'          => 'Starter',
                'slug'          => 'starter',
                'description'   => 'Perfect for small businesses just getting started.',
                'monthly_price' => 9.99,
                'yearly_price'  => 99.99,
                'features'      => json_encode(['reports' => false, 'export' => false]),
                'max_users'     => 2,
                'max_customers' => 10,
                'trial_days'    => 14,
                'is_active'     => true,
                'sort_order'    => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'name'          => 'Pro',
                'slug'          => 'pro',
                'description'   => 'For growing teams that need analytics and more customers.',
                'monthly_price' => 29.99,
                'yearly_price'  => 299.99,
                'features'      => json_encode(['reports' => true, 'export' => false]),
                'max_users'     => 5,
                'max_customers' => 100,
                'trial_days'    => 14,
                'is_active'     => true,
                'sort_order'    => 2,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'name'          => 'Enterprise',
                'slug'          => 'enterprise',
                'description'   => 'Unlimited access for large teams with the full feature set.',
                'monthly_price' => 99.99,
                'yearly_price'  => 999.99,
                'features'      => json_encode(['reports' => true, 'export' => true]),
                'max_users'     => null,
                'max_customers' => null,
                'trial_days'    => 14,
                'is_active'     => true,
                'sort_order'    => 3,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ], uniqueBy: ['slug'], update: [
            'name', 'description', 'monthly_price', 'yearly_price',
            'features', 'max_users', 'max_customers', 'trial_days', 'is_active', 'sort_order', 'updated_at',
        ]);
    }
}
