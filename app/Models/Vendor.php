<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'type', 'name', 'whatsapp', 'address', 'notes', 'is_active'])]
class Vendor extends Model
{
    public const TYPE_VENDOR = 'vendor';

    public const TYPE_PENITIP = 'penitip';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOnlyVendors(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_VENDOR);
    }

    public function scopeOnlyConsignors(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PENITIP);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'consignor_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function grns(): HasMany
    {
        return $this->hasMany(Grn::class);
    }

    public function vendorReturns(): HasMany
    {
        return $this->hasMany(VendorReturn::class);
    }

    public function consignmentReceipts(): HasMany
    {
        return $this->hasMany(ConsignmentReceipt::class, 'consignor_id');
    }

    public function consignmentReturns(): HasMany
    {
        return $this->hasMany(ConsignmentReturn::class, 'consignor_id');
    }

    public function consignmentSettlements(): HasMany
    {
        return $this->hasMany(ConsignmentSettlement::class, 'consignor_id');
    }

    public function consignmentAdjustments(): HasMany
    {
        return $this->hasMany(ConsignmentAdjustment::class, 'consignor_id');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_VENDOR => 'Vendor',
            self::TYPE_PENITIP => 'Penitip',
            default => ucfirst((string) $this->type),
        };
    }

    public function hasUsageHistory(): bool
    {
        return $this->products()->exists()
            || $this->purchaseOrders()->exists()
            || $this->grns()->exists()
            || $this->vendorReturns()->exists()
            || $this->consignmentReceipts()->exists()
            || $this->consignmentReturns()->exists()
            || $this->consignmentSettlements()->exists();
    }
}

