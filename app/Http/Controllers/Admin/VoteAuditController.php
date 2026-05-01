<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoveVoteRequest;
use App\Models\Candidate;
use App\Models\Vote;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VoteAuditController extends Controller
{
    public function __construct(private readonly AuditLogger $audit)
    {
    }

    public function index(Request $request): View
    {
        $request->validate([
            'status'       => ['nullable', 'in:all,valid,duplicate,rejected,removed'],
            'candidate_id' => ['nullable', 'integer'],
            'date'         => ['nullable', 'date'],
        ]);

        $query = Vote::query()->with('candidate:id,slug,first_name,last_name');

        $status = (string) $request->input('status', 'all');
        if ($status !== 'all' && $status !== '') {
            $query->where('status', $status);
        }

        if ($request->filled('candidate_id')) {
            $query->where('candidate_id', (int) $request->input('candidate_id'));
        }

        $date = (string) $request->input('date', today()->toDateString());
        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        $votes = $query->orderByDesc('created_at')->paginate(50)->withQueryString();

        return view('admin.audit.votes', [
            'votes'   => $votes,
            'filters' => compact('status', 'date'),
        ]);
    }

    public function remove(RemoveVoteRequest $request, Vote $vote): RedirectResponse
    {
        if ($vote->status === Vote::STATUS_REMOVED) {
            return back()->with('status', 'Vote déjà supprimé.');
        }

        $reason = (string) $request->input('reason');
        $admin  = Auth::guard('admin')->user();

        DB::transaction(function () use ($vote, $reason, $admin) {
            $wasValid = $vote->status === Vote::STATUS_VALID;

            $vote->forceFill([
                'status'              => Vote::STATUS_REMOVED,
                'removal_reason'      => $reason,
                'removed_by_admin_id' => $admin?->id,
                'removed_at'          => now(),
            ])->save();

            if ($wasValid) {
                $vote->candidate?->decrement('votes_count');
            }
        });

        Cache::forget('leaderboard:top:50');
        $this->audit->record('vote.removed', $vote, ['reason' => $reason]);

        return back()->with('status', 'Vote supprimé.');
    }

    public function restore(Vote $vote): RedirectResponse
    {
        if ($vote->status !== Vote::STATUS_REMOVED) {
            return back()->with('status', 'Le vote n\'est pas marqué supprimé.');
        }

        DB::transaction(function () use ($vote) {
            $vote->forceFill([
                'status'              => Vote::STATUS_VALID,
                'removal_reason'      => null,
                'removed_by_admin_id' => null,
                'removed_at'          => null,
            ])->save();

            $vote->candidate?->increment('votes_count');
        });

        Cache::forget('leaderboard:top:50');
        $this->audit->record('vote.restored', $vote);

        return back()->with('status', 'Vote restauré.');
    }
}
