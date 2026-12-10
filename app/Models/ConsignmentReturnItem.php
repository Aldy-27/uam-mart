<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'consignment_return_id',
    'product_id',
    'quantity',
    'consignment_price',
    'reason',
])]
class ConsignmentReturnItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'consignment_price' => 'decimal:2',
        ];
    }

    public function consignmentReturn(): BelongsTo
    {
        return $this->belongsTo(ConsignmentReturn::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

