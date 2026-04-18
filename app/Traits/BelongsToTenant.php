<?php

namespace App\Traits;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $query): void {
            $tenantId = auth()->check()
                ? auth()->user()->tenant_id
                : Tenant::current()?->id;

            if ($tenantId !== null) {
                $query->where((new static)->getTable().'.tenant_id', $tenantId);
            }
        });

        static::creating(function ($model): void {
            if (empty($model->tenant_id)) {
                $tenantId = auth()->check()
                    ? auth()->user()->tenant_id
                    : Tenant::current()?->id;

                if ($tenantId !== null) {
                    $model->tenant_id = $tenantId;
                }
            }
        });
    }
}
