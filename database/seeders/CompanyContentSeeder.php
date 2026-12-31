<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\CoreValue;
use App\Models\Mission;
use App\Models\Pillar;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class CompanyContentSeeder extends Seeder
{
    public function run(): void
    {
        $id = fn (string $key) => trans('site.'.$key, [], 'id');
        $en = fn (string $key) => trans('site.'.$key, [], 'en');

        SiteSetting::updateOrCreate(['id' => 1], [
            'name' => 'Alenkosa',
            'tagline' => 'Tech Development & Intelligence Company',
            'hero_eyebrow' => ['id' => $id('hero.eyebrow'), 'en' => $en('hero.eyebrow')],
            'hero_title_top' => ['id' => $id('hero.title_top'), 'en' => $en('hero.title_top')],
            'hero_title_highlight' => ['id' => $id('hero.title_highlight'), 'en' => $en('hero.title_highlight')],
            'hero_title_bottom' => ['id' => $id('hero.title_bottom'), 'en' => $en('hero.title_bottom')],
            'hero_subhead' => ['id' => $id('hero.subhead'), 'en' => $en('hero.subhead')],
            'hero_tags' => ['id' => $id('hero.tags'), 'en' => $en('hero.tags')],
            'hero_primary_cta' => ['id' => $id('hero.primary'), 'en' => $en('hero.primary')],
            'hero_secondary_cta' => ['id' => $id('hero.secondary'), 'en' => $en('hero.secondary')],
            'intro' => ['id' => $id('about.body1'), 'en' => $en('about.body1')],
            'about_lead' => ['id' => $id('about.lead'), 'en' => $en('about.lead')],
            'about_body_1' => ['id' => $id('about.body1'), 'en' => $en('about.body1')],
            'about_body_2' => ['id' => $id('about.body2'), 'en' => $en('about.body2')],
            'vision' => ['id' => $id('vision_body'), 'en' => $en('vision_body')],
            'contact_whatsapp' => '+62 812-5807-0694',
            'contact_whatsapp_url' => 'https://wa.me/6281258070694',
            'contact_whatsapp_message' => [
                'id' => $id('contact.whatsapp_message'),
                'en' => $en('contact.whatsapp_message'),
            ],
            'footer_tagline' => ['id' => $id('footer.tagline'), 'en' => $en('footer.tagline')],
            'meta_title' => ['id' => $id('meta.home_title'), 'en' => $en('meta.home_title')],
            'meta_description' => ['id' => $id('meta.home_description'), 'en' => $en('meta.home_description')],
            'og_image' => 'brand/alenkosa-mark.png',
            'ai_crawler_policy' => 'allow_all',
        ]);

        $idServices = $id('service_items');
        $enServices = $en('service_items');

        foreach ($idServices as $index => $service) {
            Service::updateOrCreate(['sort_order' => $index], [
                'title' => ['id' => $service['title'], 'en' => $enServices[$index]['title']],
                'lead' => ['id' => $service['lead'], 'en' => $enServices[$index]['lead']],
                'body' => ['id' => $service['body'], 'en' => $enServices[$index]['body']],
                'bullets' => ['id' => $service['bullets'], 'en' => $enServices[$index]['bullets']],
                'best_for' => ['id' => $service['best_for'], 'en' => $enServices[$index]['best_for']],
                'icon' => ['software', 'iot', 'media', 'social'][$index] ?? 'services',
                'sort_order' => $index,
            ]);
        }

        $idPillars = $id('pillars');
        $enPillars = $en('pillars');

        foreach ($idPillars as $index => $pillar) {
            Pillar::updateOrCreate(['sort_order' => $index], [
                'title' => ['id' => $pillar['title'], 'en' => $enPillars[$index]['title']],
                'lead' => ['id' => $pillar['lead'], 'en' => $enPillars[$index]['lead']],
                'body' => ['id' => $pillar['body'], 'en' => $enPillars[$index]['body']],
                'icon' => ['software', 'iot', 'media'][$index] ?? 'services',
                'sort_order' => $index,
            ]);
        }

        $idValues = $id('values');
        $enValues = $en('values');

        foreach ($idValues as $index => $value) {
            CoreValue::updateOrCreate(['sort_order' => $index], [
                'label' => ['id' => $value['label'], 'en' => $enValues[$index]['label']],
                'definition' => ['id' => $value['definition'], 'en' => $enValues[$index]['definition']],
                'sort_order' => $index,
            ]);
        }

        $idMissions = $id('missions');
        $enMissions = $en('missions');

        foreach ($idMissions as $index => $mission) {
            Mission::updateOrCreate(['sort_order' => $index], [
                'body' => ['id' => $mission, 'en' => $enMissions[$index]],
                'sort_order' => $index,
            ]);
        }

        $clientNames = [];

        foreach (config('clients.all') as $index => $client) {
            $clientNames[] = $client['name'];

            Client::updateOrCreate(['name' => $client['name']], [
                'logo_path' => ! empty($client['file']) ? 'clients/'.$client['file'] : '',
                'logo_alt' => $client['name'],
                'sort_order' => $index,
                'is_active' => true,
            ]);
        }

        Client::query()
            ->whereNotIn('name', $clientNames)
            ->where(function ($query) {
                $query->whereNull('logo_path')
                    ->orWhere('logo_path', '')
                    ->orWhere('logo_path', 'not like', 'clients/uploads/%');
            })
            ->delete();

        $idTopics = $id('insights.topics');
        $enTopics = $en('insights.topics');
        $topicSlugs = [
            ['software', 'software'],
            ['data-ai', 'data-ai'],
            ['iot', 'iot'],
            ['desain-media', 'design-media'],
        ];

        foreach ($idTopics as $index => $topic) {
            [$slug, $slugEn] = $topicSlugs[$index] ?? ['topik-'.($index + 1), 'topic-'.($index + 1)];

            Category::updateOrCreate(['slug' => $slug], [
                'slug_en' => $slugEn,
                'name' => ['id' => $topic, 'en' => $enTopics[$index] ?? $topic],
                'sort_order' => $index,
            ]);
        }
    }
}
