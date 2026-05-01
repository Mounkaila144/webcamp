<?php

namespace Tests\Feature\Admin;

use App\Models\AdminUser;
use App\Models\Candidate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportCsvTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_cannot_export(): void
    {
        $this->get(route('admin.export.csv'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_csv_contains_validated_only_with_bom(): void
    {
        $admin = AdminUser::factory()->create();
        $validated = Candidate::factory()->validated()->create([
            'first_name' => 'Aïcha',
            'last_name'  => 'Kané',
        ]);
        Candidate::factory()->create(['status' => Candidate::STATUS_PENDING, 'first_name' => 'Pending']);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.export.csv'));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=utf-8');

        $body = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $body, 'BOM should be present for Excel');
        $this->assertStringContainsString('Aïcha', $body);
        $this->assertStringContainsString('Kané', $body);
        $this->assertStringNotContainsString('Pending', $body);
    }

    public function test_audit_log_created(): void
    {
        $admin = AdminUser::factory()->create();
        Candidate::factory()->validated()->create();

        $this->actingAs($admin, 'admin')->get(route('admin.export.csv'))->assertOk()->streamedContent();

        $this->assertDatabaseHas('audit_logs', ['action' => 'export.csv.generated']);
    }
}
