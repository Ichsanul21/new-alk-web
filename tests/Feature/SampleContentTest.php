<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Project;
use App\Models\ProjectImage;
use Database\Seeders\SampleContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SampleContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_sample_seeder_creates_articles_only(): void
    {
        $this->assertSame(19, Project::count());
        $this->assertSame(3, Article::count());
        $this->assertSame(0, ProjectImage::count());
        $this->assertFalse(Project::query()->where('is_sample', true)->exists());
        $this->assertTrue(Article::query()->where('is_sample', true)->exists());
        $this->assertNotNull(Article::query()->first()->author_id);
    }

    public function test_sample_seeder_is_idempotent(): void
    {
        $this->seed(SampleContentSeeder::class);
        $this->seed(SampleContentSeeder::class);

        $this->assertSame(19, Project::count());
        $this->assertSame(3, Article::count());
        $this->assertSame(0, ProjectImage::count());
    }

    public function test_category_pages_render_in_both_locales(): void
    {
        $this->get('/artikel/kategori/software')
            ->assertOk()
            ->assertSee('Dashboard yang berhenti dibuka');

        $this->get('/en/articles/category/software')
            ->assertOk()
            ->assertSee('The dashboard nobody opens');

        $this->get('/artikel/kategori/tidak-ada')->assertNotFound();
    }

    public function test_sample_article_is_noindex_and_real_project_is_indexable(): void
    {
        $this->get('/artikel/dashboard-yang-berhenti-dibuka')
            ->assertOk()
            ->assertSee('noindex,nofollow');

        $this->get('/portofolio/erp-syukur-bersaudara')
            ->assertOk()
            ->assertSee('index,follow,max-image-preview:large');
    }

    public function test_sample_article_is_not_in_feed_or_llms_but_real_project_is(): void
    {
        $this->get('/feed.xml')
            ->assertOk()
            ->assertDontSee('Dashboard yang berhenti dibuka');

        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('ERP Syukur Bersaudara')
            ->assertSee('No published articles yet.')
            ->assertDontSee('No published case studies yet.');
    }
}
