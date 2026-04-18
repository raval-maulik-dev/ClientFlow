<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $pro = Plan::where('slug', 'pro')->first();

        $tenant = Tenant::create([
            'name' => 'TechFlow Solutions',
            'slug' => 'techflow',
            'email' => 'demo@clientflow.test',
            'status' => 'active',
            'business_type' => 'Technology',
            'business_phone' => '+1 415 555 2000',
            'business_address' => '42 Innovation Drive, San Francisco, CA 94105',
            'catalog_show_prices' => true,
            'trial_ends_at' => null,
        ]);

        Subscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $pro->id,
            'status' => 'active',
            'billing_cycle' => 'monthly',
            'starts_at' => now()->subMonths(12),
            'ends_at' => now()->addMonth(),
            'trial_ends_at' => null,
            'canceled_at' => null,
        ]);

        $owner = User::create([
            'name' => 'Alex Morgan',
            'email' => 'demo@clientflow.test',
            'password' => Hash::make('demo'),
            'tenant_id' => $tenant->id,
            'role' => Role::Owner,
            'email_verified_at' => now(),
        ]);

        $jordan = User::create([
            'name' => 'Jordan Lee',
            'email' => 'jordan@techflow.test',
            'password' => Hash::make('password'),
            'tenant_id' => $tenant->id,
            'role' => Role::Member,
            'email_verified_at' => now(),
        ]);

        $sam = User::create([
            'name' => 'Sam Rivera',
            'email' => 'sam@techflow.test',
            'password' => Hash::make('password'),
            'tenant_id' => $tenant->id,
            'role' => Role::Member,
            'email_verified_at' => now(),
        ]);

        $products = $this->createProducts($tenant->id);
        $vipCustomers = $this->createVipCustomers($tenant->id);

        Customer::factory()->count(35)->create(['tenant_id' => $tenant->id]);

        $allCustomers = Customer::where('tenant_id', $tenant->id)->get();

        $this->createPurchases($tenant->id, $vipCustomers, $allCustomers, $products);
        $this->createFollowUps($tenant->id, $allCustomers, $owner, $jordan, $sam);

        $this->command?->info('');
        $this->command?->info('  Demo account created:');
        $this->command?->info('  ┌──────────────────────────────────────┬──────────────────────────┬──────────┐');
        $this->command?->info('  │ Account                              │ Email                    │ Password │');
        $this->command?->info('  ├──────────────────────────────────────┼──────────────────────────┼──────────┤');
        $this->command?->info('  │ TechFlow Solutions (Pro)             │ demo@clientflow.test     │ demo     │');
        $this->command?->info('  └──────────────────────────────────────┴──────────────────────────┴──────────┘');
        $this->command?->info('  Catalog: /catalog/techflow');
        $this->command?->info('');
    }

    private function createProducts(int $tenantId): Collection
    {
        $definitions = [
            // Active (10)
            ['name' => 'CRM Pro Suite',           'sku' => 'CRM-001', 'price' => 299.00, 'status' => 'active',   'sort_order' => 1,  'description' => 'Full-featured CRM platform for growing sales teams. Manage pipelines, contacts, and deals in one place.'],
            ['name' => 'Analytics Dashboard',      'sku' => 'ANL-002', 'price' => 149.00, 'status' => 'active',   'sort_order' => 2,  'description' => 'Real-time business intelligence and reporting for data-driven decisions.'],
            ['name' => 'Email Marketing Hub',      'sku' => 'EMK-003', 'price' => 99.00, 'status' => 'active',   'sort_order' => 3,  'description' => 'Automate campaigns, track opens, and grow your subscriber list with ease.'],
            ['name' => 'Project Management Tool',  'sku' => 'PMT-004', 'price' => 79.00, 'status' => 'active',   'sort_order' => 4,  'description' => 'Kanban boards, milestones, and team collaboration for efficient delivery.'],
            ['name' => 'Customer Support Portal',  'sku' => 'CSP-005', 'price' => 199.00, 'status' => 'active',   'sort_order' => 5,  'description' => 'Helpdesk ticketing, live chat, and knowledge base for exceptional support.'],
            ['name' => 'Sales Pipeline Manager',   'sku' => 'SPM-006', 'price' => 249.00, 'status' => 'active',   'sort_order' => 6,  'description' => 'Visual pipeline management with forecasting and deal-stage automation.'],
            ['name' => 'API Integration Service',  'sku' => 'API-007', 'price' => 399.00, 'status' => 'active',   'sort_order' => 7,  'description' => 'Connect your existing tools with 200+ pre-built integrations and webhooks.'],
            ['name' => 'Data Backup Solution',     'sku' => 'DBS-008', 'price' => 49.00, 'status' => 'active',   'sort_order' => 8,  'description' => 'Automated daily backups with one-click restore and 99.9% uptime guarantee.'],
            ['name' => 'Team Collaboration Suite', 'sku' => 'TCS-009', 'price' => 159.00, 'status' => 'active',   'sort_order' => 9,  'description' => 'Shared workspaces, document co-editing, and team channels in one hub.'],
            ['name' => 'Security Audit Package',   'sku' => 'SEC-010', 'price' => 499.00, 'status' => 'active',   'sort_order' => 10, 'description' => 'Comprehensive penetration testing, vulnerability assessment, and compliance report.'],
            // Draft (3)
            ['name' => 'AI Chatbot Assistant',     'sku' => 'AIC-011', 'price' => 599.00, 'status' => 'draft',    'sort_order' => 11, 'description' => 'GPT-powered chatbot for automated lead qualification and customer support.'],
            ['name' => 'Mobile CRM App',           'sku' => 'MOB-012', 'price' => 129.00, 'status' => 'draft',    'sort_order' => 12, 'description' => 'Native iOS and Android app for managing your CRM on the go.'],
            ['name' => 'Advanced Reporting Add-on', 'sku' => 'ARP-013', 'price' => 89.00, 'status' => 'draft',    'sort_order' => 13, 'description' => 'Custom report builder, scheduled exports, and white-label PDF reports.'],
            // Inactive (2)
            ['name' => 'Legacy Support Package',   'sku' => 'LSP-014', 'price' => 199.00, 'status' => 'inactive', 'sort_order' => 14, 'description' => null],
            ['name' => 'Basic Starter Kit',        'sku' => 'BSK-015', 'price' => 29.00, 'status' => 'inactive', 'sort_order' => 15, 'description' => null],
        ];

        $created = collect();

        foreach ($definitions as $data) {
            $created->push(Product::create([
                'tenant_id' => $tenantId,
                'name' => $data['name'],
                'slug' => str($data['name'])->slug(),
                'sku' => $data['sku'],
                'price' => $data['price'],
                'status' => $data['status'],
                'sort_order' => $data['sort_order'],
                'description' => $data['description'],
                'image_path' => null,
            ]));
        }

        return $created;
    }

    /** @return array<int, Customer> */
    private function createVipCustomers(int $tenantId): array
    {
        $vips = [
            [
                'name' => 'Sarah Chen',
                'email' => 'sarah.chen@novatech.io',
                'phone' => '+1 415 555 0101',
                'notes' => 'VP of Operations at NovaTech. Interested in scaling their CRM setup. Renews annually. Key decision-maker.',
            ],
            [
                'name' => 'Marcus Williams',
                'email' => 'marcus@greenwavedigital.com',
                'phone' => '+1 628 555 0202',
                'notes' => 'CEO of GreenWave Digital. Long-term client — referred 3 companies to us. Prefers WhatsApp for quick updates.',
            ],
            [
                'name' => 'Emily Rodriguez',
                'email' => 'emily.r@pinnaclechorptech.com',
                'phone' => '+1 510 555 0303',
                'notes' => 'IT Director at Pinnacle Corp. Evaluating API Integration add-on. Follow up after their Q2 budget review.',
            ],
            [
                'name' => 'David Park',
                'email' => 'david.park@swiftstartinc.com',
                'phone' => '+1 650 555 0404',
                'notes' => 'CTO at SwiftStart Inc. Early adopter — keen on AI Chatbot when it launches. High-value upsell opportunity.',
            ],
            [
                'name' => 'Lisa Thompson',
                'email' => 'lisa@bluehorizonagency.com',
                'phone' => '+1 415 555 0505',
                'notes' => 'Managing Director at BlueHorizon Agency. Manages 8 sub-accounts. Needs enterprise pricing discussion.',
            ],
        ];

        return array_map(
            fn (array $data) => Customer::create(array_merge($data, ['tenant_id' => $tenantId])),
            $vips,
        );
    }

    /**
     * @param  array<int, Customer>  $vipCustomers
     */
    private function createPurchases(int $tenantId, array $vipCustomers, Collection $allCustomers, Collection $products): void
    {
        $activeProducts = $products->where('status', 'active')->values();

        // VIP customers: 8–12 purchases each, spread randomly over 12 months
        foreach ($vipCustomers as $index => $customer) {
            $count = 8 + $index;
            for ($i = 0; $i < $count; $i++) {
                $this->createPurchaseWithItems($tenantId, $customer->id, fake()->numberBetween(1, 12), $activeProducts);
            }
        }

        // Remaining purchases distributed with an increasing monthly trend
        $vipIds = collect($vipCustomers)->pluck('id')->toArray();
        $factoryCustomers = $allCustomers->filter(fn (Customer $c) => ! in_array($c->id, $vipIds))->values();

        // monthsAgo => purchase count (older = fewer, recent = more)
        $monthlyDistribution = [12 => 3, 11 => 4, 10 => 4, 9 => 5, 8 => 5, 7 => 6, 6 => 6, 5 => 7, 4 => 7, 3 => 8, 2 => 8, 1 => 9];

        foreach ($monthlyDistribution as $monthsAgo => $count) {
            for ($i = 0; $i < $count; $i++) {
                $this->createPurchaseWithItems($tenantId, $factoryCustomers->random()->id, $monthsAgo, $activeProducts);
            }
        }
    }

    private function createPurchaseWithItems(int $tenantId, int $customerId, int $monthsAgo, Collection $activeProducts): void
    {
        $status = match (true) {
            $monthsAgo >= 4 => fake()->randomElement(['completed', 'completed', 'completed', 'refunded']),
            $monthsAgo <= 2 => fake()->randomElement(['completed', 'completed', 'pending']),
            default => fake()->randomElement(['completed', 'completed', 'completed', 'pending']),
        };

        $purchasedAt = now()->subMonths($monthsAgo)->addDays(fake()->numberBetween(0, 27));

        $purchase = Purchase::create([
            'tenant_id' => $tenantId,
            'customer_id' => $customerId,
            'purchased_at' => $purchasedAt->format('Y-m-d'),
            'status' => $status,
            'total_amount' => 0,
            'notes' => fake()->optional(0.3)->sentence(),
        ]);

        $total = 0;

        foreach ($activeProducts->random(fake()->numberBetween(1, 3)) as $product) {
            $qty = fake()->numberBetween(1, 3);
            $subtotal = round($qty * $product->price, 2);
            $total += $subtotal;

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'unit_price' => $product->price,
                'subtotal' => $subtotal,
            ]);
        }

        $purchase->update(['total_amount' => $total]);
    }

    private function createFollowUps(int $tenantId, Collection $allCustomers, User $owner, User $jordan, User $sam): void
    {
        $userIds = [$owner->id, $jordan->id, $sam->id];

        // 5 overdue — drives urgency on the dashboard
        for ($i = 0; $i < 5; $i++) {
            FollowUp::factory()->overdue()->create([
                'tenant_id' => $tenantId,
                'customer_id' => $allCustomers->random()->id,
                'user_id' => fake()->randomElement($userIds),
            ]);
        }

        // 3 due today — immediate action items
        for ($i = 0; $i < 3; $i++) {
            FollowUp::factory()->dueToday()->create([
                'tenant_id' => $tenantId,
                'customer_id' => $allCustomers->random()->id,
                'user_id' => fake()->randomElement($userIds),
            ]);
        }

        // 15 upcoming in the next 14 days — active pipeline
        for ($i = 0; $i < 15; $i++) {
            FollowUp::factory()->pending()->create([
                'tenant_id' => $tenantId,
                'customer_id' => $allCustomers->random()->id,
                'user_id' => fake()->randomElement($userIds),
                'due_at' => now()->addDays(fake()->numberBetween(1, 14)),
            ]);
        }

        // 12 completed — shows the team has been active
        for ($i = 0; $i < 12; $i++) {
            FollowUp::factory()->completed()->create([
                'tenant_id' => $tenantId,
                'customer_id' => $allCustomers->random()->id,
                'user_id' => fake()->randomElement($userIds),
            ]);
        }
    }
}
