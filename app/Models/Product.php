<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'name',
    'category_id',
    'unit',
    'ownership_type',
    'consignor_id',
    'purchase_price',
    'moving_average_cost',
    'consignment_price',
    'selling_price',
    'stock',
    'min_stock',
    'is_active',
])]
class Product extends Model
{
    public const OWNERSHIP_KOPMA = 'kopma';

    public const OWNERSHIP_TITIPAN = 'titipan';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'moving_average_cost' => 'decimal:2',
            'consignment_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function isKopma(): bool
    {
        return $this->ownership_type === self::OWNERSHIP_KOPMA;
    }

    public function isTitipan(): bool
    {
        return $this->ownership_type === self::OWNERSHIP_TITIPAN;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeKopma(Builder $query): Builder
    {
        return $query->where('ownership_type', self::OWNERSHIP_KOPMA);
    }

    public function scopeTitipan(Builder $query): Builder
    {
        return $query->where('ownership_type', self::OWNERSHIP_TITIPAN);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function consignor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'consignor_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function lowStockNotifications(): HasMany
    {
        return $this->hasMany(LowStockNotification::class);
    }

    public function ownershipLabel(): string
    {
        return match ($this->ownership_type) {
            self::OWNERSHIP_KOPMA => 'Milik Kopma',
            self::OWNERSHIP_TITIPAN => 'Titipan',
            default => ucfirst((string) $this->ownership_type),
        };
    }

    public function consignmentMargin(): float
    {
        return round((float) $this->selling_price - (float) $this->consignment_price, 2);
    }

    public function isLowStock(): bool
    {
        return $this->isKopma() && $this->is_active && $this->stock <= $this->min_stock;
    }

    public function hasStockOrTransactionHistory(): bool
    {
        return $this->stock > 0
            || $this->stockMovements()->exists();
    }
}

