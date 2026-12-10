<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'sale_id',
    'product_id',
    'ownership_type',
    'consignor_id',
    'product_name',
    'quantity',
    'returned_quantity',
    'selling_price',
    'cost_price',
    'consignment_price',
    'discount_type',
    'discount_value',
    'discount_amount',
    'allocated_transaction_discount',
    'net_total',
    'is_below_consignment_price',
    'consignment_settlement_id',
    'is_consignment_settled',
])]
class SaleItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'returned_quantity' => 'integer',
            'selling_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'consignment_price' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'allocated_transaction_discount' => 'decimal:2',
            'net_total' => 'decimal:2',
            'is_below_consignment_price' => 'boolean',
            'is_consignment_settled' => 'boolean',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function consignor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'consignor_id');
    }

    public function consignmentSettlement(): BelongsTo
    {
        return $this->belongsTo(ConsignmentSettlement::class);
    }

    public function customerReturnItems(): HasMany
    {
        return $this->hasMany(CustomerReturnItem::class);
    }

    public function consignmentAdjustments(): HasMany
    {
        return $this->hasMany(ConsignmentAdjustment::class);
    }
}

