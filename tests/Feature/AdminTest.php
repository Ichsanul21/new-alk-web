<?php

namespace Tests\Feature;

use App\Livewire\Admin\Articles\ArticleForm;
use App\Livewire\Admin\Articles\ArticlesIndex;
use App\Livewire\Admin\Messages\MessagesIndex;
use App\Livewire\Admin\Projects\ProjectForm;
use App\Livewire\Admin\Settings;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret12345',
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'secret12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_authenticated_admin_visiting_login_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_non_admin_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'secret12345',
            'is_admin' => false,
        ]);

        $this->post('/admin/login', [
            'email' => 'user@example.com',
            'password' => 'secret12345',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_seeded_admin_can_log_in(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@alenkosa.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@alenkosa.test',
            'is_admin' => true,
            'slug' => 'admin-alenkosa',
        ]);
    }

    public function test_admin_can_create_a_project(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ProjectForm::class)
            ->set('title_id', 'Proyek baru')
            ->set('title_en', 'New project')
            ->set('summary_id', 'Ringkasan proyek baru.')
            ->set('summary_en', 'New project summary.')
            ->set('body_id', 'Isi proyek baru.')
            ->set('body_en', 'New project body.')
            ->set('published_at', now()->format('Y-m-d\TH:i'))
            ->call('save')
            ->assertHasNoErrors();

        $project = Project::where('slug', 'proyek-baru')->firstOrFail();

        $this->assertSame('proyek-baru', $project->slug);
        $this->assertNotNull($project->published_at);
        $this->assertStringContainsString('<p>Isi proyek baru.</p>', $project->t('body_html', 'id'));
    }

    public function test_project_form_autofills_slug_and_alt_from_title(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ProjectForm::class)
            ->set('title_id', 'Dashboard Armada')
            ->set('title_en', 'Fleet Dashboard')
            ->assertSet('slug', 'dashboard-armada')
            ->assertSet('slug_en', 'fleet-dashboard')
            ->assertSet('cover_alt', 'Dashboard Armada')
            ->set('title_id', 'Dashboard Armada Baru')
            ->assertSet('slug', 'dashboard-armada-baru')
            ->assertSet('cover_alt', 'Dashboard Armada Baru');
    }

    public function test_article_form_autofills_slug_from_title(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ArticleForm::class)
            ->set('title_id', 'Artikel Baru')
            ->set('title_en', 'New Article')
            ->assertSet('slug', 'artikel-baru')
            ->assertSet('slug_en', 'new-article')
            ->set('title_id', 'Artikel Baru Sekali')
            ->assertSet('slug', 'artikel-baru-sekali');
    }

    public function test_project_form_preserves_manual_slug_and_alt(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ProjectForm::class)
            ->set('title_id', 'Judul Awal')
            ->set('title_en', 'Initial Title')
            ->set('slug', 'slug-pilihan')
            ->set('slug_en', 'chosen-slug')
            ->set('cover_alt', 'Alt pilihan')
            ->set('title_id', 'Judul Baru')
            ->set('title_en', 'New Title')
            ->assertSet('slug', 'slug-pilihan')
            ->assertSet('slug_en', 'chosen-slug')
            ->assertSet('cover_alt', 'Alt pilihan');
    }

    public function test_editing_project_keeps_existing_slug_when_title_changes(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $project = Project::create([
            'slug' => 'slug-tetap',
            'slug_en' => 'stable-slug',
            'title' => ['id' => 'Judul Lama', 'en' => 'Old Title'],
            'cover_alt' => 'Alt lama',
        ]);

        Livewire::test(ProjectForm::class, ['project' => $project])
            ->set('title_id', 'Judul Baru')
            ->set('title_en', 'New Title')
            ->assertSet('slug', 'slug-tetap')
            ->assertSet('slug_en', 'stable-slug')
            ->assertSet('cover_alt', 'Alt lama');
    }

    public function test_saving_project_fills_empty_seo_fields(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ProjectForm::class)
            ->set('title_id', 'Dashboard Armada')
            ->set('title_en', 'Fleet Dashboard')
            ->set('summary_id', 'Ringkasan proyek.')
            ->set('summary_en', 'Project summary.')
            ->set('body_id', 'Isi proyek yang cukup panjang.')
            ->set('body_en', 'Project body.')
            ->call('save')
            ->assertHasNoErrors();

        $project = Project::where('slug', 'dashboard-armada')->firstOrFail();

        $this->assertSame('Dashboard Armada | Alenkosa', $project->t('meta_title', 'id'));
        $this->assertSame('Fleet Dashboard | Alenkosa', $project->t('meta_title', 'en'));
        $this->assertSame('Ringkasan proyek. Isi proyek yang cukup panjang.', $project->t('meta_description', 'id'));
        $this->assertSame('Project summary. Project body.', $project->t('meta_description', 'en'));
        $this->assertSame('CreativeWork', $project->schema_type);
        $this->assertSame('index,follow,max-image-preview:large', $project->robots);
    }

    public function test_saving_article_fills_empty_seo_fields(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ArticleForm::class)
            ->set('title_id', 'Artikel Baru')
            ->set('title_en', 'New Article')
            ->set('excerpt_id', 'Ringkasan artikel.')
            ->set('excerpt_en', 'Article summary.')
            ->set('body_id', 'Isi artikel yang cukup panjang.')
            ->set('body_en', 'Article body.')
            ->call('save')
            ->assertHasNoErrors();

        $article = Article::where('slug', 'artikel-baru')->firstOrFail();

        $this->assertSame('Artikel Baru | Alenkosa', $article->t('meta_title', 'id'));
        $this->assertSame('New Article | Alenkosa', $article->t('meta_title', 'en'));
        $this->assertSame('Ringkasan artikel. Isi artikel yang cukup panjang.', $article->t('meta_description', 'id'));
        $this->assertSame('Article summary. Article body.', $article->t('meta_description', 'en'));
        $this->assertSame('BlogPosting', $article->schema_type);
        $this->assertSame('index,follow,max-image-preview:large', $article->robots);
    }

    public function test_editing_article_preserves_existing_cover_alt(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $article = Article::create([
            'slug' => 'artikel-alt',
            'slug_en' => 'alt-article',
            'title' => ['id' => 'Artikel Alt', 'en' => 'Alt Article'],
            'cover_alt' => 'Alt lama artikel',
        ]);

        Livewire::test(ArticleForm::class, ['article' => $article])
            ->set('title_id', 'Judul Baru Artikel')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Alt lama artikel', $article->fresh()->cover_alt);
    }

    public function test_saving_preserves_manual_seo_values(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ProjectForm::class)
            ->set('title_id', 'Dashboard Armada')
            ->set('title_en', 'Fleet Dashboard')
            ->set('meta_title_id', 'Judul SEO manual')
            ->set('meta_description_id', 'Deskripsi SEO manual.')
            ->set('schema_type', 'Service')
            ->set('robots', 'noindex,nofollow')
            ->call('save')
            ->assertHasNoErrors();

        $project = Project::where('slug', 'dashboard-armada')->firstOrFail();

        $this->assertSame('Judul SEO manual', $project->t('meta_title', 'id'));
        $this->assertSame('Deskripsi SEO manual.', $project->t('meta_description', 'id'));
        $this->assertSame('Service', $project->schema_type);
        $this->assertSame('noindex,nofollow', $project->robots);
    }

    public function test_admin_can_save_secondary_project_url(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ProjectForm::class)
            ->set('title_id', 'Proyek Dua URL')
            ->set('title_en', 'Two URL Project')
            ->set('project_url', 'https://example.com/utama')
            ->set('project_url_secondary', 'https://example.com/kedua')
            ->call('save')
            ->assertHasNoErrors();

        $project = Project::where('slug', 'proyek-dua-url')->firstOrFail();

        $this->assertSame('https://example.com/utama', $project->project_url);
        $this->assertSame('https://example.com/kedua', $project->project_url_secondary);
    }

    public function test_admin_can_create_an_article(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ArticleForm::class)
            ->set('title_id', 'Artikel baru')
            ->set('title_en', 'New article')
            ->set('excerpt_id', 'Ringkasan artikel baru.')
            ->set('excerpt_en', 'New article summary.')
            ->set('body_id', 'Isi artikel baru.')
            ->set('body_en', 'New article body.')
            ->call('save')
            ->assertHasNoErrors();

        $article = Article::where('slug', 'artikel-baru')->firstOrFail();

        $this->assertSame('artikel-baru', $article->slug);
        $this->assertNull($article->published_at);
        $this->assertSame($admin->id, $article->author_id);
    }

    public function test_admin_can_update_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(Settings::class)
            ->set('name', 'Alenkosa Baru')
            ->set('tagline', 'Tagline baru')
            ->set('hero_title_top_id', 'Judul baru')
            ->set('hero_title_top_en', 'New title')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('site_settings', [
            'id' => 1,
            'name' => 'Alenkosa Baru',
            'tagline' => 'Tagline baru',
        ]);

        $this->assertSame('Judul baru', SiteSetting::find(1)->t('hero_title_top', 'id'));
    }

    public function test_admin_can_mark_a_message_as_read(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $message = ContactMessage::create([
            'name' => 'Pengirim',
            'email' => 'sender@example.com',
            'message' => 'Pesan untuk diuji.',
        ]);

        Livewire::test(MessagesIndex::class)
            ->call('open', $message->id)
            ->assertSet('selectedId', $message->id);

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_changing_a_slug_writes_a_redirect(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $article = Article::create([
            'slug' => 'slug-lama',
            'slug_en' => 'old-slug',
            'title' => ['id' => 'Judul lama', 'en' => 'Old title'],
            'excerpt' => ['id' => 'Ringkasan.', 'en' => 'Summary.'],
            'body' => ['id' => 'Isi.', 'en' => 'Body.'],
            'published_at' => now()->subDay(),
        ]);

        Livewire::test(ArticleForm::class, ['article' => $article])
            ->set('slug', 'slug-baru')
            ->set('slug_en', 'new-slug')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('redirects', [
            'from_path' => '/artikel/slug-lama',
            'to_path' => '/artikel/slug-baru',
            'status_code' => 301,
        ]);

        $this->assertDatabaseHas('redirects', [
            'from_path' => '/en/articles/old-slug',
            'to_path' => '/en/articles/new-slug',
        ]);
    }

    public function test_admin_can_bulk_publish_articles(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Article::create([
            'slug' => 'draf-satu',
            'slug_en' => 'draft-one',
            'title' => ['id' => 'Draf satu', 'en' => 'Draft one'],
        ]);

        Article::create([
            'slug' => 'draf-dua',
            'slug_en' => 'draft-two',
            'title' => ['id' => 'Draf dua', 'en' => 'Draft two'],
        ]);

        $before = Article::published()->count();

        Livewire::test(ArticlesIndex::class)
            ->call('selectAll')
            ->call('bulkPublish');

        $this->assertSame($before + 2, Article::published()->count());
    }
}
