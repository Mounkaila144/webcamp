<?php

namespace App\Services\Voting;

use App\Models\Candidate;
use App\Models\Vote;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class VotingService
{
    public function __construct(
        private readonly AntiFraudService $antiFraud,
        private readonly AuditLogger $audit,
    ) {
    }

    public function vote(Candidate $candidate, Request $request): VoteResult
    {
        $ip          = (string) $request->ip();
        $ipHash      = Hasher::hash($ip);
        $fingerprint = $this->fingerprint($request);
        $userAgent   = $this->userAgentHash($request);

        $decision = $this->antiFraud->evaluate($candidate, $ip, $fingerprint, $request);

        if ($decision->status === VoteDecision::STATUS_REQUIRES_CAPTCHA) {
            return new VoteResult(
                status: VoteDecision::STATUS_REQUIRES_CAPTCHA,
                count: $candidate->votes_count,
                message: 'Vérification anti-bot requise.',
            );
        }

        $count = DB::transaction(function () use ($candidate, $ipHash, $fingerprint, $userAgent, $decision) {
            $voteStatus = $this->mapDecisionToVoteStatus($decision->status);

            Vote::create([
                'candidate_id'      => $candidate->id,
                'voter_ip'          => $ipHash,
                'voter_fingerprint' => $fingerprint,
                'user_agent_hash'   => $userAgent,
                'status'            => $voteStatus,
                'removal_reason'    => null,
            ]);

            if ($decision->isValid()) {
                $candidate->increment('votes_count');
                $candidate->refresh();
            }

            return $candidate->votes_count;
        });

        $this->audit->record(
            action: 'vote.' . $decision->status,
            subject: $candidate,
            payload: ['reason' => $decision->reason],
            ipAddress: $ip,
        );

        if ($decision->isValid()) {
            Cache::forget('leaderboard:top:50');
        }

        return new VoteResult(
            status: $decision->status,
            count: $count,
            message: $decision->message,
            reason: $decision->reason,
        );
    }

    private function fingerprint(Request $request): ?string
    {
        $raw = (string) $request->input('fingerprint', '');
        if ($raw === '') {
            return null;
        }
        return substr(Hasher::hash($raw), 0, 64);
    }

    private function userAgentHash(Request $request): ?string
    {
        $ua = (string) $request->userAgent();
        if ($ua === '') {
            return null;
        }
        return substr(Hasher::hash($ua), 0, 64);
    }

    private function mapDecisionToVoteStatus(string $decisionStatus): string
    {
        return match ($decisionStatus) {
            VoteDecision::STATUS_VALID     => Vote::STATUS_VALID,
            VoteDecision::STATUS_DUPLICATE => Vote::STATUS_DUPLICATE,
            default                        => Vote::STATUS_REJECTED,
        };
    }
}
