<?php

namespace Tests\Feature\Admin;

use App\Jobs\SendWhatsAppNotification;
use App\Models\AdminUser;
use App\Models\Candidate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class ModerationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): AdminUser
    {
        return AdminUser::factory()->create();
    }

    public function test_unauthenticated_cannot_moderate(): void
    {
        $candidate = Candidate::factory()->create();

        $this->post(route('admin.candidates.validate', $candidate))
            ->assertRedirect(route('admin.login'));
    }

    public function test_validate_changes_status_and_dispatches_whatsapp(): void
    {
        Bus::fake();

        $candidate = Candidate::factory()->create(['status' => Candidate::STATUS_PENDING]);

        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.candidates.validate', $candidate))
            ->assertRedirect();

        $this->assertSame(Candidate::STATUS_VALIDATED, $candidate->fresh()->status);
        Bus::assertDispatched(SendWhatsAppNotification::class);
        $this->assertDatabaseHas('audit_logs', ['action' => 'candidate.validated']);
    }

    public function test_reject_requires_reason(): void
    {
        $candidate = Candidate::factory()->create();

        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.candidates.reject', $candidate), ['reason' => 'no'])
            ->assertSessionHasErrors('reason');
    }

    public function test_reject_stores_reason(): void
    {
        Bus::fake();

        $candidate = Candidate::factory()->create();

        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.candidates.reject', $candidate), [
                'reason' => 'photo non conforme aux règles',
            ])
            ->assertRedirect();

        $candidate->refresh();
        $this->assertSame(Candidate::STATUS_REJECTED, $candidate->status);
        $this->assertSame('photo non conforme aux règles', $candidate->rejected_reason);
        $this->assertDatabaseHas('audit_logs', ['action' => 'candidate.rejected']);
    }

    public function test_request_photo_resets_to_pending(): void
    {
        Bus::fake();

        $candidate = Candidate::factory()->validated()->create();

        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.candidates.request-photo', $candidate))
            ->assertRedirect();

        $this->assertSame(Candidate::STATUS_PENDING, $candidate->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'candidate.photo_requested_again']);
    }

    public function test_bulk_validate_validates_pending_candidates(): void
    {
        Bus::fake();

        $admin   = $this->admin();
        $pending = Candidate::factory()->count(3)->create(['status' => Candidate::STATUS_PENDING]);
        $alreadyValidated = Candidate::factory()->validated()->create();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.candidates.bulk-validate'), [
                'candidate_ids' => [...$pending->pluck('id')->all(), $alreadyValidated->id],
            ])
            ->assertRedirect();

        foreach ($pending as $c) {
            $this->assertSame(Candidate::STATUS_VALIDATED, $c->fresh()->status);
        }

        // Bulk audits validated 3, skipped 1 → only 3 audit rows for candidate.validated
        $this->assertSame(3, \App\Models\AuditLog::where('action', 'candidate.validated')->count());
    }

    public function test_bulk_validate_rejects_too_many(): void
    {
        $admin = $this->admin();
        $ids = array_fill(0, 101, 1);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.candidates.bulk-validate'), ['candidate_ids' => $ids])
            ->assertSessionHasErrors('candidate_ids');
    }
}
