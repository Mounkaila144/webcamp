<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Support\PhoneNumberNiger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileRecoveryController extends Controller
{
    public function show(): View
    {
        return view('registration.recover');
    }

    public function lookup(Request $request): RedirectResponse
    {
        $request->validate([
            'identifier' => ['required', 'string', 'max:120'],
        ]);

        $identifier = trim((string) $request->input('identifier'));
        $email      = mb_strtolower($identifier);
        $phone      = PhoneNumberNiger::normalize($identifier);

        $candidate = Candidate::query()
            ->where(function ($q) use ($email, $phone) {
                $q->where('email', $email);
                if ($phone !== null) {
                    $q->orWhere('phone', $phone);
                }
            })
            ->first();

        if ($candidate === null) {
            return back()
                ->withInput()
                ->with('error', 'Aucun profil trouvé pour cet identifiant.');
        }

        return redirect()
            ->route('candidate.profile', $candidate->slug)
            ->with('status', 'Voici ton profil.');
    }
}
