<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Client;
use App\Models\CoreValue;
use App\Models\Mission;
use App\Models\Pillar;
use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = site_setting();

        $clients = Client::active()->ordered()->get();
        $services = Service::ordered()->get();
        $pillars = Pillar::ordered()->get();
        $values = CoreValue::ordered()->get();
        $missions = Mission::ordered()->get();

        $projects = Project::published()->with('client')->orderByDesc('is_featured')->ordered()->take(3)->get();
        $articles = Article::published()->with('category')->ordered()->take(3)->get();

        $description = $settings?->t('meta_description') ?: __('site.meta.home_description');

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => lroute('home').'#organization',
                    'name' => $settings?->name ?: 'Alenkosa',
                    'url' => lroute('home'),
                    'logo' => asset('images/brand/alenkosa-mark.png'),
                    'description' => $description,
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => preg_replace('/[^0-9+]/', '', $settings?->contact_whatsapp ?: '+6281258070694'),
                        'contactType' => 'customer service',
                        'areaServed' => 'ID',
                        'availableLanguage' => ['id', 'en'],
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => lroute('home').'#website',
                    'url' => lroute('home'),
                    'name' => $settings?->name ?: 'Alenkosa',
                    'inLanguage' => current_locale_is_en() ? 'en' : 'id',
                    'publisher' => ['@id' => lroute('home').'#organization'],
                ],
                [
                    '@type' => 'ItemList',
                    '@id' => lroute('home').'#services',
                    'name' => __('site.services.heading'),
                    'itemListElement' => $services->values()->map(fn (Service $service, int $index) => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => $service->t('title'),
                        'description' => $service->t('lead'),
                    ])->all(),
                ],
            ],
        ];

        return view('home', [
            'settings' => $settings,
            'clients' => $clients,
            'services' => $services,
            'pillars' => $pillars,
            'values' => $values,
            'missions' => $missions,
            'projects' => $projects,
            'articles' => $articles,
            'schema' => $schema,
        ]);
    }
}
