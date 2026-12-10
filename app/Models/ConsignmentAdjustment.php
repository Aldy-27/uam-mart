<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'consignor_id',
    'source_type',
    'sale_item_id',
    'customer_return_item_id',
    'original_settlement_id',
    'applied_settlement_id',
    'quantity',
    'consignment_price',
    'deduction_amount',
    'is_applied',
])]
class ConsignmentAdjustment extends Model
{
    public const SOURCE_VOID_SALE = 'void_sale';

    public const SOURCE_CUSTOMER_RETURN = 'customer_return';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'consignment_price' => 'decimal:2',
            'deduction_amount' => 'decimal:2',
            'is_applied' => 'boolean',
        ];
    }

    public function consignor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'consignor_id');
    }

    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function customerReturnItem(): BelongsTo
    {
        return $this->belongsTo(CustomerReturnItem::class);
    }

    public function originalSettlement(): BelongsTo
    {
        return $this->belongsTo(ConsignmentSettlement::class, 'original_settlement_id');
    }

    public function appliedSettlement(): BelongsTo
    {
        return $this->belongsTo(ConsignmentSettlement::class, 'applied_settlement_id');
    }
}

