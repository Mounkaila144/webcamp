<?php

namespace App\Services\Voting;

use App\Models\BlockedIp;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Http\Request;

class AntiFraudService
{
    public function __construct(private readonly TurnstileVerifier $captcha)
    {
    }

    public function evaluate(Candidate $candidate, string $ip, ?string $fingerprint, Request $request): VoteDecision
    {
        $ipHash = Hasher::hash($ip);

        if ($this->isIpBlocked($ipHash)) {
            return VoteDecision::rejected('ip_blocked', 'Cette IP est temporairement bloquée.');
        }

        if ($this->hasVotedForCandidateRecently($candidate->id, $ipHash, $hoursAgo)) {
            $hoursLeft = max(1, (int) config('anti-fraud.duplicate_window_hours') - $hoursAgo);
            return VoteDecision::duplicate(
                "Tu as déjà voté pour ce candidat. Reviens dans {$hoursLeft}h.",
            );
        }

        $globalRate = $this->countVotesByIpInLastMinute($ipHash);
        $rejectThreshold  = (int) config('anti-fraud.ip_rate_limit.reject_threshold_per_minute');
        $captchaThreshold = (int) config('anti-fraud.ip_rate_limit.captcha_threshold_per_minute');

        if ($globalRate > $rejectThreshold) {
            $this->autoBlockIp(
                $ipHash,
                (int) config('anti-fraud.ip_rate_limit.auto_block_duration_minutes'),
                'rate_limit_burst',
            );
            return VoteDecision::rejected('rate_limit', 'Trop de tentatives. Réessaie plus tard.');
        }

        $needsCaptcha = $globalRate > $captchaThreshold || $this->isSuspiciousAgent($request);

        if (! $needsCaptcha && $this->candidateUnderAttack($candidate->id)) {
            $needsCaptcha = true;
        }

        if ($needsCaptcha) {
            if (! $this->captcha->verify($request)) {
                if ($request->filled('cf-turnstile-response') || $request->filled('captcha_token')) {
                    return VoteDecision::rejected('captcha_failed', 'Captcha invalide.');
                }
                return VoteDecision::requiresCaptcha();
            }
        }

        return VoteDecision::valid();
    }

    public function autoBlockIp(string $ipHash, int $durationMinutes, string $reason): void
    {
        BlockedIp::query()->updateOrCreate(
            ['ip_hash' => $ipHash],
            [
                'reason'     => $reason,
                'expires_at' => now()->addMinutes($durationMinutes),
            ],
        );
    }

    private function isIpBlocked(string $ipHash): bool
    {
        return BlockedIp::query()
            ->where('ip_hash', $ipHash)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    private function hasVotedForCandidateRecently(int $candidateId, string $ipHash, ?int &$hoursAgo): bool
    {
        $window = (int) config('anti-fraud.duplicate_window_hours');

        $vote = Vote::query()
            ->where('candidate_id', $candidateId)
            ->where('voter_ip', $ipHash)
            ->where('status', Vote::STATUS_VALID)
            ->where('created_at', '>', now()->subHours($window))
            ->orderByDesc('created_at')
            ->first();

        if ($vote === null) {
            $hoursAgo = null;
            return false;
        }

        $hoursAgo = (int) $vote->created_at->diffInHours(now());
        return true;
    }

    private function countVotesByIpInLastMinute(string $ipHash): int
    {
        return Vote::query()
            ->where('voter_ip', $ipHash)
            ->where('created_at', '>', now()->subMinute())
            ->count();
    }

    private function candidateUnderAttack(int $candidateId): bool
    {
        $threshold = (int) config('anti-fraud.candidate_under_attack.votes_per_minute_threshold');

        return Vote::query()
            ->where('candidate_id', $candidateId)
            ->where('created_at', '>', now()->subMinute())
            ->count() > $threshold;
    }

    private function isSuspiciousAgent(Request $request): bool
    {
        $userAgent = (string) $request->userAgent();

        if ($userAgent === '') {
            return true;
        }

        foreach ((array) config('anti-fraud.suspicious_user_agents') as $pattern) {
            if (preg_match($pattern, $userAgent)) {
                return true;
            }
        }

        return false;
    }
}
