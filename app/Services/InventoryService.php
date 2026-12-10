<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\LowStockNotification;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    /**
     * Receive Kopma-owned stock (GRN passed QC or Direct Purchase) and recalculate moving average cost (HPP).
     */
    public function receiveKopmaStock(
        Product $product,
        int $quantity,
        float $unitCost,
        User $actor,
        string $sourceType,
        ?Model $reference = null,
        ?string $referenceNumber = null,
        ?string $notes = null,
        ?CarbonInterface $movementDate = null,
    ): StockMovement {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah penerimaan stok harus lebih dari 0.');
        }

        if ($unitCost < 0) {
            throw new InvalidArgumentException('Harga pokok penerimaan tidak boleh negatif.');
        }

        return DB::transaction(function () use (
            $product,
            $quantity,
            $unitCost,
            $actor,
            $sourceType,
            $reference,
            $referenceNumber,
            $notes,
            $movementDate
        ): StockMovement {
            $lockedProduct = $this->lockProduct($product->id);

            if (! $lockedProduct->isKopma()) {
                throw new InvalidArgumentException("Barang {$lockedProduct->name} bukan barang milik Kopma.");
            }

            $stockBefore = (int) $lockedProduct->stock;
            $oldMovingAverage = (float) $lockedProduct->moving_average_cost;
            $stockAfter = $stockBefore + $quantity;

            $newMovingAverage = $stockBefore === 0
                ? round($unitCost, 2)
                : round((($stockBefore * $oldMovingAverage) + ($quantity * $unitCost)) / $stockAfter, 2);

            $lockedProduct->update([
                'stock' => $stockAfter,
                'purchase_price' => round($unitCost, 2),
                'moving_average_cost' => $newMovingAverage,
            ]);

            $movement = $this->recordMovement(
                product: $lockedProduct,
                direction: StockMovement::DIRECTION_IN,
                sourceType: $sourceType,
                quantityChange: $quantity,
                stockBefore: $stockBefore,
                stockAfter: $stockAfter,
                unitCost: round($unitCost, 2),
                movingAverageAfter: $newMovingAverage,
                actor: $actor,
                reference: $reference,
                referenceNumber: $referenceNumber,
                notes: $notes,
                movementDate: $movementDate,
            );

            $this->syncLowStockNotification($lockedProduct);

            return $movement;
        });
    }

    /**
     * Receive consignment stock without HPP calculation.
     */
    public function receiveConsignmentStock(
        Product $product,
        int $quantity,
        float $consignmentPrice,
        User $actor,
        string $sourceType = 'consignment_receipt',
        ?Model $reference = null,
        ?string $referenceNumber = null,
        ?string $notes = null,
        ?CarbonInterface $movementDate = null,
    ): StockMovement {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah penerimaan barang titipan harus lebih dari 0.');
        }

        if ($consignmentPrice < 0) {
            throw new InvalidArgumentException('Harga setor tidak boleh negatif.');
        }

        return DB::transaction(function () use (
            $product,
            $quantity,
            $consignmentPrice,
            $actor,
            $sourceType,
            $reference,
            $referenceNumber,
            $notes,
            $movementDate
        ): StockMovement {
            $lockedProduct = $this->lockProduct($product->id);

            if (! $lockedProduct->isTitipan()) {
                throw new InvalidArgumentException("Barang {$lockedProduct->name} bukan barang titipan.");
            }

            $stockBefore = (int) $lockedProduct->stock;
            $stockAfter = $stockBefore + $quantity;

            $lockedProduct->update([
                'stock' => $stockAfter,
            ]);

            return $this->recordMovement(
                product: $lockedProduct,
                direction: StockMovement::DIRECTION_IN,
                sourceType: $sourceType,
                quantityChange: $quantity,
                stockBefore: $stockBefore,
                stockAfter: $stockAfter,
                unitCost: round($consignmentPrice, 2),
                movingAverageAfter: 0.00,
                actor: $actor,
                reference: $reference,
                referenceNumber: $referenceNumber,
                notes: $notes,
                movementDate: $movementDate,
            );
        });
    }

    /**
     * Increase stock without recalculating HPP (used by Void Sale and resellable Customer Returns).
     */
    public function increaseStockWithoutRecalculatingCost(
        Product $product,
        int $quantity,
        User $actor,
        string $sourceType,
        ?float $unitCost = null,
        ?Model $reference = null,
        ?string $referenceNumber = null,
        ?string $notes = null,
        ?CarbonInterface $movementDate = null,
    ): StockMovement {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah pengembalian stok harus lebih dari 0.');
        }

        return DB::transaction(function () use (
            $product,
            $quantity,
            $actor,
            $sourceType,
            $unitCost,
            $reference,
            $referenceNumber,
            $notes,
            $movementDate
        ): StockMovement {
            $lockedProduct = $this->lockProduct($product->id);
            $stockBefore = (int) $lockedProduct->stock;
            $stockAfter = $stockBefore + $quantity;

            $effectiveUnitCost = $unitCost ?? $this->resolveCurrentUnitCost($lockedProduct);
            $movingAverageAfter = $lockedProduct->isKopma()
                ? (float) $lockedProduct->moving_average_cost
                : 0.00;

            $lockedProduct->update([
                'stock' => $stockAfter,
            ]);

            $movement = $this->recordMovement(
                product: $lockedProduct,
                direction: StockMovement::DIRECTION_IN,
                sourceType: $sourceType,
                quantityChange: $quantity,
                stockBefore: $stockBefore,
                stockAfter: $stockAfter,
                unitCost: round($effectiveUnitCost, 2),
                movingAverageAfter: round($movingAverageAfter, 2),
                actor: $actor,
                reference: $reference,
                referenceNumber: $referenceNumber,
                notes: $notes,
                movementDate: $movementDate,
            );

            $this->syncLowStockNotification($lockedProduct);

            return $movement;
        });
    }

    /**
     * Deduct stock (POS Sale, Vendor Return from stock, Consignment Return, Manual Stock Out).
     * Never allows stock to go negative.
     */
    public function deductStock(
        Product $product,
        int $quantity,
        User $actor,
        string $sourceType,
        ?float $unitCost = null,
        ?Model $reference = null,
        ?string $referenceNumber = null,
        ?string $notes = null,
        ?CarbonInterface $movementDate = null,
    ): StockMovement {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah pengurangan stok harus lebih dari 0.');
        }

        return DB::transaction(function () use (
            $product,
            $quantity,
            $actor,
            $sourceType,
            $unitCost,
            $reference,
            $referenceNumber,
            $notes,
            $movementDate
        ): StockMovement {
            $lockedProduct = $this->lockProduct($product->id);
            $stockBefore = (int) $lockedProduct->stock;

            if ($stockBefore < $quantity) {
                throw new InsufficientStockException(
                    "Stok {$lockedProduct->name} tidak mencukupi (tersedia: {$stockBefore}, diminta: {$quantity})."
                );
            }

            $stockAfter = $stockBefore - $quantity;
            $effectiveUnitCost = $unitCost ?? $this->resolveCurrentUnitCost($lockedProduct);
            $movingAverageAfter = $lockedProduct->isKopma()
                ? (float) $lockedProduct->moving_average_cost
                : 0.00;

            $lockedProduct->update([
                'stock' => $stockAfter,
            ]);

            $movement = $this->recordMovement(
                product: $lockedProduct,
                direction: StockMovement::DIRECTION_OUT,
                sourceType: $sourceType,
                quantityChange: -$quantity,
                stockBefore: $stockBefore,
                stockAfter: $stockAfter,
                unitCost: round($effectiveUnitCost, 2),
                movingAverageAfter: round($movingAverageAfter, 2),
                actor: $actor,
                reference: $reference,
                referenceNumber: $referenceNumber,
                notes: $notes,
                movementDate: $movementDate,
            );

            $this->syncLowStockNotification($lockedProduct);

            return $movement;
        });
    }

    /**
     * Adjust stock to exact physical count from Stock Opname without altering HPP.
     */
    public function adjustStockFromOpname(
        Product $product,
        int $physicalStock,
        User $actor,
        ?Model $reference = null,
        ?string $referenceNumber = null,
        ?string $notes = null,
        ?CarbonInterface $movementDate = null,
    ): ?StockMovement {
        if ($physicalStock < 0) {
            throw new InvalidArgumentException('Stok fisik opname tidak boleh negatif.');
        }

        return DB::transaction(function () use (
            $product,
            $physicalStock,
            $actor,
            $reference,
            $referenceNumber,
            $notes,
            $movementDate
        ): ?StockMovement {
            $lockedProduct = $this->lockProduct($product->id);
            $stockBefore = (int) $lockedProduct->stock;
            $difference = $physicalStock - $stockBefore;

            if ($difference === 0) {
                return null;
            }

            $unitCost = $this->resolveCurrentUnitCost($lockedProduct);
            $movingAverageAfter = $lockedProduct->isKopma()
                ? (float) $lockedProduct->moving_average_cost
                : 0.00;

            $lockedProduct->update([
                'stock' => $physicalStock,
            ]);

            $movement = $this->recordMovement(
                product: $lockedProduct,
                direction: StockMovement::DIRECTION_ADJUSTMENT,
                sourceType: 'stock_opname',
                quantityChange: $difference,
                stockBefore: $stockBefore,
                stockAfter: $physicalStock,
                unitCost: round($unitCost, 2),
                movingAverageAfter: round($movingAverageAfter, 2),
                actor: $actor,
                reference: $reference,
                referenceNumber: $referenceNumber,
                notes: $notes,
                movementDate: $movementDate,
            );

            $this->syncLowStockNotification($lockedProduct);

            return $movement;
        });
    }

    /**
     * Trigger or resolve low-stock notification for Kopma-owned products only.
     */
    public function syncLowStockNotification(Product $product): void
    {
        if (! $product->isKopma()) {
            LowStockNotification::query()
                ->where('product_id', $product->id)
                ->active()
                ->update([
                    'status' => LowStockNotification::STATUS_RESOLVED,
                    'resolved_at' => now(),
                ]);

            return;
        }

        $isLow = $product->is_active && $product->stock <= $product->min_stock;

        $activeNotification = LowStockNotification::query()
            ->where('product_id', $product->id)
            ->active()
            ->latest('triggered_at')
            ->first();

        if ($isLow) {
            if ($activeNotification !== null) {
                $activeNotification->update([
                    'current_stock' => $product->stock,
                    'min_stock' => $product->min_stock,
                ]);
            } else {
                LowStockNotification::query()->create([
                    'product_id' => $product->id,
                    'current_stock' => $product->stock,
                    'min_stock' => $product->min_stock,
                    'status' => LowStockNotification::STATUS_ACTIVE,
                    'triggered_at' => now(),
                ]);
            }

            return;
        }

        if ($activeNotification !== null) {
            LowStockNotification::query()
                ->where('product_id', $product->id)
                ->active()
                ->update([
                    'current_stock' => $product->stock,
                    'min_stock' => $product->min_stock,
                    'status' => LowStockNotification::STATUS_RESOLVED,
                    'resolved_at' => now(),
                ]);
        }
    }

    private function lockProduct(int $productId): Product
    {
        return Product::query()
            ->whereKey($productId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function resolveCurrentUnitCost(Product $product): float
    {
        return $product->isKopma()
            ? (float) $product->moving_average_cost
            : (float) $product->consignment_price;
    }

    private function recordMovement(
        Product $product,
        string $direction,
        string $sourceType,
        int $quantityChange,
        int $stockBefore,
        int $stockAfter,
        float $unitCost,
        float $movingAverageAfter,
        User $actor,
        ?Model $reference,
        ?string $referenceNumber,
        ?string $notes,
        ?CarbonInterface $movementDate,
    ): StockMovement {
        return StockMovement::query()->create([
            'product_id' => $product->id,
            'ownership_type' => $product->ownership_type,
            'direction' => $direction,
            'source_type' => $sourceType,
            'reference_type' => $reference !== null ? $reference::class : null,
            'reference_id' => $reference?->getKey(),
            'reference_number' => $referenceNumber,
            'quantity_change' => $quantityChange,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'unit_cost' => $unitCost,
            'moving_average_after' => $movingAverageAfter,
            'notes' => $notes,
            'created_by' => $actor->id,
            'movement_date' => $movementDate ?? now(),
        ]);
    }
}

