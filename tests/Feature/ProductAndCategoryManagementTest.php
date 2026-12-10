<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\LowStockNotification;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAndCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_kasir_can_manage_categories_and_products(): void
    {
        $admin = User::factory()->adminKasir()->create();

        $this->actingAs($admin)
            ->post(route('categories.store'), [
                'name' => 'Minuman Dingin',
                'is_active' => '1',
            ])
            ->assertRedirect(route('categories.index'));

        $category = Category::query()->where('name', 'Minuman Dingin')->firstOrFail();

        $penitip = Vendor::query()->create([
            'code' => 'PNT-001',
            'type' => Vendor::TYPE_PENITIP,
            'name' => 'Bu Ani',
            'is_active' => true,
        ]);

        // Create Kopma product
        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'Teh Botol 350ml',
                'category_id' => $category->id,
                'unit' => 'botol',
                'ownership_type' => Product::OWNERSHIP_KOPMA,
                'purchase_price' => 3200,
                'selling_price' => 4500,
                'min_stock' => 5,
                'is_active' => '1',
            ])
            ->assertRedirect(route('products.index'));

        $kopmaProduct = Product::query()->where('name', 'Teh Botol 350ml')->firstOrFail();
        $this->assertSame('KPM-001', $kopmaProduct->code);
        $this->assertSame(0, $kopmaProduct->stock);
        $this->assertSame(1, LowStockNotification::query()->where('product_id', $kopmaProduct->id)->active()->count());

        // Create Titipan product
        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'Keripik Pisang',
                'category_id' => $category->id,
                'unit' => 'bungkus',
                'ownership_type' => Product::OWNERSHIP_TITIPAN,
                'consignor_id' => $penitip->id,
                'consignment_price' => 5000,
                'selling_price' => 6500,
                'is_active' => '1',
            ])
            ->assertRedirect(route('products.index'));

        $titipanProduct = Product::query()->where('name', 'Keripik Pisang')->firstOrFail();
        $this->assertSame('TTP-001', $titipanProduct->code);
        $this->assertEquals(1500.00, $titipanProduct->consignmentMargin());
        $this->assertSame(0, LowStockNotification::query()->where('product_id', $titipanProduct->id)->count());
    }

    public function test_titipan_rejects_selling_price_lower_than_consignment_price(): void
    {
        $admin = User::factory()->adminKasir()->create();
        $penitip = Vendor::query()->create([
            'code' => 'PNT-001',
            'type' => Vendor::TYPE_PENITIP,
            'name' => 'Bu Ani',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'Roti Manis',
                'unit' => 'pcs',
                'ownership_type' => Product::OWNERSHIP_TITIPAN,
                'consignor_id' => $penitip->id,
                'consignment_price' => 5000,
                'selling_price' => 4500,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('selling_price');

        $this->assertDatabaseMissing('products', ['name' => 'Roti Manis']);
    }

    public function test_titipan_rejects_regular_vendor_as_consignor(): void
    {
        $admin = User::factory()->adminKasir()->create();
        $regularVendor = Vendor::query()->create([
            'code' => 'VND-001',
            'type' => Vendor::TYPE_VENDOR,
            'name' => 'Grosir Jaya',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'Snack Titipan',
                'unit' => 'pcs',
                'ownership_type' => Product::OWNERSHIP_TITIPAN,
                'consignor_id' => $regularVendor->id,
                'consignment_price' => 3000,
                'selling_price' => 4000,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('consignor_id');
    }

    public function test_pemilik_has_read_only_access_to_categories_and_products(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $product = Product::query()->create([
            'code' => 'KPM-099',
            'name' => 'Map Plastik',
            'unit' => 'pcs',
            'ownership_type' => Product::OWNERSHIP_KOPMA,
            'selling_price' => 3000,
            'stock' => 10,
            'min_stock' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($pemilik)->get(route('categories.index'))->assertOk();
        $this->actingAs($pemilik)->get(route('products.index'))->assertOk();
        $this->actingAs($pemilik)->get(route('products.show', $product))->assertOk();

        $this->actingAs($pemilik)->get(route('categories.create'))->assertForbidden();
        $this->actingAs($pemilik)->get(route('products.create'))->assertForbidden();
        $this->actingAs($pemilik)->patch(route('products.toggle-status', $product))->assertForbidden();
    }

    public function test_categories_and_products_support_pagination_and_per_page(): void
    {
        $admin = User::factory()->adminKasir()->create();

        for ($i = 1; $i <= 12; $i++) {
            Category::query()->create([
                'name' => sprintf('Kategori %02d', $i),
                'is_active' => true,
            ]);

            Product::query()->create([
                'code' => sprintf('KPM-%03d', $i),
                'name' => sprintf('Produk %02d', $i),
                'unit' => 'pcs',
                'ownership_type' => Product::OWNERSHIP_KOPMA,
                'selling_price' => 5000,
                'stock' => 10,
                'min_stock' => 2,
                'is_active' => true,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Halaman <strong>1</strong> dari <strong>2</strong>', false);

        $this->actingAs($admin)
            ->get(route('categories.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Kategori 12');

        $this->actingAs($admin)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Halaman <strong>1</strong> dari <strong>2</strong>', false);

        $this->actingAs($admin)
            ->get(route('products.index', ['per_page' => 25]))
            ->assertOk()
            ->assertSee('Halaman <strong>1</strong> dari <strong>1</strong>', false)
            ->assertSee('Produk 12');
    }
}

