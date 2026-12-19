<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_project_seeder_creates_real_portfolio_projects(): void
    {
        $this->assertSame(19, Project::count());
        $this->assertSame(0, Project::query()->where('is_sample', true)->count());
        $this->assertSame(6, Project::query()->where('is_featured', true)->count());
        $this->assertDatabaseMissing('projects', ['slug' => 'dashboard-operasional']);
        $this->assertDatabaseMissing('projects', ['slug' => 'ecokurir']);
        $this->assertDatabaseMissing('projects', ['slug' => 'mirrasense']);
        $this->assertDatabaseMissing('projects', ['slug' => 'khdtk']);

        $syukur = Project::where('slug', 'erp-syukur-bersaudara')->firstOrFail();

        $this->assertSame('https://galangan.alk-tech.my.id/', $syukur->project_url);
        $this->assertSame('https://syukurbersaudara.id', $syukur->project_url_secondary);
        $this->assertTrue($syukur->is_featured);
        $this->assertFalse($syukur->is_sample);
        $this->assertSame('index,follow,max-image-preview:large', $syukur->robots);
        $this->assertNotNull($syukur->published_at);
        $this->assertNotEmpty($syukur->t('title', 'id'));
        $this->assertNotEmpty($syukur->t('title', 'en'));
        $this->assertNotEmpty($syukur->t('summary', 'id'));
        $this->assertNotEmpty($syukur->t('summary', 'en'));

        $sikad = Project::where('slug', 'sikad')->firstOrFail();

        $this->assertSame('https://sikad.alk-tech.my.id/', $sikad->project_url);
        $this->assertSame('https://sikad2.alk-tech.my.id/', $sikad->project_url_secondary);

        $featuredSlugs = Project::query()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->pluck('slug')
            ->all();

        $this->assertSame([
            'erp-syukur-bersaudara',
            'erp-product',
            'star',
            'kdeks',
            'terraimpact',
            'vyra-monitoring',
        ], $featuredSlugs);
    }

    public function test_project_seeder_is_idempotent(): void
    {
        $this->seed(ProjectSeeder::class);
        $this->seed(ProjectSeeder::class);

        $this->assertSame(19, Project::count());
        $this->assertSame(6, Project::query()->where('is_featured', true)->count());
    }

    public function test_home_displays_featured_projects_in_order(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['ERP Syukur Bersaudara', 'ERP Product', 'STAR'])
            ->assertDontSee('/portofolio/dashboard-operasional');

        $this->get('/en')
            ->assertOk()
            ->assertSeeInOrder(['ERP Syukur Bersaudara', 'ERP Product', 'STAR'])
            ->assertDontSee('/en/work/dashboard-operasional');
    }

    public function test_portfolio_lists_real_projects_and_excludes_broken_ones(): void
    {
        $this->get('/portofolio')
            ->assertOk()
            ->assertSee('ERP Syukur Bersaudara')
            ->assertSee('ALK Tech')
            ->assertSee('Vyra Monitoring')
            ->assertDontSee('/portofolio/dashboard-operasional')
            ->assertDontSee('EcoKurir')
            ->assertDontSee('Mirrasense');
    }

    public function test_seo_outputs_include_real_projects(): void
    {
        $this->get('/sitemaps/projects.xml')
            ->assertOk()
            ->assertSee('erp-syukur-bersaudara')
            ->assertDontSee('dashboard-operasional');

        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('ERP Syukur Bersaudara')
            ->assertDontSee('No published case studies yet.');
    }
}
