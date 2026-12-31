<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function __invoke(): View
    {
        $projects = Project::published()->with('client')->orderByDesc('is_featured')->ordered()->get();

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => __('site.work.heading'),
            'description' => __('site.meta.work_description'),
            'url' => lroute('work'),
            'inLanguage' => current_locale_is_en() ? 'en' : 'id',
        ];

        if ($projects->isNotEmpty()) {
            $schema['mainEntity'] = [
                '@type' => 'ItemList',
                'itemListElement' => $projects->values()->map(fn (Project $project, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'url' => project_url($project),
                    'name' => $project->t('title'),
                ])->all(),
            ];
        }

        return view('pages.work', [
            'projects' => $projects,
            'schema' => $schema,
        ]);
    }
}
