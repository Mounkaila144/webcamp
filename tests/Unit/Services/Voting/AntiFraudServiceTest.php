<?php

namespace Tests\Unit\Services\Voting;

use App\Models\BlockedIp;
use App\Models\Candidate;
use App\Models\Vote;
use App\Services\Voting\AntiFraudService;
use App\Services\Voting\Hasher;
use App\Services\Voting\TurnstileVerifier;
use App\Services\Voting\VoteDecision;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class AntiFraudServiceTest extends TestCase
{
    use RefreshDatabase;

    private function service(?TurnstileVerifier $verifier = null): AntiFraudService
    {
        return new AntiFraudService($verifier ?? new TurnstileVerifier);
    }

    private function request(string $userAgent = 'Mozilla/5.0', array $body = []): Request
    {
        $req = Request::create('/p/whatever/vote', 'POST', $body);
        $req->headers->set('User-Agent', $userAgent);
        $req->server->set('REMOTE_ADDR', '203.0.113.10');
        return $req;
    }

    public function test_clean_request_returns_valid(): void
    {
        $candidate = Candidate::factory()->validated()->create();

        $decision = $this->service()->evaluate($candidate, '203.0.113.1', null, $this->request());

        $this->assertSame(VoteDecision::STATUS_VALID, $decision->status);
    }

    public function test_blocked_ip_rejected(): void
    {
        $candidate = Candidate::factory()->validated()->create();
        $ip = '203.0.113.2';
        BlockedIp::create([
            'ip_hash'    => Hasher::hash($ip),
            'reason'     => 'manual',
            'expires_at' => now()->addHour(),
        ]);

        $decision = $this->service()->evaluate($candidate, $ip, null, $this->request());

        $this->assertSame(VoteDecision::STATUS_REJECTED, $decision->status);
        $this->assertSame('ip_blocked', $decision->reason);
    }

    public function test_duplicate_within_24h_rejected(): void
    {
        $candidate = Candidate::factory()->validated()->create();
        $ip = '203.0.113.3';

        Vote::create([
            'candidate_id' => $candidate->id,
            'voter_ip'     => Hasher::hash($ip),
            'status'       => Vote::STATUS_VALID,
            'created_at'   => now()->subHours(2),
        ]);

        $decision = $this->service()->evaluate($candidate, $ip, null, $this->request());

        $this->assertSame(VoteDecision::STATUS_DUPLICATE, $decision->status);
        $this->assertStringContainsString('Reviens dans', $decision->message);
    }

    public function test_rate_limit_global_rejected_and_blocks_ip(): void
    {
        $target = Candidate::factory()->validated()->create();
        $other  = Candidate::factory()->validated()->create();
        $ip     = '203.0.113.4';
        $ipHash = Hasher::hash($ip);

        // 31 valid votes from the same IP for *another* candidate within the last minute
        // — past the global IP rate-limit threshold (>30). The target has no prior vote
        // so the duplicate-check (step 2) does not short-circuit.
        for ($i = 0; $i < 31; $i++) {
            Vote::create([
                'candidate_id' => $other->id,
                'voter_ip'     => $ipHash,
                'status'       => Vote::STATUS_VALID,
                'created_at'   => now()->subSeconds(10),
            ]);
        }

        $decision = $this->service()->evaluate($target, $ip, null, $this->request());

        $this->assertSame(VoteDecision::STATUS_REJECTED, $decision->status);
        $this->assertSame('rate_limit', $decision->reason);
        $this->assertDatabaseHas('blocked_ips', ['ip_hash' => $ipHash, 'reason' => 'rate_limit_burst']);
    }

    public function test_rate_limit_triggers_captcha_above_15(): void
    {
        $target = Candidate::factory()->validated()->create();
        $other  = Candidate::factory()->validated()->create();
        $ip     = '203.0.113.5';
        $ipHash = Hasher::hash($ip);

        for ($i = 0; $i < 17; $i++) {
            Vote::create([
                'candidate_id' => $other->id,
                'voter_ip'     => $ipHash,
                'status'       => Vote::STATUS_VALID,
                'created_at'   => now()->subSeconds(10),
            ]);
        }

        config()->set('services.turnstile.enabled', true);

        $decision = $this->service()->evaluate($target, $ip, null, $this->request());

        $this->assertSame(VoteDecision::STATUS_REQUIRES_CAPTCHA, $decision->status);
    }

    public function test_suspicious_user_agent_triggers_captcha(): void
    {
        $candidate = Candidate::factory()->validated()->create();
        config()->set('services.turnstile.enabled', true);

        $decision = $this->service()->evaluate(
            $candidate,
            '203.0.113.6',
            null,
            $this->request('python-requests/2.31.0'),
        );

        $this->assertSame(VoteDecision::STATUS_REQUIRES_CAPTCHA, $decision->status);
    }

    public function test_candidate_under_attack_triggers_global_captcha(): void
    {
        $candidate = Candidate::factory()->validated()->create();

        for ($i = 0; $i < 201; $i++) {
            Vote::create([
                'candidate_id' => $candidate->id,
                'voter_ip'     => Hasher::hash('192.0.2.' . ($i % 254)),
                'status'       => Vote::STATUS_VALID,
                'created_at'   => now()->subSeconds(20),
            ]);
        }

        config()->set('services.turnstile.enabled', true);

        $decision = $this->service()->evaluate(
            $candidate,
            '203.0.113.7',
            null,
            $this->request(),
        );

        $this->assertSame(VoteDecision::STATUS_REQUIRES_CAPTCHA, $decision->status);
    }

    public function test_invalid_captcha_rejects_vote(): void
    {
        $candidate = Candidate::factory()->validated()->create();
        config()->set('services.turnstile.enabled', true);

        $request = $this->request('python-requests/2.31.0', [
            'cf-turnstile-response' => 'invalid-token',
        ]);

        $verifier = new class extends TurnstileVerifier {
            public function verify(Request $request): bool { return false; }
        };

        $decision = $this->service($verifier)->evaluate(
            $candidate,
            '203.0.113.8',
            null,
            $request,
        );

        $this->assertSame(VoteDecision::STATUS_REJECTED, $decision->status);
        $this->assertSame('captcha_failed', $decision->reason);
    }

    public function test_valid_captcha_allows_vote(): void
    {
        $candidate = Candidate::factory()->validated()->create();
        config()->set('services.turnstile.enabled', true);

        $request = $this->request('python-requests/2.31.0', [
            'cf-turnstile-response' => 'valid-token',
        ]);

        $verifier = new class extends TurnstileVerifier {
            public function verify(Request $request): bool { return true; }
        };

        $decision = $this->service($verifier)->evaluate(
            $candidate,
            '203.0.113.9',
            null,
            $request,
        );

        $this->assertSame(VoteDecision::STATUS_VALID, $decision->status);
    }
}
