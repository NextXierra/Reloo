<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_users_can_visit_the_dashboard(): void
    {
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($customerRole);
        $this->actingAs($user);

        $response = $this->get('/dashboard');
        $response->assertStatus(200)
            ->assertSee('Ringkasan akun')
            ->assertSee('Pesanan terbaru saya')
            ->assertDontSee('placeholder-pattern')
            ->assertDontSee('Buka /admin');
    }

    public function test_admin_user_sees_admin_studio_shortcut_on_dashboard(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);
        $this->actingAs($admin);

        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Akses Admin Studio')
            ->assertSee('Buka /admin');
    }
}
