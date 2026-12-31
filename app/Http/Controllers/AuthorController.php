<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function show(string $slug): View
    {
        $author = User::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $articles = Article::published()
            ->with('category')
            ->where('author_id', $author->id)
            ->ordered()
            ->get();

        $description = $author->t('bio') ?: __('site.insights.page_intro');
        $title = $author->name.' | Alenkosa';

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'ProfilePage',
                    'name' => $author->name,
                    'description' => $description,
                    'url' => author_url($author),
                    'inLanguage' => current_locale_is_en() ? 'en' : 'id',
                    'mainEntity' => [
                        '@type' => 'Person',
                        'name' => $author->name,
                        'jobTitle' => $author->job_title,
                        'description' => $description,
                        'image' => $author->avatar_path ? media_url($author->avatar_path) : null,
                        'sameAs' => $author->linkedin_url ? [$author->linkedin_url] : null,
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
                            'name' => $author->name,
                            'item' => author_url($author),
                        ],
                    ],
                ],
            ],
        ];

        return view('pages.author', [
            'author' => $author,
            'articles' => $articles,
            'description' => $description,
            'seoTitle' => $title,
            'schema' => $schema,
        ]);
    }
}
