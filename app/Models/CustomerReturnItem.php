<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'customer_return_id',
    'sale_item_id',
    'product_id',
    'ownership_type',
    'consignor_id',
    'quantity',
    'is_resellable',
    'unit_refund_amount',
    'refund_subtotal',
    'unit_cost',
    'consignment_price',
    'condition_notes',
])]
class CustomerReturnItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'is_resellable' => 'boolean',
            'unit_refund_amount' => 'decimal:2',
            'refund_subtotal' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'consignment_price' => 'decimal:2',
        ];
    }

    public function customerReturn(): BelongsTo
    {
        return $this->belongsTo(CustomerReturn::class);
    }

    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function consignor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'consignor_id');
    }
}

