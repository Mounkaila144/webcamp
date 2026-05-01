<?php

namespace Tests\Feature\Seo;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapAndRobotsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $body = $response->getContent();

        $this->assertStringContainsString('<?xml', $body);
        $this->assertStringContainsString('<urlset', $body);
        $this->assertStringContainsString(url('/'), $body);
        $this->assertStringContainsString(url('/classement'), $body);
        $this->assertStringNotContainsString('/p/', $body);
    }

    public function test_robots_disallows_admin_and_profiles(): void
    {
        $robotsPath = public_path('robots.txt');
        $this->assertFileExists($robotsPath);

        $contents = file_get_contents($robotsPath);
        $this->assertStringContainsString('Disallow: /admin', $contents);
        $this->assertStringContainsString('Disallow: /p/', $contents);
    }
}
