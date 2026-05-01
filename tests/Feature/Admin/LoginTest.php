<?php

namespace Tests\Feature\Admin;

use App\Models\AdminUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_reachable(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Se connecter');
    }

    public function test_valid_credentials_succeed(): void
    {
        $admin = AdminUser::factory()->create([
            'email'    => 'admin@webcamp.test',
            'password' => 'secret-password',
        ]);

        $this->post(route('admin.login.store'), [
            'email'    => 'admin@webcamp.test',
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin->fresh(), 'admin');
    }

    public function test_invalid_credentials_fail(): void
    {
        AdminUser::factory()->create([
            'email'    => 'admin@webcamp.test',
            'password' => 'secret-password',
        ]);

        $this->post(route('admin.login.store'), [
            'email'    => 'admin@webcamp.test',
            'password' => 'wrong',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_inactive_account_cannot_login(): void
    {
        AdminUser::factory()->inactive()->create([
            'email'    => 'inactive@webcamp.test',
            'password' => 'secret-password',
        ]);

        $this->post(route('admin.login.store'), [
            'email'    => 'inactive@webcamp.test',
            'password' => 'secret-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_logout_invalidates_session(): void
    {
        $admin = AdminUser::factory()->create();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
    }

    public function test_audit_log_on_login(): void
    {
        AdminUser::factory()->create([
            'email'    => 'admin@webcamp.test',
            'password' => 'secret-password',
        ]);

        $this->post(route('admin.login.store'), [
            'email'    => 'admin@webcamp.test',
            'password' => 'secret-password',
        ]);

        $this->assertDatabaseHas('audit_logs', ['action' => 'admin.login']);
    }
}
