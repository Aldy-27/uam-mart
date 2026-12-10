<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'consignment_receipt_id',
    'product_id',
    'quantity',
    'consignment_price',
    'selling_price',
    'notes',
])]
class ConsignmentReceiptItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'consignment_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
        ];
    }

    public function consignmentReceipt(): BelongsTo
    {
        return $this->belongsTo(ConsignmentReceipt::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

