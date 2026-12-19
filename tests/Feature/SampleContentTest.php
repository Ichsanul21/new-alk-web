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

    public function test_sample_seeder_creates_projects_articles_and_gallery(): void
    {
        $this->assertSame(3, Project::count());
        $this->assertSame(3, Article::count());
        $this->assertSame(6, ProjectImage::count());
        $this->assertTrue(Project::query()->where('is_sample', true)->exists());
        $this->assertTrue(Article::query()->where('is_sample', true)->exists());
        $this->assertNotNull(Article::query()->first()->author_id);
    }

    public function test_sample_seeder_is_idempotent(): void
    {
        $this->seed(SampleContentSeeder::class);
        $this->seed(SampleContentSeeder::class);

        $this->assertSame(3, Project::count());
        $this->assertSame(3, Article::count());
        $this->assertSame(6, ProjectImage::count());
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

    public function test_sample_detail_pages_are_noindex(): void
    {
        $this->get('/artikel/dashboard-yang-berhenti-dibuka')
            ->assertOk()
            ->assertSee('noindex,nofollow');

        $this->get('/portofolio/dashboard-operasional')
            ->assertOk()
            ->assertSee('noindex,nofollow');
    }

    public function test_sample_content_is_not_in_feed_or_llms(): void
    {
        $this->get('/feed.xml')
            ->assertOk()
            ->assertDontSee('Dashboard yang berhenti dibuka');

        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('No published articles yet.')
            ->assertSee('No published case studies yet.');
    }
}
