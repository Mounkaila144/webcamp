<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Services\Ranking\RankingService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RankingController extends Controller
{
    public function __construct(private readonly RankingService $ranking)
    {
    }

    public function index(Request $request): Response
    {
        $top         = $this->ranking->topValidated();
        $highlighted = null;

        if ($request->filled('me')) {
            $highlighted = Candidate::query()
                ->where('slug', (string) $request->query('me'))
                ->where('status', Candidate::STATUS_VALIDATED)
                ->first();
        }

        $highlightedPosition = $highlighted ? $this->ranking->positionFor($highlighted) : null;

        return response()
            ->view('ranking.index', [
                'candidates'         => $top,
                'highlighted'        => $highlighted,
                'highlightedPosition' => $highlightedPosition,
            ])
            ->setPublic()
            ->setMaxAge(15)
            ->setSharedMaxAge(30);
    }
}
