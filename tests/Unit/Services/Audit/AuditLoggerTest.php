<?php

namespace Tests\Unit\Services\Audit;

use App\Models\AdminUser;
use App\Models\AuditLog;
use App\Models\Candidate;
use App\Services\Audit\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class AuditLoggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_records_action_with_subject_and_payload(): void
    {
        $candidate = Candidate::factory()->create();

        $log = app(AuditLogger::class)->record(
            action: 'candidate.validated',
            subject: $candidate,
            payload: ['note' => 'manual validation'],
        );

        $this->assertSame('candidate.validated', $log->action);
        $this->assertSame('Candidate', $log->subject_type);
        $this->assertSame($candidate->id, $log->subject_id);
        $this->assertSame(['note' => 'manual validation'], $log->payload);
    }

    public function test_records_admin_id_when_authenticated(): void
    {
        $admin = AdminUser::factory()->create();
        $this->actingAs($admin, 'admin');

        $log = app(AuditLogger::class)->record('admin.action');

        $this->assertSame($admin->id, $log->admin_id);
    }

    public function test_audit_log_cannot_be_updated(): void
    {
        $log = app(AuditLogger::class)->record('test.action');

        $this->expectException(RuntimeException::class);
        $log->update(['action' => 'tampered']);
    }

    public function test_audit_log_cannot_be_deleted(): void
    {
        $log = app(AuditLogger::class)->record('test.action');

        $this->expectException(RuntimeException::class);
        $log->delete();
    }
}
