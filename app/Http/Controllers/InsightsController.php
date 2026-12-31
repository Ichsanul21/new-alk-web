<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class InsightsController extends Controller
{
    public function __invoke(): View
    {
        $articles = Article::published()->with('category')->ordered()->get();

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => __('site.insights.heading'),
            'description' => __('site.meta.insights_description'),
            'url' => lroute('insights'),
            'inLanguage' => current_locale_is_en() ? 'en' : 'id',
        ];

        if ($articles->isNotEmpty()) {
            $schema['mainEntity'] = [
                '@type' => 'ItemList',
                'itemListElement' => $articles->values()->map(fn (Article $article, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'url' => article_url($article),
                    'name' => $article->t('title'),
                ])->all(),
            ];
        }

        return view('pages.insights', [
            'articles' => $articles,
            'schema' => $schema,
        ]);
    }
}
