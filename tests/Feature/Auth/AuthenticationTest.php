<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('SIM Kopma UAM Mart');
    }

    public function test_active_admin_kasir_can_authenticate_and_view_dashboard(): void
    {
        $admin = User::factory()->adminKasir()->create([
            'email' => 'admin@uammart.test',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@uammart.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('dashboard'));

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Manajemen User');
    }

    public function test_active_pemilik_can_authenticate_and_does_not_see_operational_menus(): void
    {
        $pemilik = User::factory()->pemilik()->create([
            'email' => 'pemilik@uammart.test',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'pemilik@uammart.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($pemilik);
        $response->assertRedirect(route('dashboard'));

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertOk();
        $dashboard->assertDontSee('Manajemen User');
        $dashboard->assertDontSee('POS / Kasir');
    }

    public function test_inactive_user_cannot_authenticate(): void
    {
        User::factory()->adminKasir()->inactive()->create([
            'email' => 'nonaktif@uammart.test',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'nonaktif@uammart.test',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_user_deactivated_mid_session_is_logged_out(): void
    {
        $user = User::factory()->adminKasir()->create();

        $this->actingAs($user);
        $user->update(['is_active' => false]);

        $response = $this->get(route('dashboard'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $email = 'kasir@uammart.test';
        User::factory()->adminKasir()->create(['email' => $email]);
        RateLimiter::clear($email.'|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $email,
                'password' => 'salah-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => $email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login gagal', session('errors')->first('email'));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->adminKasir()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}

