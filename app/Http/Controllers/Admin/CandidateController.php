<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'status'     => ['nullable', 'in:all,pending,validated,rejected'],
            'university' => ['nullable', 'string', 'max:120'],
            'q'          => ['nullable', 'string', 'max:120'],
            'sort'       => ['nullable', 'in:latest,votes,university'],
        ]);

        $status     = (string) $request->input('status', 'all');
        $university = (string) $request->input('university', '');
        $search     = (string) $request->input('q', '');
        $sort       = (string) $request->input('sort', 'latest');

        $query = Candidate::query();

        if ($status !== 'all' && $status !== '') {
            $query->where('status', $status);
        }

        if ($university !== '') {
            $query->where('university', $university);
        }

        if ($search !== '') {
            $needle = '%' . $search . '%';
            $query->where(function ($q) use ($needle) {
                $q->where('first_name', 'like', $needle)
                    ->orWhere('last_name', 'like', $needle)
                    ->orWhere('email', 'like', $needle)
                    ->orWhere('phone', 'like', $needle);
            });
        }

        match ($sort) {
            'votes'      => $query->orderByDesc('votes_count'),
            'university' => $query->orderBy('university')->orderByDesc('created_at'),
            default      => $query->orderByDesc('created_at'),
        };

        /** @var LengthAwarePaginator $candidates */
        $candidates = $query->paginate(25)->withQueryString();

        $universities = Candidate::query()
            ->select('university')
            ->groupBy('university')
            ->orderBy('university')
            ->pluck('university');

        return view('admin.candidates.index', [
            'candidates'   => $candidates,
            'universities' => $universities,
            'filters'      => compact('status', 'university', 'search', 'sort'),
        ]);
    }

    public function show(Candidate $candidate): View
    {
        $candidate->load(['votes' => fn ($q) => $q->latest('created_at')->limit(50)]);

        return view('admin.candidates.show', [
            'candidate' => $candidate,
        ]);
    }
}
