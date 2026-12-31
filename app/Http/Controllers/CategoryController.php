<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(string $slug): View
    {
        $category = Category::query()
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)->orWhere('slug_en', $slug);
            })
            ->firstOrFail();

        $articles = Article::published()
            ->with('category')
            ->where('category_id', $category->id)
            ->ordered()
            ->get();

        $description = $category->t('description') ?: __('site.insights.page_intro');
        $title = $category->t('name').' | Alenkosa';

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => $category->t('name'),
                    'description' => $description,
                    'url' => category_url($category),
                    'inLanguage' => current_locale_is_en() ? 'en' : 'id',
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
                            'name' => $category->t('name'),
                            'item' => category_url($category),
                        ],
                    ],
                ],
            ],
        ];

        return view('pages.category', [
            'category' => $category,
            'articles' => $articles,
            'description' => $description,
            'seoTitle' => $title,
            'schema' => $schema,
        ]);
    }
}
