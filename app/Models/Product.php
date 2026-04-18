<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Traits\BelongsToTenant;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use BelongsToTenant, HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
        'sku',
        'description',
        'image_path',
        'price',
        'status',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price'      => 'decimal:2',
            'sort_order' => 'integer',
            'status'     => ProductStatus::class,
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', ProductStatus::Active);
    }

    public function isActive(): bool
    {
        return $this->status === ProductStatus::Active;
    }
}
