<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'grn_id',
    'purchase_order_item_id',
    'product_id',
    'quantity_ordered',
    'quantity_received',
    'quantity_passed_qc',
    'quantity_failed_qc',
    'quantity_shortage',
    'unit_price',
    'subtotal',
    'qc_notes',
])]
class GrnItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity_ordered' => 'integer',
            'quantity_received' => 'integer',
            'quantity_passed_qc' => 'integer',
            'quantity_failed_qc' => 'integer',
            'quantity_shortage' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function grn(): BelongsTo
    {
        return $this->belongsTo(Grn::class);
    }

    public function purchaseOrderItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function vendorReturnItems(): HasMany
    {
        return $this->hasMany(VendorReturnItem::class);
    }
}

