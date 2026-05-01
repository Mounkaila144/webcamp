<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Services\Voting\VoteDecision;
use App\Services\Voting\VotingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class VoteController extends Controller
{
    public function __construct(private readonly VotingService $service)
    {
    }

    public function store(Request $request, Candidate $candidate): JsonResponse|RedirectResponse
    {
        if ($candidate->status === Candidate::STATUS_REJECTED) {
            throw new NotFoundHttpException;
        }

        if ($candidate->status === Candidate::STATUS_PENDING) {
            return $this->respond($request, $candidate, [
                'status'  => 'rejected',
                'count'   => $candidate->votes_count,
                'message' => 'Ce profil n\'est pas encore validé. Le vote sera ouvert prochainement.',
            ], 422);
        }

        $result = $this->service->vote($candidate, $request);

        $code = match ($result->status) {
            VoteDecision::STATUS_VALID            => 200,
            VoteDecision::STATUS_DUPLICATE        => 200,
            VoteDecision::STATUS_REQUIRES_CAPTCHA => 428,
            default                               => 422,
        };

        return $this->respond($request, $candidate, [
            'status'  => $result->status,
            'count'   => $result->count,
            'message' => $result->message,
        ], $code);
    }

    private function respond(Request $request, Candidate $candidate, array $payload, int $status): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return response()->json($payload, $status);
        }

        $flash = match ($payload['status']) {
            'valid'            => 'Vote enregistré ! Merci.',
            'duplicate'        => $payload['message'] ?? 'Tu as déjà voté.',
            'requires_captcha' => 'Vérifie que tu n\'es pas un robot puis réessaie.',
            default            => $payload['message'] ?? 'Vote refusé.',
        };

        return redirect()
            ->route('candidate.profile', $candidate->slug)
            ->with($payload['status'] === 'valid' ? 'status' : 'error', $flash);
    }
}
