<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN_KASIR = 'admin_kasir';

    public const ROLE_PEMILIK = 'pemilik';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdminKasir(): bool
    {
        return $this->role === self::ROLE_ADMIN_KASIR;
    }

    public function isPemilik(): bool
    {
        return $this->role === self::ROLE_PEMILIK;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN_KASIR => 'Admin / Kasir',
            self::ROLE_PEMILIK => 'Pemilik',
            default => ucfirst(str_replace('_', ' ', (string) $this->role)),
        };
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'created_by');
    }

    public function grns(): HasMany
    {
        return $this->hasMany(Grn::class, 'received_by');
    }

    public function directPurchases(): HasMany
    {
        return $this->hasMany(DirectPurchase::class, 'created_by');
    }

    public function vendorReturns(): HasMany
    {
        return $this->hasMany(VendorReturn::class, 'created_by');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'created_by');
    }

    public function manualStockOuts(): HasMany
    {
        return $this->hasMany(ManualStockOut::class, 'created_by');
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class, 'created_by');
    }

    public function consignmentReceipts(): HasMany
    {
        return $this->hasMany(ConsignmentReceipt::class, 'received_by');
    }

    public function consignmentReturns(): HasMany
    {
        return $this->hasMany(ConsignmentReturn::class, 'processed_by');
    }

    public function consignmentSettlements(): HasMany
    {
        return $this->hasMany(ConsignmentSettlement::class, 'created_by');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'cashier_id');
    }

    public function customerReturns(): HasMany
    {
        return $this->hasMany(CustomerReturn::class, 'processed_by');
    }

    /**
     * Check whether this user is referenced by any operational transaction.
     */
    public function hasTransactionHistory(): bool
    {
        return $this->purchaseOrders()->exists()
            || $this->grns()->exists()
            || $this->directPurchases()->exists()
            || $this->vendorReturns()->exists()
            || $this->stockMovements()->exists()
            || $this->manualStockOuts()->exists()
            || $this->stockOpnames()->exists()
            || $this->consignmentReceipts()->exists()
            || $this->consignmentReturns()->exists()
            || $this->consignmentSettlements()->exists()
            || $this->sales()->exists()
            || $this->customerReturns()->exists();
    }
}
