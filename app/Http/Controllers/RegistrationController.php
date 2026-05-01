<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterCandidateRequest;
use App\Services\Registration\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(private readonly RegistrationService $service)
    {
    }

    public function create(): View
    {
        return view('registration.form', [
            'universities' => $this->knownUniversities(),
            'studyLevels'  => ['L1', 'L2', 'L3', 'M1', 'M2', 'autre'],
        ]);
    }

    public function store(RegisterCandidateRequest $request): RedirectResponse
    {
        $result = $this->service->register($request);

        if (! $result->isNew) {
            return redirect()
                ->route('candidate.profile', $result->candidate->slug)
                ->with('status', 'Tu es déjà inscrit·e — voici ton profil.');
        }

        return redirect()->route('registration.confirmation', $result->candidate->slug);
    }

    /**
     * @return array<int, string>
     */
    private function knownUniversities(): array
    {
        return [
            'Université Abdou Moumouni de Niamey',
            'Université Dan Dicko Dankoulodo de Maradi',
            'Université de Tahoua',
            'Université de Zinder',
            'Université Boubakar Bâ de Tillabéri',
            'ESCAE Niger',
            'ESGC Niger',
            'IUT Niamey',
            'École 2iE',
            'Autre',
        ];
    }
}
