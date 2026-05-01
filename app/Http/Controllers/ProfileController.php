<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Response;

class ProfileController extends Controller
{
    public function show(Candidate $candidate): Response
    {
        return response()
            ->view('candidate.profile', ['candidate' => $candidate])
            ->setPublic()
            ->setMaxAge(30)
            ->setSharedMaxAge(60);
    }

    public function confirmation(Candidate $candidate): Response
    {
        return response()->view('registration.confirmation', ['candidate' => $candidate]);
    }
}
