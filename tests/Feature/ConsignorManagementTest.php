<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsignorManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_kasir_can_create_edit_and_toggle_consignors(): void
    {
        $admin = User::factory()->adminKasir()->create();

        $this->actingAs($admin)
            ->post(route('consignors.store'), [
                'name' => 'Kue Ibu Rina',
                'whatsapp' => '085612345678',
                'is_active' => '1',
            ])
            ->assertRedirect(route('consignors.index'));

        $consignor = Vendor::query()->where('name', 'Kue Ibu Rina')->firstOrFail();
        $this->assertSame('PNT-001', $consignor->code);
        $this->assertSame(Vendor::TYPE_PENITIP, $consignor->type);

        $this->actingAs($admin)
            ->put(route('consignors.update', $consignor), [
                'code' => 'PNT-001',
                'name' => 'Dapur Kue Ibu Rina',
                'is_active' => '1',
            ])
            ->assertRedirect(route('consignors.index'));

        $this->assertSame('Dapur Kue Ibu Rina', $consignor->fresh()->name);

        $this->actingAs($admin)
            ->patch(route('consignors.toggle-status', $consignor))
            ->assertRedirect(route('consignors.index'));

        $this->assertFalse($consignor->fresh()->is_active);
    }

    public function test_pemilik_has_read_only_access_to_consignors(): void
    {
        $pemilik = User::factory()->pemilik()->create();
        $consignor = Vendor::query()->create([
            'code' => 'PNT-001',
            'type' => Vendor::TYPE_PENITIP,
            'name' => 'Penitip UMKM',
            'is_active' => true,
        ]);

        $this->actingAs($pemilik)->get(route('consignors.index'))->assertOk();
        $this->actingAs($pemilik)->get(route('consignors.show', $consignor))->assertOk();
        $this->actingAs($pemilik)->get(route('consignors.create'))->assertForbidden();
        $this->actingAs($pemilik)->post(route('consignors.store'), [
            'name' => 'Ilegal',
        ])->assertForbidden();
        $this->actingAs($pemilik)->patch(route('consignors.toggle-status', $consignor))->assertForbidden();
    }

    public function test_consignor_routes_isolate_vendors_and_support_pagination(): void
    {
        $admin = User::factory()->adminKasir()->create();

        $vendor = Vendor::query()->create([
            'code' => 'VND-001',
            'type' => Vendor::TYPE_VENDOR,
            'name' => 'Grosir Khusus PO',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 11; $i++) {
            Vendor::query()->create([
                'code' => sprintf('PNT-%03d', $i),
                'type' => Vendor::TYPE_PENITIP,
                'name' => sprintf('Penitip %02d', $i),
                'is_active' => true,
            ]);
        }

        // Vendor is not shown on /consignors and returns 404 on /consignors/{id}
        $this->actingAs($admin)
            ->get(route('consignors.index'))
            ->assertOk()
            ->assertDontSee('Grosir Khusus PO')
            ->assertSee('Halaman <strong>1</strong> dari <strong>2</strong>', false);

        $this->actingAs($admin)
            ->get(route('consignors.show', $vendor))
            ->assertNotFound();

        $this->actingAs($admin)
            ->get(route('consignors.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Penitip 11');
    }
}

