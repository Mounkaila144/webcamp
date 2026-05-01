<?php

namespace Tests\Feature\Voting;

use App\Models\Candidate;
use App\Models\Vote;
use App\Services\Voting\Hasher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoteEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_vote_increments_counter_and_creates_audit_row(): void
    {
        $candidate = Candidate::factory()->validated()->create(['votes_count' => 0]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->post(route('vote.store', $candidate->slug))
            ->assertRedirect();

        $this->assertSame(1, $candidate->fresh()->votes_count);
        $this->assertSame(1, Vote::where('candidate_id', $candidate->id)->where('status', Vote::STATUS_VALID)->count());
        $this->assertDatabaseHas('audit_logs', ['action' => 'vote.valid']);
    }

    public function test_duplicate_vote_does_not_increment(): void
    {
        $candidate = Candidate::factory()->validated()->create(['votes_count' => 0]);

        Vote::create([
            'candidate_id' => $candidate->id,
            'voter_ip'     => Hasher::hash('203.0.113.20'),
            'status'       => Vote::STATUS_VALID,
            'created_at'   => now()->subHour(),
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.20'])
            ->post(route('vote.store', $candidate->slug))
            ->assertRedirect();

        $this->assertSame(0, $candidate->fresh()->votes_count);
        $this->assertDatabaseHas('audit_logs', ['action' => 'vote.duplicate']);
    }

    public function test_vote_for_pending_candidate_rejected(): void
    {
        $candidate = Candidate::factory()->create(['status' => Candidate::STATUS_PENDING]);

        $this->post(route('vote.store', $candidate->slug))
            ->assertRedirect();

        $this->assertSame(0, $candidate->fresh()->votes_count);
    }

    public function test_vote_for_rejected_candidate_returns_404(): void
    {
        $candidate = Candidate::factory()->rejected()->create();

        $this->post(route('vote.store', $candidate->slug))
            ->assertNotFound();
    }

    public function test_json_response_for_xhr(): void
    {
        $candidate = Candidate::factory()->validated()->create(['votes_count' => 5]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.30'])
            ->postJson(route('vote.store', $candidate->slug))
            ->assertOk()
            ->assertJson([
                'status' => 'valid',
                'count'  => 6,
            ]);
    }
}
