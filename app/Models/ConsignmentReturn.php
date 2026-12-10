<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'return_number',
    'consignor_id',
    'return_date',
    'reason_type',
    'notes',
    'processed_by',
])]
class ConsignmentReturn extends Model
{
    public const REASON_TIDAK_LAKU = 'tidak_laku';

    public const REASON_RUSAK = 'rusak';

    public const REASON_KEDALUWARSA = 'kedaluwarsa';

    public const REASON_DITARIK_PENITIP = 'ditarik_penitip';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'return_date' => 'date',
        ];
    }

    public function consignor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'consignor_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ConsignmentReturnItem::class);
    }
}

