<?php

namespace Tests\Unit;

use App\Exceptions\InsufficientStockException;
use App\Models\LowStockNotification;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use App\Services\DocumentNumberService;
use App\Services\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_moving_average_cost_matches_report_v1_example(): void
    {
        $actor = User::factory()->adminKasir()->create();
        $service = app(InventoryService::class);

        $product = Product::query()->create([
            'code' => 'KPM-TEST-1',
            'name' => 'Air Mineral 600ml',
            'unit' => 'pcs',
            'ownership_type' => Product::OWNERSHIP_KOPMA,
            'selling_price' => 4500,
            'stock' => 0,
            'min_stock' => 5,
            'is_active' => true,
        ]);

        // Initial stock: 10 pcs @ Rp3.000 = Rp30.000
        $service->receiveKopmaStock($product, 10, 3000, $actor, 'grn', referenceNumber: 'GRN-001');

        $product->refresh();
        $this->assertSame(10, $product->stock);
        $this->assertEquals(3000.00, (float) $product->moving_average_cost);

        // Second receipt: 20 pcs @ Rp3.300 = Rp66.000 => (30.000 + 66.000) / 30 = Rp3.200
        $service->receiveKopmaStock($product, 20, 3300, $actor, 'grn', referenceNumber: 'GRN-002');

        $product->refresh();
        $this->assertSame(30, $product->stock);
        $this->assertEquals(3200.00, (float) $product->moving_average_cost);

        // Sale of 5 pcs keeps moving average cost at Rp3.200
        $saleMovement = $service->deductStock($product, 5, $actor, 'sale', referenceNumber: 'POS-001');

        $product->refresh();
        $this->assertSame(25, $product->stock);
        $this->assertEquals(3200.00, (float) $product->moving_average_cost);
        $this->assertSame(-5, $saleMovement->quantity_change);
        $this->assertEquals(3200.00, (float) $saleMovement->unit_cost);
    }

    public function test_deduct_stock_prevents_negative_stock(): void
    {
        $actor = User::factory()->adminKasir()->create();
        $service = app(InventoryService::class);

        $product = Product::query()->create([
            'code' => 'KPM-TEST-2',
            'name' => 'Pulpen',
            'unit' => 'pcs',
            'ownership_type' => Product::OWNERSHIP_KOPMA,
            'selling_price' => 4000,
            'stock' => 3,
            'moving_average_cost' => 2000,
            'min_stock' => 2,
            'is_active' => true,
        ]);

        $this->expectException(InsufficientStockException::class);

        try {
            $service->deductStock($product, 4, $actor, 'sale', referenceNumber: 'POS-NEG');
        } finally {
            $this->assertSame(3, $product->fresh()->stock);
            $this->assertSame(0, $product->stockMovements()->count());
        }
    }

    public function test_low_stock_notification_triggers_and_resolves_only_for_kopma(): void
    {
        $actor = User::factory()->adminKasir()->create();
        $service = app(InventoryService::class);

        $kopma = Product::query()->create([
            'code' => 'KPM-LOW-1',
            'name' => 'Buku Tulis',
            'unit' => 'pcs',
            'ownership_type' => Product::OWNERSHIP_KOPMA,
            'selling_price' => 5000,
            'stock' => 0,
            'min_stock' => 5,
            'is_active' => true,
        ]);

        $service->receiveKopmaStock($kopma, 8, 3000, $actor, 'direct_purchase', referenceNumber: 'DP-001');
        $this->assertSame(0, LowStockNotification::query()->where('product_id', $kopma->id)->active()->count());

        // Deduct 3 => stock becomes 5 (<= min_stock 5) => active notification created
        $service->deductStock($kopma, 3, $actor, 'sale', referenceNumber: 'POS-002');
        $this->assertSame(1, LowStockNotification::query()->where('product_id', $kopma->id)->active()->count());

        // Receive 4 => stock becomes 9 (> min_stock 5) => notification resolved automatically
        $service->receiveKopmaStock($kopma, 4, 3100, $actor, 'direct_purchase', referenceNumber: 'DP-002');
        $this->assertSame(0, LowStockNotification::query()->where('product_id', $kopma->id)->active()->count());
        $this->assertSame(1, LowStockNotification::query()->where('product_id', $kopma->id)->where('status', LowStockNotification::STATUS_RESOLVED)->count());

        // Titipan product must NOT trigger low stock notification
        $penitip = Vendor::query()->create([
            'code' => 'PNT-900',
            'type' => Vendor::TYPE_PENITIP,
            'name' => 'Penitip Test',
            'is_active' => true,
        ]);

        $titipan = Product::query()->create([
            'code' => 'TTP-LOW-1',
            'name' => 'Keripik',
            'unit' => 'pcs',
            'ownership_type' => Product::OWNERSHIP_TITIPAN,
            'consignor_id' => $penitip->id,
            'consignment_price' => 5000,
            'selling_price' => 6500,
            'stock' => 0,
            'min_stock' => 0,
            'is_active' => true,
        ]);

        $service->receiveConsignmentStock($titipan, 5, 5000, $actor, referenceNumber: 'CR-001');
        $service->deductStock($titipan, 5, $actor, 'sale', referenceNumber: 'POS-003');

        $titipan->refresh();
        $this->assertSame(0, $titipan->stock);
        $this->assertEquals(0.00, (float) $titipan->moving_average_cost);
        $this->assertSame(0, LowStockNotification::query()->where('product_id', $titipan->id)->count());
    }

    public function test_stock_opname_adjusts_stock_without_changing_hpp(): void
    {
        $actor = User::factory()->adminKasir()->create();
        $service = app(InventoryService::class);

        $product = Product::query()->create([
            'code' => 'KPM-OPN-1',
            'name' => 'Spidol',
            'unit' => 'pcs',
            'ownership_type' => Product::OWNERSHIP_KOPMA,
            'selling_price' => 8000,
            'stock' => 10,
            'moving_average_cost' => 5500,
            'min_stock' => 2,
            'is_active' => true,
        ]);

        $movement = $service->adjustStockFromOpname($product, 8, $actor, referenceNumber: 'SO-001');

        $product->refresh();
        $this->assertNotNull($movement);
        $this->assertSame(-2, $movement->quantity_change);
        $this->assertSame(8, $product->stock);
        $this->assertEquals(5500.00, (float) $product->moving_average_cost);
    }

    public function test_document_number_service_generates_sequential_codes(): void
    {
        $service = app(DocumentNumberService::class);

        $first = $service->generateMasterCode('VND', 'vendors', 'code');
        $this->assertSame('VND-001', $first);

        Vendor::query()->create([
            'code' => $first,
            'type' => Vendor::TYPE_VENDOR,
            'name' => 'Vendor Satu',
            'is_active' => true,
        ]);

        $second = $service->generateMasterCode('VND', 'vendors', 'code');
        $this->assertSame('VND-002', $second);
    }
}

