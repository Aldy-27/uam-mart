<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_kasir_can_create_edit_and_toggle_vendors_and_consignors(): void
    {
        $admin = User::factory()->adminKasir()->create();

        $this->actingAs($admin)
            ->post(route('vendors.store'), [
                'type' => Vendor::TYPE_VENDOR,
                'name' => 'PT Maju Bersama',
                'whatsapp' => '081234567890',
                'is_active' => '1',
            ])
            ->assertRedirect(route('vendors.index'));

        $vendor = Vendor::query()->where('name', 'PT Maju Bersama')->firstOrFail();
        $this->assertSame('VND-001', $vendor->code);
        $this->assertSame(Vendor::TYPE_VENDOR, $vendor->type);

        $this->actingAs($admin)
            ->post(route('vendors.store'), [
                'type' => Vendor::TYPE_PENITIP,
                'name' => 'Kue Ibu Rina',
                'is_active' => '1',
            ])
            ->assertRedirect(route('vendors.index'));

        $penitip = Vendor::query()->where('name', 'Kue Ibu Rina')->firstOrFail();
        $this->assertSame('PNT-001', $penitip->code);

        $this->actingAs($admin)
            ->patch(route('vendors.toggle-status', $vendor))
            ->assertRedirect(route('vendors.index'));

        $this->assertFalse($vendor->fresh()->is_active);
    }

    public function test_pemilik_has_read_only_access_to_vendors(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $vendor = Vendor::query()->create([
            'code' => 'VND-001',
            'type' => Vendor::TYPE_VENDOR,
            'name' => 'CV Mitra',
            'is_active' => true,
        ]);

        $this->actingAs($pemilik)->get(route('vendors.index'))->assertOk();
        $this->actingAs($pemilik)->get(route('vendors.show', $vendor))->assertOk();
        $this->actingAs($pemilik)->get(route('vendors.create'))->assertForbidden();
        $this->actingAs($pemilik)->post(route('vendors.store'), [
            'type' => Vendor::TYPE_VENDOR,
            'name' => 'Ilegal',
        ])->assertForbidden();
        $this->actingAs($pemilik)->patch(route('vendors.toggle-status', $vendor))->assertForbidden();
    }

    public function test_cannot_change_vendor_type_when_already_used_by_product(): void
    {
        $admin = User::factory()->adminKasir()->create();
        $penitip = Vendor::query()->create([
            'code' => 'PNT-001',
            'type' => Vendor::TYPE_PENITIP,
            'name' => 'Penitip Aktif',
            'is_active' => true,
        ]);

        Product::query()->create([
            'code' => 'TTP-001',
            'name' => 'Risoles',
            'unit' => 'pcs',
            'ownership_type' => Product::OWNERSHIP_TITIPAN,
            'consignor_id' => $penitip->id,
            'consignment_price' => 2000,
            'selling_price' => 2500,
            'stock' => 0,
            'min_stock' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('vendors.update', $penitip), [
                'code' => 'PNT-001',
                'type' => Vendor::TYPE_VENDOR,
                'name' => 'Penitip Aktif',
                'is_active' => '1',
            ])
            ->assertSessionHas('error');

        $this->assertSame(Vendor::TYPE_PENITIP, $penitip->fresh()->type);
    }
}

