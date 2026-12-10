<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'consignment_settlement_id',
    'item_type',
    'sale_item_id',
    'customer_return_item_id',
    'product_id',
    'quantity',
    'consignment_price',
    'amount',
    'notes',
])]
class ConsignmentSettlementItem extends Model
{
    public const TYPE_SALE = 'sale';

    public const TYPE_CUSTOMER_RETURN = 'customer_return';

    public const TYPE_VOID_ADJUSTMENT = 'void_adjustment';

    public const TYPE_RETURN_ADJUSTMENT = 'return_adjustment';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'consignment_price' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    public function settlement(): BelongsTo
    {
        return $this->belongsTo(ConsignmentSettlement::class, 'consignment_settlement_id');
    }

    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function customerReturnItem(): BelongsTo
    {
        return $this->belongsTo(CustomerReturnItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

