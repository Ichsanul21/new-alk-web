<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    public function __invoke(): Response
    {
        $articles = Article::published()->where('is_sample', false)->ordered()->take(30)->get();

        $items = $articles->map(function (Article $article) {
            return [
                'title' => $article->t('title'),
                'link' => article_url($article),
                'guid' => article_url($article),
                'description' => $article->t('excerpt'),
                'pubDate' => $article->published_at?->toRfc2822String(),
            ];
        });

        return response()->view('seo.feed', [
            'home' => lroute('home'),
            'feed' => url()->current(),
            'language' => current_locale_is_en() ? 'en' : 'id',
            'title' => current_locale_is_en() ? 'Alenkosa Insights' : 'Alenkosa Artikel',
            'description' => __('site.meta.insights_description'),
            'items' => $items,
        ])->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
