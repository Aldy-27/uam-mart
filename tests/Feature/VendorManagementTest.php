<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_kasir_can_create_edit_and_toggle_vendors(): void
    {
        $admin = User::factory()->adminKasir()->create();

        $this->actingAs($admin)
            ->post(route('vendors.store'), [
                'name' => 'PT Maju Bersama',
                'whatsapp' => '081234567890',
                'is_active' => '1',
            ])
            ->assertRedirect(route('vendors.index'));

        $vendor = Vendor::query()->where('name', 'PT Maju Bersama')->firstOrFail();
        $this->assertSame('VND-001', $vendor->code);
        $this->assertSame(Vendor::TYPE_VENDOR, $vendor->type);

        $this->actingAs($admin)
            ->put(route('vendors.update', $vendor), [
                'code' => 'VND-001',
                'name' => 'PT Maju Bersama Nusantara',
                'is_active' => '1',
            ])
            ->assertRedirect(route('vendors.index'));

        $this->assertSame('PT Maju Bersama Nusantara', $vendor->fresh()->name);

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
            'name' => 'Ilegal',
        ])->assertForbidden();
        $this->actingAs($pemilik)->patch(route('vendors.toggle-status', $vendor))->assertForbidden();
    }

    public function test_vendor_routes_isolate_consignors_and_support_pagination(): void
    {
        $admin = User::factory()->adminKasir()->create();

        $penitip = Vendor::query()->create([
            'code' => 'PNT-001',
            'type' => Vendor::TYPE_PENITIP,
            'name' => 'Penitip Rahasia',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 12; $i++) {
            Vendor::query()->create([
                'code' => sprintf('VND-%03d', $i),
                'type' => Vendor::TYPE_VENDOR,
                'name' => sprintf('Vendor %02d', $i),
                'is_active' => true,
            ]);
        }

        // Penitip is not shown on /vendors and returns 404 on /vendors/{id}
        $this->actingAs($admin)
            ->get(route('vendors.index'))
            ->assertOk()
            ->assertDontSee('Penitip Rahasia')
            ->assertSee('Halaman <strong>1</strong> dari <strong>2</strong>', false);

        $this->actingAs($admin)
            ->get(route('vendors.show', $penitip))
            ->assertNotFound();

        // Page 2 shows remaining 2 vendors
        $this->actingAs($admin)
            ->get(route('vendors.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Vendor 11')
            ->assertSee('Vendor 12');

        // Custom per_page=15 fits all 12 vendors on page 1
        $this->actingAs($admin)
            ->get(route('vendors.index', ['per_page' => 15]))
            ->assertOk()
            ->assertSee('Halaman <strong>1</strong> dari <strong>1</strong>', false)
            ->assertSee('Vendor 12');
    }
}
