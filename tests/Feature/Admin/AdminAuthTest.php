<?php

namespace Tests\Feature\Admin;

use App\Models\AdminUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $this->get('/admin')
            ->assertRedirect(route('admin.login'));
    }

    public function test_active_admin_can_access_dashboard(): void
    {
        $admin = AdminUser::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tableau de bord');
    }

    public function test_inactive_admin_is_logged_out(): void
    {
        $admin = AdminUser::factory()->inactive()->create();

        $this->actingAs($admin, 'admin')
            ->get('/admin')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
    }

    public function test_admin_login_page_is_reachable(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Se connecter');
    }

    public function test_admin_last_login_is_recorded_once_per_session(): void
    {
        $admin = AdminUser::factory()->create([
            'last_login_at' => null,
            'last_login_ip' => null,
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin')
            ->assertOk();

        $admin->refresh();
        $this->assertNotNull($admin->last_login_at);
        $this->assertSame('127.0.0.1', $admin->last_login_ip);
    }
}
