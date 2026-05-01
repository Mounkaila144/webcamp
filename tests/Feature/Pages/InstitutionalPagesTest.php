<?php

namespace Tests\Feature\Pages;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InstitutionalPagesTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{0:string, 1:string}> */
    public static function pageProvider(): array
    {
        return [
            'formations' => ['/formations', 'Formations PTR Niger'],
            'conditions' => ['/conditions', 'Conditions de participation'],
            'privacy'    => ['/politique-confidentialite', 'Politique de confidentialité'],
            'legal'      => ['/mentions-legales', 'Mentions légales'],
        ];
    }

    #[DataProvider('pageProvider')]
    public function test_page_returns_200_with_expected_heading(string $path, string $heading): void
    {
        $this->get($path)
            ->assertOk()
            ->assertSee($heading);
    }
}
