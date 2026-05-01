<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_users_seeder_creates_five_admins(): void
    {
        Artisan::call('db:seed', ['--class' => 'AdminUsersSeeder']);

        $this->assertSame(5, AdminUser::count());
        $this->assertSame(1, AdminUser::where('role', 'superadmin')->count());
        $this->assertSame(4, AdminUser::where('role', 'admin')->count());
    }

    public function test_admin_users_seeder_is_idempotent(): void
    {
        Artisan::call('db:seed', ['--class' => 'AdminUsersSeeder']);
        Artisan::call('db:seed', ['--class' => 'AdminUsersSeeder']);

        $this->assertSame(5, AdminUser::count());
    }

    public function test_admin_passwords_are_hashed(): void
    {
        Artisan::call('db:seed', ['--class' => 'AdminUsersSeeder']);

        $admin = AdminUser::first();
        $this->assertNotEmpty($admin->password);
        $this->assertStringStartsWith('$2y$', $admin->password, 'Password should be bcrypt-hashed');
        $this->assertFalse(Hash::check('password', $admin->password));
    }

    public function test_settings_seeder_inserts_defaults(): void
    {
        Artisan::call('db:seed', ['--class' => 'SettingsSeeder']);

        $keys = DB::table('settings')->pluck('key')->all();

        foreach (['registrations_open', 'captcha_threshold_votes_per_min', 'vote_window_hours', 'max_registrations', 'whatsapp_template_registered'] as $expected) {
            $this->assertContains($expected, $keys, "Missing setting [$expected]");
        }
    }

    public function test_settings_seeder_is_idempotent(): void
    {
        Artisan::call('db:seed', ['--class' => 'SettingsSeeder']);
        Artisan::call('db:seed', ['--class' => 'SettingsSeeder']);

        $this->assertSame(5, DB::table('settings')->count());
    }

    public function test_full_database_seeder_runs_clean(): void
    {
        Artisan::call('db:seed');

        $this->assertSame(5, AdminUser::count());
        $this->assertSame(5, DB::table('settings')->count());
    }
}
