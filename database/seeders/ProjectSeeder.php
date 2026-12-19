<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Support\SeoDefaults;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::query()->where('is_sample', true)->delete();

        foreach ($this->projects() as $data) {
            $bodyHtml = [
                'id' => Str::markdown($data['body']['id'], ['html_input' => 'strip', 'allow_unsafe_links' => false]),
                'en' => Str::markdown($data['body']['en'], ['html_input' => 'strip', 'allow_unsafe_links' => false]),
            ];

            Project::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'body_html' => $bodyHtml,
                    'meta_title' => [
                        'id' => SeoDefaults::metaTitle($data['title']['id']),
                        'en' => SeoDefaults::metaTitle($data['title']['en']),
                    ],
                    'meta_description' => [
                        'id' => SeoDefaults::metaDescription($data['summary']['id'], $data['body']['id']),
                        'en' => SeoDefaults::metaDescription($data['summary']['en'], $data['body']['en']),
                    ],
                    'cover_alt' => $data['title']['id'],
                    'robots' => 'index,follow,max-image-preview:large',
                    'schema_type' => 'CreativeWork',
                    'is_sample' => false,
                    'published_at' => now()->subDay(),
                ]),
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function projects(): array
    {
        return [
            [
                'slug' => 'erp-syukur-bersaudara',
                'slug_en' => 'syukur-bersaudara-erp',
                'title' => ['id' => 'ERP Syukur Bersaudara', 'en' => 'ERP Syukur Bersaudara'],
                'summary' => [
                    'id' => 'ERP galangan untuk Syukur Bersaudara.',
                    'en' => 'Shipyard ERP for Syukur Bersaudara.',
                ],
                'body' => [
                    'id' => 'Sistem ERP untuk operasional galangan Syukur Bersaudara.',
                    'en' => 'ERP system for the operations of the Syukur Bersaudara shipyard.',
                ],
                'project_url' => 'https://galangan.alk-tech.my.id/',
                'project_url_secondary' => 'https://syukurbersaudara.id',
                'icon' => 'software',
                'sort_order' => 0,
                'is_featured' => true,
            ],
            [
                'slug' => 'erp-product',
                'slug_en' => 'erp-product',
                'title' => ['id' => 'ERP Product', 'en' => 'ERP Product'],
                'summary' => [
                    'id' => 'Sistem Enterprise Resource Planning.',
                    'en' => 'Enterprise Resource Planning system.',
                ],
                'body' => [
                    'id' => 'Sistem Enterprise Resource Planning untuk pengelolaan produk.',
                    'en' => 'Enterprise Resource Planning system for product management.',
                ],
                'project_url' => 'https://isms.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'software',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'slug' => 'star',
                'slug_en' => 'star',
                'title' => ['id' => 'STAR', 'en' => 'STAR'],
                'summary' => [
                    'id' => 'Sistem monitoring progress pekerjaan dan to do list.',
                    'en' => 'Work progress monitoring and to-do list system.',
                ],
                'body' => [
                    'id' => 'Sistem monitoring progress pekerjaan dan to do list.',
                    'en' => 'Work progress monitoring and to-do list system.',
                ],
                'project_url' => 'https://star.alk-tech.my.id/login',
                'project_url_secondary' => null,
                'icon' => 'work',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'slug' => 'kdeks',
                'slug_en' => 'kdeks',
                'title' => ['id' => 'KDEKS', 'en' => 'KDEKS'],
                'summary' => [
                    'id' => 'Company profile Komite Daerah Ekonomi dan Keuangan Syariah Kalimantan Timur dan pengelolaan data center ekonomi syariah.',
                    'en' => 'Company profile for the East Kalimantan Regional Committee for Sharia Economy and Finance and data center management for the sharia economy.',
                ],
                'body' => [
                    'id' => 'Company profile Komite Daerah Ekonomi dan Keuangan Syariah Kalimantan Timur dan pengelolaan data center ekonomi syariah.',
                    'en' => 'Company profile for the East Kalimantan Regional Committee for Sharia Economy and Finance and data center management for the sharia economy.',
                ],
                'project_url' => 'https://kdeks.kaltimprov.go.id/',
                'project_url_secondary' => null,
                'icon' => 'data',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'slug' => 'terraimpact',
                'slug_en' => 'terraimpact',
                'title' => ['id' => 'TerraImpact', 'en' => 'TerraImpact'],
                'summary' => [
                    'id' => 'Platform pemantauan dampak pertambangan.',
                    'en' => 'Mining impact monitoring platform.',
                ],
                'body' => [
                    'id' => 'Platform pemantauan dampak pertambangan.',
                    'en' => 'Mining impact monitoring platform.',
                ],
                'project_url' => 'https://terraimpact.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'data',
                'sort_order' => 4,
                'is_featured' => true,
            ],
            [
                'slug' => 'vyra-monitoring',
                'slug_en' => 'vyra-monitoring',
                'title' => ['id' => 'Vyra Monitoring', 'en' => 'Vyra Monitoring'],
                'summary' => [
                    'id' => 'AI monitoring camera.',
                    'en' => 'AI camera monitoring.',
                ],
                'body' => [
                    'id' => 'AI monitoring camera.',
                    'en' => 'AI camera monitoring.',
                ],
                'project_url' => 'https://vyra.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'ai',
                'sort_order' => 5,
                'is_featured' => true,
            ],
            [
                'slug' => 'alk-tech',
                'slug_en' => 'alk-tech',
                'title' => ['id' => 'ALK Tech', 'en' => 'ALK Tech'],
                'summary' => [
                    'id' => 'Company profile ALK Tech.',
                    'en' => 'Company profile for ALK Tech.',
                ],
                'body' => [
                    'id' => 'Company profile ALK Tech.',
                    'en' => 'Company profile for ALK Tech.',
                ],
                'project_url' => 'https://alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'media',
                'sort_order' => 6,
                'is_featured' => false,
            ],
            [
                'slug' => 'monita',
                'slug_en' => 'monita',
                'title' => ['id' => 'Monita', 'en' => 'Monita'],
                'summary' => [
                    'id' => 'Sistem monitoring siswa dan guru les private.',
                    'en' => 'Student and teacher monitoring system for private lessons.',
                ],
                'body' => [
                    'id' => 'Sistem monitoring siswa dan guru les private.',
                    'en' => 'Student and teacher monitoring system for private lessons.',
                ],
                'project_url' => 'http://monita.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'software',
                'sort_order' => 7,
                'is_featured' => false,
            ],
            [
                'slug' => 'kedathon',
                'slug_en' => 'kedathon',
                'title' => ['id' => 'Kedathon', 'en' => 'Kedathon'],
                'summary' => [
                    'id' => 'Company profile dan manajemen internal.',
                    'en' => 'Company profile and internal management.',
                ],
                'body' => [
                    'id' => 'Company profile dan manajemen internal.',
                    'en' => 'Company profile and internal management.',
                ],
                'project_url' => 'https://kedhaton.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'software',
                'sort_order' => 8,
                'is_featured' => false,
            ],
            [
                'slug' => 'tripzy',
                'slug_en' => 'tripzy',
                'title' => ['id' => 'Tripzy', 'en' => 'Tripzy'],
                'summary' => [
                    'id' => 'Aplikasi manajemen travel, pariwisata, book trip.',
                    'en' => 'Travel, tourism, and trip booking management application.',
                ],
                'body' => [
                    'id' => 'Aplikasi manajemen travel, pariwisata, book trip.',
                    'en' => 'Travel, tourism, and trip booking management application.',
                ],
                'project_url' => 'https://tripzy.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'software',
                'sort_order' => 9,
                'is_featured' => false,
            ],
            [
                'slug' => 'progressia',
                'slug_en' => 'progressia',
                'title' => ['id' => 'Progressia', 'en' => 'Progressia'],
                'summary' => [
                    'id' => 'Aplikasi untuk progress tracking, manajemen proyek, sistem monitoring tugas.',
                    'en' => 'Application for progress tracking, project management, and task monitoring.',
                ],
                'body' => [
                    'id' => 'Aplikasi untuk progress tracking, manajemen proyek, sistem monitoring tugas.',
                    'en' => 'Application for progress tracking, project management, and task monitoring.',
                ],
                'project_url' => 'https://progressia.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'work',
                'sort_order' => 10,
                'is_featured' => false,
            ],
            [
                'slug' => 'athlix',
                'slug_en' => 'athlix',
                'title' => ['id' => 'Athlix', 'en' => 'Athlix'],
                'summary' => [
                    'id' => 'Platform monitoring atlit.',
                    'en' => 'Athlete monitoring platform.',
                ],
                'body' => [
                    'id' => 'Platform monitoring atlit.',
                    'en' => 'Athlete monitoring platform.',
                ],
                'project_url' => 'https://athlix.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'data',
                'sort_order' => 11,
                'is_featured' => false,
            ],
            [
                'slug' => 'sikad',
                'slug_en' => 'sikad',
                'title' => ['id' => 'SIKAD', 'en' => 'SIKAD'],
                'summary' => [
                    'id' => 'Sistem informasi administrasi kepala daerah dan DPRD.',
                    'en' => 'Information system for regional head and regional legislature administration.',
                ],
                'body' => [
                    'id' => 'Sistem informasi administrasi kepala daerah dan DPRD.',
                    'en' => 'Information system for regional head and regional legislature administration.',
                ],
                'project_url' => 'https://sikad.alk-tech.my.id/',
                'project_url_secondary' => 'https://sikad2.alk-tech.my.id/',
                'icon' => 'software',
                'sort_order' => 12,
                'is_featured' => false,
            ],
            [
                'slug' => 'sketch',
                'slug_en' => 'sketch',
                'title' => ['id' => 'Sketch', 'en' => 'Sketch'],
                'summary' => [
                    'id' => 'Platform untuk coretan.',
                    'en' => 'Platform for sketches.',
                ],
                'body' => [
                    'id' => 'Platform untuk coretan.',
                    'en' => 'Platform for sketches.',
                ],
                'project_url' => 'https://sketch.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'media',
                'sort_order' => 13,
                'is_featured' => false,
            ],
            [
                'slug' => 'bullish-roastery',
                'slug_en' => 'bullish-roastery',
                'title' => ['id' => 'Bullish Roastery', 'en' => 'Bullish Roastery'],
                'summary' => [
                    'id' => 'Profile toko untuk Bullish Roastery.',
                    'en' => 'Store profile for Bullish Roastery.',
                ],
                'body' => [
                    'id' => 'Profile toko untuk Bullish Roastery.',
                    'en' => 'Store profile for Bullish Roastery.',
                ],
                'project_url' => 'https://bullishroastery.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'media',
                'sort_order' => 14,
                'is_featured' => false,
            ],
            [
                'slug' => 'istana-laundry',
                'slug_en' => 'istana-laundry',
                'title' => ['id' => 'Istana Laundry', 'en' => 'Istana Laundry'],
                'summary' => [
                    'id' => 'Aplikasi manajemen kasir dan operasional untuk Istana Laundry.',
                    'en' => 'Cashier and operations management application for Istana Laundry.',
                ],
                'body' => [
                    'id' => 'Aplikasi manajemen kasir dan operasional untuk Istana Laundry.',
                    'en' => 'Cashier and operations management application for Istana Laundry.',
                ],
                'project_url' => 'https://istanalaundry.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'software',
                'sort_order' => 15,
                'is_featured' => false,
            ],
            [
                'slug' => 'absen-motif27',
                'slug_en' => 'absen-motif27',
                'title' => ['id' => 'Absen Motif27', 'en' => 'Absen Motif27'],
                'summary' => [
                    'id' => 'Sistem absensi Motif27.',
                    'en' => 'Motif27 attendance system.',
                ],
                'body' => [
                    'id' => 'Sistem absensi Motif27.',
                    'en' => 'Motif27 attendance system.',
                ],
                'project_url' => 'https://absen.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'software',
                'sort_order' => 16,
                'is_featured' => false,
            ],
            [
                'slug' => 'erp-bunga-teratai',
                'slug_en' => 'erp-bunga-teratai',
                'title' => ['id' => 'ERP Bunga Teratai', 'en' => 'ERP Bunga Teratai'],
                'summary' => [
                    'id' => 'Sistem ERP Bunga Teratai.',
                    'en' => 'Bunga Teratai ERP system.',
                ],
                'body' => [
                    'id' => 'Sistem ERP Bunga Teratai.',
                    'en' => 'Bunga Teratai ERP system.',
                ],
                'project_url' => 'https://bungateratai.alk-tech.my.id/',
                'project_url_secondary' => null,
                'icon' => 'software',
                'sort_order' => 17,
                'is_featured' => false,
            ],
            [
                'slug' => 'erp-teratai-sejahtera-line',
                'slug_en' => 'erp-teratai-sejahtera-line',
                'title' => ['id' => 'ERP Teratai Sejahtera Line', 'en' => 'ERP Teratai Sejahtera Line'],
                'summary' => [
                    'id' => 'Sistem ERP Teratai Sejahtera Line.',
                    'en' => 'Teratai Sejahtera Line ERP system.',
                ],
                'body' => [
                    'id' => 'Sistem ERP Teratai Sejahtera Line.',
                    'en' => 'Teratai Sejahtera Line ERP system.',
                ],
                'project_url' => 'https://tsl.alenkosa.com/',
                'project_url_secondary' => null,
                'icon' => 'software',
                'sort_order' => 18,
                'is_featured' => false,
            ],
        ];
    }
}
