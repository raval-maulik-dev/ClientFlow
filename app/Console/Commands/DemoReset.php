<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Console\Command;

class DemoReset extends Command
{
    protected $signature = 'demo:reset {--force : Skip confirmation prompt}';

    protected $description = 'Reset the TechFlow Solutions demo account to its original state';

    public function handle(): int
    {
        if (! $this->option('force') && ! $this->confirm('This will delete and recreate all TechFlow Solutions demo data. Continue?')) {
            $this->info('Aborted.');

            return self::SUCCESS;
        }

        $this->info('Resetting demo account...');

        $tenant = Tenant::where('slug', 'techflow')->first();

        if ($tenant) {
            $purchaseIds = Purchase::where('tenant_id', $tenant->id)->pluck('id');
            PurchaseItem::whereIn('purchase_id', $purchaseIds)->delete();
            Purchase::where('tenant_id', $tenant->id)->delete();
            FollowUp::where('tenant_id', $tenant->id)->delete();
            Product::where('tenant_id', $tenant->id)->delete();
            Customer::where('tenant_id', $tenant->id)->delete();
            User::where('tenant_id', $tenant->id)->delete();
            Subscription::where('tenant_id', $tenant->id)->delete();
            $tenant->delete();
        }

        $this->call(DemoSeeder::class);

        $this->info('Demo account restored successfully.');

        return self::SUCCESS;
    }
}
