<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkValidateRequest;
use App\Http\Requests\Admin\RejectCandidateRequest;
use App\Models\Candidate;
use App\Services\Moderation\ModerationService;
use Illuminate\Http\RedirectResponse;

class ModerationController extends Controller
{
    public function __construct(private readonly ModerationService $service)
    {
    }

    public function validate(Candidate $candidate): RedirectResponse
    {
        $changed = $this->service->validate($candidate);

        return back()->with('status', $changed
            ? "{$candidate->full_name} a été validé·e."
            : "{$candidate->full_name} était déjà validé·e."
        );
    }

    public function reject(RejectCandidateRequest $request, Candidate $candidate): RedirectResponse
    {
        $this->service->reject($candidate, (string) $request->input('reason'));

        return back()->with('status', "{$candidate->full_name} rejeté·e.");
    }

    public function requestPhoto(Candidate $candidate): RedirectResponse
    {
        $this->service->requestPhoto($candidate);

        return back()->with('status', 'Photo redemandée à ' . $candidate->full_name . '.');
    }

    public function bulkValidate(BulkValidateRequest $request): RedirectResponse
    {
        $result = $this->service->bulkValidate($request->validated()['candidate_ids']);

        $message = sprintf(
            '%d candidat(s) validé(s), %d ignoré(s) (déjà validé·e·s).',
            $result['validated'],
            $result['skipped'],
        );

        return back()->with('status', $message);
    }
}
