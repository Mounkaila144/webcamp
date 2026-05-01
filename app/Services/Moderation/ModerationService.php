<?php

namespace App\Services\Moderation;

use App\Jobs\SendWhatsAppNotification;
use App\Models\Candidate;
use App\Notifications\CandidateRejected;
use App\Notifications\CandidateValidated;
use App\Notifications\PhotoRequestedAgain;
use App\Notifications\WhatsAppNotification;
use App\Services\Audit\AuditLogger;
use App\Services\Templates\WhatsAppTemplateRenderer;
use Illuminate\Support\Facades\Cache;

class ModerationService
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly WhatsAppTemplateRenderer $renderer,
    ) {
    }

    public function validate(Candidate $candidate): bool
    {
        if ($candidate->status === Candidate::STATUS_VALIDATED) {
            return false;
        }

        $candidate->forceFill([
            'status'          => Candidate::STATUS_VALIDATED,
            'rejected_reason' => null,
        ])->save();

        Cache::forget('leaderboard:top:50');
        $this->dispatchNotification(new CandidateValidated($candidate));
        $this->audit->record('candidate.validated', $candidate);

        return true;
    }

    public function reject(Candidate $candidate, string $reason): void
    {
        $candidate->forceFill([
            'status'          => Candidate::STATUS_REJECTED,
            'rejected_reason' => $reason,
        ])->save();

        Cache::forget('leaderboard:top:50');
        $this->dispatchNotification(new CandidateRejected($candidate));
        $this->audit->record('candidate.rejected', $candidate, ['reason' => $reason]);
    }

    public function requestPhoto(Candidate $candidate): void
    {
        $candidate->forceFill([
            'status' => Candidate::STATUS_PENDING,
        ])->save();

        $this->dispatchNotification(new PhotoRequestedAgain($candidate));
        $this->audit->record('candidate.photo_requested_again', $candidate);
    }

    /**
     * @return array{validated: int, skipped: int}
     */
    public function bulkValidate(array $candidateIds): array
    {
        $validated = 0;
        $skipped   = 0;

        Candidate::query()
            ->whereIn('id', $candidateIds)
            ->chunkById(20, function ($chunk) use (&$validated, &$skipped) {
                foreach ($chunk as $candidate) {
                    if ($this->validate($candidate)) {
                        $validated++;
                    } else {
                        $skipped++;
                    }
                }
            });

        return ['validated' => $validated, 'skipped' => $skipped];
    }

    private function dispatchNotification(WhatsAppNotification $notification): void
    {
        $message = $notification->toMessage($this->renderer);
        SendWhatsAppNotification::dispatch($message)->afterCommit();
    }
}
