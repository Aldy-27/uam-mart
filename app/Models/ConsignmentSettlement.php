<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'settlement_number',
    'consignor_id',
    'period_start',
    'period_end',
    'gross_payable',
    'return_deduction',
    'prior_period_adjustment',
    'net_payable',
    'status',
    'paid_at',
    'paid_by',
    'notes',
    'created_by',
])]
class ConsignmentSettlement extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PAID = 'paid';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'gross_payable' => 'decimal:2',
            'return_deduction' => 'decimal:2',
            'prior_period_adjustment' => 'decimal:2',
            'net_payable' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function consignor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'consignor_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ConsignmentSettlementItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function originalAdjustments(): HasMany
    {
        return $this->hasMany(ConsignmentAdjustment::class, 'original_settlement_id');
    }

    public function appliedAdjustments(): HasMany
    {
        return $this->hasMany(ConsignmentAdjustment::class, 'applied_settlement_id');
    }
}

