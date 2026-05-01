<?php

namespace App\Services\Ranking;

use App\Models\Candidate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class RankingService
{
    public const CACHE_KEY    = 'leaderboard:top:50';
    public const CACHE_TTL    = 30;
    public const DEFAULT_TOP  = 50;

    /**
     * @return Collection<int, Candidate>
     */
    public function topValidated(int $limit = self::DEFAULT_TOP): Collection
    {
        if ($limit !== self::DEFAULT_TOP) {
            return $this->query($limit);
        }

        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn () => $this->query($limit));
    }

    public function positionFor(Candidate $candidate): ?int
    {
        if ($candidate->status !== Candidate::STATUS_VALIDATED) {
            return null;
        }

        $position = Candidate::query()
            ->where('status', Candidate::STATUS_VALIDATED)
            ->where(function ($q) use ($candidate) {
                $q->where('votes_count', '>', $candidate->votes_count)
                    ->orWhere(function ($q2) use ($candidate) {
                        $q2->where('votes_count', $candidate->votes_count)
                            ->where('id', '<', $candidate->id);
                    });
            })
            ->count();

        return $position + 1;
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function query(int $limit): Collection
    {
        return Candidate::query()
            ->where('status', Candidate::STATUS_VALIDATED)
            ->orderByDesc('votes_count')
            ->orderBy('id')
            ->limit($limit)
            ->get(['id', 'slug', 'first_name', 'last_name', 'university', 'photo_path', 'votes_count']);
    }
}
