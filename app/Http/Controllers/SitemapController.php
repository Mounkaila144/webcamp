<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function show(): Response
    {
        $urls = [
            ['loc' => url('/'),                          'changefreq' => 'daily',   'priority' => '1.0'],
            ['loc' => url('/inscription'),               'changefreq' => 'daily',   'priority' => '0.9'],
            ['loc' => url('/classement'),                'changefreq' => 'hourly',  'priority' => '0.8'],
            ['loc' => url('/formations'),                'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => url('/conditions'),                'changefreq' => 'monthly', 'priority' => '0.4'],
            ['loc' => url('/politique-confidentialite'), 'changefreq' => 'monthly', 'priority' => '0.3'],
            ['loc' => url('/mentions-legales'),          'changefreq' => 'monthly', 'priority' => '0.3'],
        ];

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc']) . "</loc>\n";
            $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$u['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>' . "\n";

        return response($xml, 200, [
            'Content-Type'  => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
