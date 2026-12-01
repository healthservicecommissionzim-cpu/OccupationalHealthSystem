<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;

class SitemapController extends Controller
{
    /**
     * Generate and return the sitemap.xml
     */
    public function index(): Response
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Define public pages with their priority and change frequency
        $pages = [
            ['url' => route('welcome'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['url' => route('privacy-policy'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['url' => route('terms'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['url' => route('incidents.create'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['url' => route('incidents.track'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['url' => route('first_aid.token_form'), 'priority' => '0.7', 'changefreq' => 'daily'],
            ['url' => route('register'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => route('login'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['url' => route('password.request'), 'priority' => '0.6', 'changefreq' => 'monthly'],
        ];

        foreach ($pages as $page) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . htmlspecialchars($page['url']) . '</loc>';
            $sitemap .= '<lastmod>' . date('Y-m-d') . '</lastmod>';
            $sitemap .= '<changefreq>' . $page['changefreq'] . '</changefreq>';
            $sitemap .= '<priority>' . $page['priority'] . '</priority>';
            $sitemap .= '</url>';
        }

        $sitemap .= '</urlset>';

        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Generate and return robots.txt
     */
    public function robots(): Response
    {
        $robots = "# HSC Occupational Health System - Robots.txt\n\n";
        $robots .= "User-agent: *\n";
        
        // Allow public pages
        $robots .= "Allow: /\n";
        $robots .= "Allow: /incidents/create\n";
        $robots .= "Allow: /incidents/track\n";
        $robots .= "Allow: /first-aid/token\n";
        $robots .= "Allow: /register\n";
        $robots .= "Allow: /login\n";
        $robots .= "Allow: /privacy-policy\n";
        $robots .= "Allow: /terms\n\n";
        
        // Disallow authenticated and sensitive areas
        $robots .= "Disallow: /dashboard*\n";
        $robots .= "Disallow: /dashboards/*\n";
        $robots .= "Disallow: /hr/*\n";
        $robots .= "Disallow: /supervisor/*\n";
        $robots .= "Disallow: /medical-board/*\n";
        $robots .= "Disallow: /pmd/*\n";
        $robots .= "Disallow: /executive/*\n";
        $robots .= "Disallow: /system/*\n";
        $robots .= "Disallow: /security/*\n";
        $robots .= "Disallow: /user-approval/*\n";
        $robots .= "Disallow: /api/*\n";
        $robots .= "Disallow: /profile\n";
        $robots .= "Disallow: /logout\n";
        $robots .= "Disallow: /password/change\n";
        $robots .= "Disallow: /reset-password/*\n\n";
        
        // Sitemap location
        $robots .= "Sitemap: " . route('sitemap') . "\n";

        return response($robots, 200)
            ->header('Content-Type', 'text/plain');
    }
}
