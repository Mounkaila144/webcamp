<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class LandingController extends Controller
{
    public function show(): Response
    {
        return response()
            ->view('landing')
            ->setPublic()
            ->setMaxAge(60)
            ->setSharedMaxAge(600);
    }
}
