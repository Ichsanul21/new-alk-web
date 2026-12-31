<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function show(string $slug): View
    {
        $project = Project::published()
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)->orWhere('slug_en', $slug);
            })
            ->firstOrFail();

        return $this->renderProject($project);
    }

    public function preview(Project $project): View
    {
        return $this->renderProject($project, true);
    }

    private function renderProject(Project $project, bool $preview = false): View
    {
        $project->loadMissing(['client', 'images']);
        $bodyHtml = $project->t('body_html');

        if (! $bodyHtml) {
            $body = $project->t('body');
            $bodyHtml = $body ? Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) : '';
        }

        $related = Project::published()
            ->with('client')
            ->whereKeyNot($project->id)
            ->ordered()
            ->take(3)
            ->get();

        $description = $project->t('meta_description') ?: $project->t('summary');

        $canonical = $preview ? url()->current() : project_url($project);
        $robots = $preview ? 'noindex,nofollow' : ($project->robots ?: 'index,follow,max-image-preview:large');
        $alternates = $preview ? [] : project_alternates($project);

        if (! $preview) {
            request()->attributes->set('locale_switch_urls', $alternates);
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => $project->schema_type ?: 'CreativeWork',
                    '@id' => $canonical.'#project',
                    'name' => $project->t('title'),
                    'description' => $description,
                    'url' => $canonical,
                    'inLanguage' => current_locale_is_en() ? 'en' : 'id',
                    'creator' => ['@type' => 'Organization', 'name' => 'Alenkosa'],
                    'datePublished' => $project->published_at?->toAtomString(),
                    'dateModified' => $project->updated_at?->toAtomString(),
                    'image' => $project->cover_path ? media_url($project->cover_path) : null,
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
                            'name' => __('site.nav.work'),
                            'item' => lroute('work'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $project->t('title'),
                            'item' => $canonical,
                        ],
                    ],
                ],
            ],
        ];

        return view('pages.project', [
            'project' => $project,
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
