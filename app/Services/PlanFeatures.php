<?php

namespace App\Services;

use App\Models\Tenant;

class PlanFeatures
{
    public function __construct(private readonly Tenant $tenant) {}

    public static function for(Tenant $tenant): self
    {
        $tenant->loadMissing('activeSubscription.plan');

        return new self($tenant);
    }

    public function maxCustomers(): int
    {
        $value = $this->tenant->activeSubscription?->plan?->max_customers;

        return $value === null ? PHP_INT_MAX : (int) $value;
    }

    public function maxUsers(): int
    {
        $value = $this->tenant->activeSubscription?->plan?->max_users;

        return $value === null ? PHP_INT_MAX : (int) $value;
    }

    public function hasReports(): bool
    {
        return (bool) $this->feature('reports', true);
    }

    public function hasExport(): bool
    {
        return (bool) $this->feature('export', true);
    }

    public function hasCatalog(): bool
    {
        return (bool) $this->feature('catalog', true);
    }

    private function feature(string $key, mixed $default): mixed
    {
        $features = $this->tenant->activeSubscription?->plan?->features ?? [];

        return $features[$key] ?? $default;
    }
}
