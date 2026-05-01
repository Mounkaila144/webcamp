<?php

namespace Tests\Feature\Admin;

use App\Models\AdminUser;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoteAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_remove_vote_decrements_counter(): void
    {
        $admin     = AdminUser::factory()->create();
        $candidate = Candidate::factory()->validated()->create(['votes_count' => 5]);
        $vote      = Vote::create([
            'candidate_id' => $candidate->id,
            'voter_ip'     => str_repeat('a', 64),
            'status'       => Vote::STATUS_VALID,
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.audit.votes.remove', $vote), ['reason' => 'fraud confirmé'])
            ->assertRedirect();

        $this->assertSame(4, $candidate->fresh()->votes_count);
        $this->assertSame(Vote::STATUS_REMOVED, $vote->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'vote.removed']);
    }

    public function test_remove_requires_reason(): void
    {
        $admin     = AdminUser::factory()->create();
        $candidate = Candidate::factory()->validated()->create();
        $vote      = Vote::create([
            'candidate_id' => $candidate->id,
            'voter_ip'     => str_repeat('a', 64),
            'status'       => Vote::STATUS_VALID,
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.audit.votes.remove', $vote), ['reason' => 'no'])
            ->assertSessionHasErrors('reason');
    }

    public function test_restore_vote_increments_counter(): void
    {
        $admin     = AdminUser::factory()->create();
        $candidate = Candidate::factory()->validated()->create(['votes_count' => 3]);
        $vote      = Vote::create([
            'candidate_id'        => $candidate->id,
            'voter_ip'            => str_repeat('a', 64),
            'status'              => Vote::STATUS_REMOVED,
            'removal_reason'      => 'erreur',
            'removed_by_admin_id' => $admin->id,
            'removed_at'          => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.audit.votes.restore', $vote))
            ->assertRedirect();

        $this->assertSame(4, $candidate->fresh()->votes_count);
        $this->assertSame(Vote::STATUS_VALID, $vote->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'vote.restored']);
    }
}
