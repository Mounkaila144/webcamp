<?php

namespace Tests\Feature\Admin;

use App\Jobs\WhatsAppHealthCheck;
use App\Models\AdminUser;
use App\Models\Candidate;
use App\Services\Settings\SettingsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_kpis_displayed(): void
    {
        $admin = AdminUser::factory()->create();
        Candidate::factory()->validated()->count(3)->create();
        Candidate::factory()->count(2)->create(['status' => Candidate::STATUS_PENDING]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('5')        // total candidates
            ->assertSee('À valider')
            ->assertSee('2');       // pending
    }

    public function test_alert_banner_when_whatsapp_down(): void
    {
        $admin = AdminUser::factory()->create();
        app(SettingsRepository::class)->set(WhatsAppHealthCheck::STATUS_KEY, 'down');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('indisponible');
    }

    public function test_toggle_registrations_open_works(): void
    {
        $admin = AdminUser::factory()->create();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.dashboard.toggle-registrations'))
            ->assertRedirect();

        $this->assertSame(false, app(SettingsRepository::class)->get('registrations_open'));
    }
}
