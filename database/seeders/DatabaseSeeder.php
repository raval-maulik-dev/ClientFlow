<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(PlanSeeder::class);

        $starter    = Plan::where('slug', 'starter')->first();
        $pro        = Plan::where('slug', 'pro')->first();
        $enterprise = Plan::where('slug', 'enterprise')->first();

        /*
        |--------------------------------------------------------------------------
        | Test accounts — one per plan
        |
        | Starter    → starter@example.com    / password
        | Pro        → pro@example.com        / password
        | Enterprise → enterprise@example.com / password
        |--------------------------------------------------------------------------
        */

        $accounts = [
            [
                'plan'    => $starter,
                'tenant'  => [
                    'name'             => 'Acme Starter Co',
                    'slug'             => 'acme-starter',
                    'email'            => 'starter@example.com',
                    'business_type'    => 'Retail',
                    'business_phone'   => '+1 555 001 0001',
                    'business_address' => '1 Starter St, Springfield',
                ],
                'user' => [
                    'name'  => 'Starter Owner',
                    'email' => 'starter@example.com',
                ],
                'customers' => 8,  // near the 10-customer limit
                'subscription_status' => 'active',
            ],
            [
                'plan'    => $pro,
                'tenant'  => [
                    'name'             => 'Globex Pro Ltd',
                    'slug'             => 'globex-pro',
                    'email'            => 'pro@example.com',
                    'business_type'    => 'Technology',
                    'business_phone'   => '+1 555 002 0002',
                    'business_address' => '2 Pro Ave, Shelbyville',
                ],
                'user' => [
                    'name'  => 'Pro Owner',
                    'email' => 'pro@example.com',
                ],
                'customers' => 20,
                'subscription_status' => 'active',
            ],
            [
                'plan'    => $enterprise,
                'tenant'  => [
                    'name'             => 'Wayne Enterprises',
                    'slug'             => 'wayne-enterprises',
                    'email'            => 'enterprise@example.com',
                    'business_type'    => 'Conglomerate',
                    'business_phone'   => '+1 555 003 0003',
                    'business_address' => '3 Enterprise Blvd, Gotham',
                ],
                'user' => [
                    'name'  => 'Enterprise Owner',
                    'email' => 'enterprise@example.com',
                ],
                'customers' => 30,
                'subscription_status' => 'active',
            ],
        ];

        foreach ($accounts as $account) {
            $tenant = Tenant::create(array_merge($account['tenant'], [
                'status'        => 'active',
                'trial_ends_at' => null,
            ]));

            Subscription::create([
                'tenant_id'     => $tenant->id,
                'plan_id'       => $account['plan']->id,
                'status'        => $account['subscription_status'],
                'billing_cycle' => 'monthly',
                'starts_at'     => now(),
                'ends_at'       => now()->addMonth(),
                'trial_ends_at' => null,
                'canceled_at'   => null,
            ]);

            User::create([
                'name'              => $account['user']['name'],
                'email'             => $account['user']['email'],
                'password'          => Hash::make('password'),
                'tenant_id'         => $tenant->id,
                'role'              => Role::Owner,
                'email_verified_at' => now(),
            ]);

            Customer::factory()
                ->count($account['customers'])
                ->create(['tenant_id' => $tenant->id]);
        }

        $this->command->info('');
        $this->command->info('  Test accounts created:');
        $this->command->info('  ┌─────────────────────────────────────┬──────────────┬──────────────┐');
        $this->command->info('  │ Plan                                │ Email        │ Password     │');
        $this->command->info('  ├─────────────────────────────────────┼──────────────┼──────────────┤');
        $this->command->info('  │ Starter  (10 customers, no reports) │ starter@...  │ password     │');
        $this->command->info('  │ Pro      (100 customers, reports)   │ pro@...      │ password     │');
        $this->command->info('  │ Enterprise (unlimited, all features)│ enterprise@..│ password     │');
        $this->command->info('  └─────────────────────────────────────┴──────────────┴──────────────┘');
        $this->command->info('');
    }
}
