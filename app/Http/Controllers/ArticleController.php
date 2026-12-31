<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(string $slug): View
    {
        $article = Article::published()
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)->orWhere('slug_en', $slug);
            })
            ->firstOrFail();

        return $this->renderArticle($article);
    }

    public function preview(Article $article): View
    {
        return $this->renderArticle($article, true);
    }

    private function renderArticle(Article $article, bool $preview = false): View
    {
        $article->loadMissing(['category', 'author']);
        $bodyHtml = $article->t('body_html');

        if (! $bodyHtml) {
            $body = $article->t('body');
            $bodyHtml = $body ? Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) : '';
        }

        $related = Article::published()
            ->with('category')
            ->whereKeyNot($article->id)
            ->ordered()
            ->take(3)
            ->get();

        $description = $article->t('meta_description') ?: $article->t('excerpt');

        $canonical = $preview ? url()->current() : article_url($article);
        $robots = $preview ? 'noindex,nofollow' : ($article->robots ?: 'index,follow,max-image-preview:large');
        $alternates = $preview ? [] : article_alternates($article);

        if (! $preview) {
            request()->attributes->set('locale_switch_urls', $alternates);
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => $article->schema_type ?: 'BlogPosting',
                    '@id' => $canonical.'#article',
                    'headline' => $article->t('title'),
                    'description' => $description,
                    'url' => $canonical,
                    'inLanguage' => current_locale_is_en() ? 'en' : 'id',
                    'datePublished' => $article->published_at?->toAtomString(),
                    'dateModified' => $article->updated_at?->toAtomString(),
                    'image' => $article->cover_path ? media_url($article->cover_path) : null,
                    'author' => [
                        '@type' => 'Organization',
                        'name' => $article->author?->name ?: 'Alenkosa',
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'Alenkosa',
                        'logo' => ['@type' => 'ImageObject', 'url' => asset('images/brand/alenkosa-mark.png')],
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => __('site.nav.home'),
                            'item' => lroute('home'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => __('site.nav.insights'),
                            'item' => lroute('insights'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $article->t('title'),
                            'item' => $canonical,
                        ],
                    ],
                ],
            ],
        ];

        return view('pages.article', [
            'article' => $article,
            'bodyHtml' => $bodyHtml,
            'related' => $related,
            'description' => $description,
            'schema' => $schema,
            'canonical' => $canonical,
            'robots' => $robots,
            'alternates' => $alternates,
            'preview' => $preview,
        ]);
    }
}
