<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class PageController extends Controller
{
    public function formations(): Response
    {
        return $this->renderCached('pages.formations');
    }

    public function conditions(): Response
    {
        return $this->renderCached('pages.conditions');
    }

    public function privacy(): Response
    {
        return $this->renderCached('pages.privacy');
    }

    public function legal(): Response
    {
        return $this->renderCached('pages.legal');
    }

    private function renderCached(string $view): Response
    {
        return response()
            ->view($view)
            ->setPublic()
            ->setMaxAge(300)
            ->setSharedMaxAge(3600);
    }
}
