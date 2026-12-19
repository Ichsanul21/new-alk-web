<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        return response()->view('seo.sitemap-index', [
            'sitemaps' => [
                ['loc' => route('sitemap.pages'), 'lastmod' => now()->toAtomString()],
                ['loc' => route('sitemap.articles'), 'lastmod' => now()->toAtomString()],
                ['loc' => route('sitemap.projects'), 'lastmod' => now()->toAtomString()],
            ],
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function pages(): Response
    {
        $now = now()->toAtomString();

        $pairs = [
            ['home', 'home'],
            ['work', 'work'],
            ['insights', 'insights'],
            ['clients', 'clients'],
            ['privacy', 'privacy'],
        ];

        $urls = [];

        foreach ($pairs as [$id, $en]) {
            $idUrl = route($id);
            $enUrl = route('en.'.$en);

            $urls[] = [
                'loc' => $idUrl,
                'lastmod' => $now,
                'alternates' => ['id' => $idUrl, 'en' => $enUrl, 'x-default' => $idUrl],
            ];

            $urls[] = [
                'loc' => $enUrl,
                'lastmod' => $now,
                'alternates' => ['id' => $idUrl, 'en' => $enUrl, 'x-default' => $idUrl],
            ];
        }

        return $this->urlset($urls);
    }

    public function articles(): Response
    {
        $urls = [];

        Article::published()
            ->where('is_sample', false)
            ->ordered()
            ->get()
            ->each(function (Article $article) use (&$urls) {
                $idUrl = route('insights.show', $article->slug ?: $article->slug_en);
                $enUrl = route('en.insights.show', $article->slug_en ?: $article->slug);
                $lastmod = ($article->updated_at ?? now())->toAtomString();
                $alternates = ['id' => $idUrl, 'en' => $enUrl, 'x-default' => $idUrl];

                $urls[] = ['loc' => $idUrl, 'lastmod' => $lastmod, 'alternates' => $alternates];
                $urls[] = ['loc' => $enUrl, 'lastmod' => $lastmod, 'alternates' => $alternates];
            });

        return $this->urlset($urls);
    }

    public function projects(): Response
    {
        $urls = [];

        Project::published()
            ->where('is_sample', false)
            ->ordered()
            ->get()
            ->each(function (Project $project) use (&$urls) {
                $idUrl = route('work.show', $project->slug ?: $project->slug_en);
                $enUrl = route('en.work.show', $project->slug_en ?: $project->slug);
                $lastmod = ($project->updated_at ?? now())->toAtomString();
                $alternates = ['id' => $idUrl, 'en' => $enUrl, 'x-default' => $idUrl];

                $urls[] = ['loc' => $idUrl, 'lastmod' => $lastmod, 'alternates' => $alternates];
                $urls[] = ['loc' => $enUrl, 'lastmod' => $lastmod, 'alternates' => $alternates];
            });

        return $this->urlset($urls);
    }

    private function urlset(array $urls): Response
    {
        return response()->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
