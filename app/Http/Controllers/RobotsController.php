<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $policy = site_setting()?->ai_crawler_policy ?: 'allow_all';
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /preview',
            '',
        ];

        $agents = match ($policy) {
            'search_only' => config('seo.crawlers.training', []),
            'block_all' => array_merge(
                config('seo.crawlers.training', []),
                config('seo.crawlers.assistants', []),
            ),
            default => [],
        };

        foreach ($agents as $agent) {
            $lines[] = 'User-agent: '.$agent;
            $lines[] = 'Disallow: /';
            $lines[] = '';
        }

        $lines[] = 'Sitemap: '.url('/sitemap.xml');
        $lines[] = '';

        return response(implode("\n", $lines))->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
