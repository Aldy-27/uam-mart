<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'reference_number',
    'product_id',
    'ownership_type',
    'quantity',
    'reason_type',
    'reason',
    'unit_cost',
    'total_cost',
    'occurred_at',
    'created_by',
])]
class ManualStockOut extends Model
{
    public const REASON_RUSAK = 'rusak';

    public const REASON_HILANG = 'hilang';

    public const REASON_KEDALUWARSA = 'kedaluwarsa';

    public const REASON_LAINNYA = 'lainnya';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'occurred_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

