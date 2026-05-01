<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\JsonResponse;

class CandidateCounterController extends Controller
{
    public function show(Candidate $candidate): JsonResponse
    {
        return response()
            ->json([
                'slug'  => $candidate->slug,
                'count' => $candidate->votes_count,
            ])
            ->setPublic()
            ->setMaxAge(2)
            ->setSharedMaxAge(2);
    }
}
