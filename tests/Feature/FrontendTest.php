<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Mail\ContactMessageReceived;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class FrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_home_page_renders_the_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Teknologi yang')
            ->assertSee('Kami mulai dari diagnosis')
            ->assertSee('Yang kami bangun')
            ->assertSee('Proyek kami')
            ->assertSee('Contoh sistem dan antarmuka yang menunjukkan cara kami membangun.')
            ->assertSee('ERP Syukur Bersaudara')
            ->assertSee('Dashboard yang berhenti dibuka')
            ->assertSee('Mari bicara.')
            ->assertSee('clients-strip-heading', false)
            ->assertSee('data-stack-compact', false)
            ->assertSee('id="tentang"', false)
            ->assertSee('id="layanan"', false)
            ->assertSee('id="kontak"', false);
    }

    public function test_english_home_page_renders(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('Technology that')
            ->assertSee('We start with diagnosis')
            ->assertSee('What we build')
            ->assertSee('Examples of systems and interfaces that show how we build.')
            ->assertSee('ERP Syukur Bersaudara')
            ->assertSee('The dashboard nobody opens')
            ->assertSee('id="about"', false)
            ->assertSee('id="contact"', false);
    }

    public function test_public_pages_render(): void
    {
        $this->get('/portofolio')->assertOk()->assertSee('Proyek kami')->assertSee('ERP Syukur Bersaudara');
        $this->get('/artikel')->assertOk()->assertSee('Catatan dari lapangan')->assertSee('Dashboard yang berhenti dibuka');
        $this->get('/klien')->assertOk()->assertSee('Baznas Kaltim');
        $this->get('/kebijakan-privasi')->assertOk()->assertSee('Kebijakan Privasi');
        $this->get('/en/work')->assertOk()->assertSee('Our work');
        $this->get('/en/articles')->assertOk()->assertSee('Notes from the field');
        $this->get('/en/clients')->assertOk()->assertSee('Baznas Kaltim');
        $this->get('/en/privacy-policy')->assertOk()->assertSee('Privacy Policy');
    }

    public function test_project_detail_page_renders(): void
    {
        $project = Project::create([
            'slug' => 'sistem-monitoring',
            'slug_en' => 'monitoring-system',
            'title' => ['id' => 'Sistem monitoring', 'en' => 'Monitoring system'],
            'summary' => ['id' => 'Ringkasan proyek.', 'en' => 'Project summary.'],
            'body' => ['id' => 'Isi proyek.', 'en' => 'Project body.'],
            'body_html' => ['id' => '<p>Isi proyek.</p>', 'en' => '<p>Project body.</p>'],
            'published_at' => now()->subDay(),
        ]);

        $this->get('/portofolio/'.$project->slug)
            ->assertOk()
            ->assertSee('Sistem monitoring')
            ->assertSee('<p>Isi proyek.</p>', false);

        $this->get('/en/work/'.$project->slug_en)
            ->assertOk()
            ->assertSee('Monitoring system');
    }

    public function test_project_detail_shows_external_project_links(): void
    {
        $project = Project::create([
            'slug' => 'sistem-dua-tautan',
            'slug_en' => 'two-link-system',
            'title' => ['id' => 'Sistem dua tautan', 'en' => 'Two-link system'],
            'summary' => ['id' => 'Ringkasan proyek.', 'en' => 'Project summary.'],
            'project_url' => 'https://example.com/satu',
            'project_url_secondary' => 'https://example.com/dua',
            'published_at' => now()->subDay(),
        ]);

        $this->get('/portofolio/'.$project->slug)
            ->assertOk()
            ->assertSee('Kunjungi proyek')
            ->assertSee('href="https://example.com/satu"', false)
            ->assertSee('href="https://example.com/dua"', false);

        $this->get('/en/work/'.$project->slug_en)
            ->assertOk()
            ->assertSee('Visit project')
            ->assertSee('href="https://example.com/satu"', false)
            ->assertSee('href="https://example.com/dua"', false);
    }

    public function test_article_detail_page_renders(): void
    {
        $article = Article::create([
            'slug' => 'catatan-sistem',
            'slug_en' => 'system-notes',
            'title' => ['id' => 'Catatan sistem', 'en' => 'System notes'],
            'excerpt' => ['id' => 'Ringkasan artikel.', 'en' => 'Article summary.'],
            'body' => ['id' => 'Isi artikel.', 'en' => 'Article body.'],
            'body_html' => ['id' => '<p>Isi artikel.</p>', 'en' => '<p>Article body.</p>'],
            'published_at' => now()->subDay(),
        ]);

        $this->get('/artikel/'.$article->slug)
            ->assertOk()
            ->assertSee('Catatan sistem')
            ->assertSee('<p>Isi artikel.</p>', false);

        $this->get('/en/articles/'.$article->slug_en)
            ->assertOk()
            ->assertSee('System notes');
    }

    public function test_detail_pages_do_not_duplicate_brand_in_title(): void
    {
        $project = Project::create([
            'slug' => 'dashboard-armada',
            'slug_en' => 'fleet-dashboard',
            'title' => ['id' => 'Dashboard armada', 'en' => 'Fleet dashboard'],
            'meta_title' => ['id' => 'Dashboard Armada | Alenkosa', 'en' => 'Fleet Dashboard | Alenkosa'],
            'summary' => ['id' => 'Ringkasan proyek.', 'en' => 'Project summary.'],
            'body' => ['id' => 'Isi proyek.', 'en' => 'Project body.'],
            'body_html' => ['id' => '<p>Isi proyek.</p>', 'en' => '<p>Project body.</p>'],
            'published_at' => now()->subDay(),
        ]);

        $article = Article::create([
            'slug' => 'artikel-sistem',
            'slug_en' => 'system-article',
            'title' => ['id' => 'Artikel sistem', 'en' => 'System article'],
            'meta_title' => ['id' => 'Artikel Sistem | Alenkosa', 'en' => 'System Article | Alenkosa'],
            'excerpt' => ['id' => 'Ringkasan artikel.', 'en' => 'Article summary.'],
            'body' => ['id' => 'Isi artikel.', 'en' => 'Article body.'],
            'body_html' => ['id' => '<p>Isi artikel.</p>', 'en' => '<p>Article body.</p>'],
            'published_at' => now()->subDay(),
        ]);

        $this->get('/portofolio/'.$project->slug)
            ->assertOk()
            ->assertSee('<title>Dashboard Armada | Alenkosa</title>', false)
            ->assertDontSee('| Alenkosa | Alenkosa');

        $this->get('/en/work/'.$project->slug_en)
            ->assertOk()
            ->assertSee('<title>Fleet Dashboard | Alenkosa</title>', false)
            ->assertDontSee('| Alenkosa | Alenkosa');

        $this->get('/artikel/'.$article->slug)
            ->assertOk()
            ->assertSee('<title>Artikel Sistem | Alenkosa</title>', false)
            ->assertDontSee('| Alenkosa | Alenkosa');

        $this->get('/en/articles/'.$article->slug_en)
            ->assertOk()
            ->assertSee('<title>System Article | Alenkosa</title>', false)
            ->assertDontSee('| Alenkosa | Alenkosa');
    }

    public function test_draft_project_is_not_publicly_visible(): void
    {
        $project = Project::create([
            'slug' => 'proyek-draf',
            'slug_en' => 'draft-project',
            'title' => ['id' => 'Proyek draf', 'en' => 'Draft project'],
            'published_at' => null,
        ]);

        $this->get('/portofolio/'.$project->slug)->assertNotFound();
    }

    public function test_signed_preview_shows_a_draft_and_is_noindex(): void
    {
        $project = Project::create([
            'slug' => 'proyek-draf',
            'slug_en' => 'draft-project',
            'title' => ['id' => 'Proyek draf', 'en' => 'Draft project'],
            'summary' => ['id' => 'Ringkasan.', 'en' => 'Summary.'],
            'body' => ['id' => 'Isi.', 'en' => 'Body.'],
            'body_html' => ['id' => '<p>Isi.</p>', 'en' => '<p>Body.</p>'],
            'published_at' => null,
        ]);

        $url = URL::temporarySignedRoute('preview.project', now()->addMinutes(10), $project);

        $this->get($url)
            ->assertOk()
            ->assertSee('Proyek draf')
            ->assertSee('noindex,nofollow');

        $this->get(route('preview.project', $project))->assertForbidden();
    }

    public function test_redirect_fallback_redirects_and_counts_hits(): void
    {
        $redirect = Redirect::create([
            'from_path' => '/halaman-lama',
            'to_path' => '/halaman-baru',
            'status_code' => 301,
        ]);

        $this->get('/halaman-lama')->assertRedirect('/halaman-baru');

        $this->assertSame(1, $redirect->fresh()->hits);
    }

    public function test_robots_follows_the_crawler_policy(): void
    {
        $this->get('/robots.txt')->assertOk()->assertDontSee('GPTBot');

        SiteSetting::query()->firstOrFail()->update(['ai_crawler_policy' => 'block_all']);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('GPTBot')
            ->assertSee('Disallow: /');
    }

    public function test_seo_outputs_render(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<sitemapindex', false)
            ->assertSee('/sitemaps/pages.xml', false);

        $this->get('/sitemaps/pages.xml')
            ->assertOk()
            ->assertSee('<urlset', false)
            ->assertSee('xhtml:link', false);

        $this->get('/sitemaps/articles.xml')
            ->assertOk()
            ->assertSee('<urlset', false)
            ->assertDontSee('dashboard-yang-berhenti-dibuka');

        $this->get('/sitemaps/projects.xml')
            ->assertOk()
            ->assertSee('<urlset', false)
            ->assertSee('erp-syukur-bersaudara')
            ->assertDontSee('dashboard-operasional');

        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# Alenkosa')
            ->assertSee('ERP Syukur Bersaudara')
            ->assertSee('No published articles yet.');

        $this->get('/llms-full.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# Alenkosa Full Content')
            ->assertSee('ERP Syukur Bersaudara')
            ->assertSee('No published articles yet.');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:');

        $this->get('/feed.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
            ->assertSee('<rss', false);
    }

    public function test_contact_form_stores_a_message(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Test User')
            ->set('email', 'test@example.com')
            ->set('message', 'This is a valid frontend test message.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'test@example.com',
            'name' => 'Test User',
        ]);
    }

    public function test_contact_form_honeypot_does_not_store(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Spam Bot')
            ->set('email', 'spam@example.com')
            ->set('message', 'This should not be stored.')
            ->set('website', 'https://spam.example.com')
            ->call('submit')
            ->assertSet('submitted', true);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_contact_form_marks_required_fields_and_associates_errors(): void
    {
        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'message'])
            ->assertSeeHtml('aria-required="true"')
            ->assertSeeHtml('id="contact-name-error"')
            ->assertSeeHtml('aria-describedby="contact-name-error"')
            ->assertSeeHtml('aria-invalid="true"')
            ->assertSeeHtml('role="alert"');
    }

    public function test_contact_form_validates_on_blur(): void
    {
        Livewire::test(ContactForm::class)
            ->set('email', 'not-an-email')
            ->assertHasErrors(['email'])
            ->assertSeeHtml('id="contact-email-error"');
    }

    public function test_contact_form_success_is_announced(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Test User')
            ->set('email', 'test@example.com')
            ->set('message', 'This message confirms the success state is announced.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSeeHtml('role="status"')
            ->assertSeeHtml('aria-live="polite"')
            ->assertSeeHtml('tabindex="-1"');
    }

    public function test_contact_form_queues_an_admin_notification(): void
    {
        Mail::fake();

        SiteSetting::query()->firstOrFail()->update(['contact_email' => 'hello@alenkosa.test']);

        Livewire::test(ContactForm::class)
            ->set('name', 'Test User')
            ->set('email', 'test@example.com')
            ->set('message', 'This message should trigger an email notification.')
            ->call('submit')
            ->assertHasNoErrors();

        Mail::assertQueued(ContactMessageReceived::class, function (ContactMessageReceived $mail) {
            return $mail->contactMessage->email === 'test@example.com';
        });
    }

    public function test_livewire_assets_only_load_on_pages_that_use_livewire(): void
    {
        $this->get('/')->assertOk()->assertSee('livewire', false);
        $this->get('/portofolio')->assertOk()->assertDontSee('livewire', false);
        $this->get('/artikel')->assertOk()->assertDontSee('livewire', false);
    }

    public function test_client_logos_have_webp_sources_and_dimensions(): void
    {
        $response = $this->get('/klien')->assertOk();

        $response->assertSee('<picture>', false);
        $response->assertSee('type="image/webp"', false);
        $response->assertSee('width="', false);
        $response->assertSee('height="', false);
    }

    public function test_site_setting_is_cached_and_invalidated_on_save(): void
    {
        $first = site_setting();
        $second = site_setting();

        $this->assertSame($first, $second);

        $first->update(['name' => 'Alenkosa Updated']);

        $this->assertSame('Alenkosa Updated', site_setting()?->name);
    }

    public function test_insights_eager_loads_article_categories(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get('/artikel')->assertOk();

        $categoryQueries = collect(DB::getQueryLog())
            ->filter(fn (array $query) => str_contains($query['query'], 'from "categories"'))
            ->count();

        DB::disableQueryLog();

        $this->assertSame(1, $categoryQueries);
    }

    public function test_unknown_page_returns_not_found(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound();
    }

    public function test_admin_area_requires_admin_user(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $regular = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regular)->get('/admin')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Panel Alenkosa');
    }

    public function test_admin_can_open_content_forms(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin/articles/create')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
        $this->actingAs($admin)->get('/admin/projects/create')->assertOk();
        $this->actingAs($admin)->get('/admin/clients')->assertOk();
        $this->actingAs($admin)->get('/admin/services')->assertOk();
        $this->actingAs($admin)->get('/admin/content')->assertOk();
        $this->actingAs($admin)->get('/admin/redirects')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();
        $this->actingAs($admin)->get('/admin/profile')->assertOk();
    }

    public function test_admin_content_forms_hide_slug_and_seo_by_default(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        foreach (['/admin/articles/create', '/admin/projects/create'] as $url) {
            $this->actingAs($admin)->get($url)
                ->assertOk()
                ->assertSee('Slug otomatis dari judul.')
                ->assertSee('Diisi otomatis saat simpan.')
                ->assertSee('Ubah manual')
                ->assertSee('x-show="manualSlug"', false)
                ->assertSee('x-show="manualSeo"', false)
                ->assertSee('data-wysiwyg-input="body_id"', false)
                ->assertSee('data-wysiwyg-input="body_en"', false);
        }
    }
}
