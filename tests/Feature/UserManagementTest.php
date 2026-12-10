<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemilik_cannot_access_user_management(): void
    {
        $pemilik = User::factory()->pemilik()->create();

        $this->actingAs($pemilik)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->actingAs($pemilik)
            ->post(route('users.store'), [
                'name' => 'Baru',
                'email' => 'baru@uammart.test',
                'role' => User::ROLE_PEMILIK,
                'password' => 'secret1234',
            ])
            ->assertForbidden();
    }

    public function test_admin_kasir_can_create_and_update_users(): void
    {
        $admin = User::factory()->adminKasir()->create();

        $createResponse = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Kasir Baru',
            'email' => 'KasirBaru@uammart.test',
            'role' => User::ROLE_ADMIN_KASIR,
            'password' => 'rahasia123',
            'is_active' => '1',
        ]);

        $createResponse->assertRedirect(route('users.index'));

        $created = User::query()->where('email', 'kasirbaru@uammart.test')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $created->password));
        $this->assertTrue($created->is_active);

        $updateResponse = $this->actingAs($admin)->put(route('users.update', $created), [
            'name' => 'Kasir Diubah',
            'email' => 'kasirbaru@uammart.test',
            'role' => User::ROLE_PEMILIK,
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('users.index'));
        $created->refresh();
        $this->assertSame('Kasir Diubah', $created->name);
        $this->assertSame(User::ROLE_PEMILIK, $created->role);
    }

    public function test_cannot_deactivate_self_or_last_active_admin(): void
    {
        $onlyAdmin = User::factory()->adminKasir()->create();

        $this->actingAs($onlyAdmin)
            ->patch(route('users.toggle-status', $onlyAdmin))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');

        $this->assertTrue($onlyAdmin->fresh()->is_active);

        $this->actingAs($onlyAdmin)
            ->put(route('users.update', $onlyAdmin), [
                'name' => $onlyAdmin->name,
                'email' => $onlyAdmin->email,
                'role' => User::ROLE_PEMILIK,
                'is_active' => '1',
            ])
            ->assertSessionHas('error');

        $this->assertSame(User::ROLE_ADMIN_KASIR, $onlyAdmin->fresh()->role);
    }

    public function test_admin_kasir_can_deactivate_and_reactivate_other_user(): void
    {
        $admin = User::factory()->adminKasir()->create();
        $otherAdmin = User::factory()->adminKasir()->create();

        $this->actingAs($admin)
            ->patch(route('users.toggle-status', $otherAdmin))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $this->assertFalse($otherAdmin->fresh()->is_active);

        $this->actingAs($admin)
            ->patch(route('users.toggle-status', $otherAdmin))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $this->assertTrue($otherAdmin->fresh()->is_active);
    }

    public function test_user_management_supports_pagination(): void
    {
        $admin = User::factory()->adminKasir()->create(['name' => 'Admin 00']);
        User::factory()->count(11)->pemilik()->create();

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Halaman <strong>1</strong> dari <strong>2</strong>', false);

        $this->actingAs($admin)
            ->get(route('users.index', ['per_page' => 15]))
            ->assertOk()
            ->assertSee('Halaman <strong>1</strong> dari <strong>1</strong>', false);
    }
}

