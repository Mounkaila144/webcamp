<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_returns_200(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_landing_displays_slogan(): void
    {
        $this->get('/')
            ->assertSee('CODEZ')
            ->assertSee('INNOVEZ')
            ->assertSee('GAGNEZ');
    }

    public function test_landing_displays_prize_amounts_and_bons_disclaimer(): void
    {
        $this->get('/')
            ->assertSee('600&nbsp;000 FCFA', false)
            ->assertSee('400&nbsp;000 FCFA', false)
            ->assertSee('200&nbsp;000 FCFA', false)
            ->assertSee('bons de formation');
    }

    public function test_landing_links_to_registration(): void
    {
        $this->get('/')->assertSee(route('registration.create'));
    }

    public function test_landing_has_phone_link(): void
    {
        $this->get('/')->assertSee('tel:+22770212112');
    }
}
