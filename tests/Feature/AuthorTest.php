<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_author_page_renders_in_both_locales(): void
    {
        $author = User::factory()->create([
            'name' => 'Penulis Uji',
            'slug' => 'penulis-uji',
            'job_title' => 'Editor',
            'bio' => ['id' => 'Bio penulis dalam bahasa Indonesia.', 'en' => 'Author bio in English.'],
            'is_active' => true,
            'is_admin' => true,
        ]);

        Article::create([
            'author_id' => $author->id,
            'slug' => 'artikel-penulis',
            'slug_en' => 'author-article',
            'title' => ['id' => 'Artikel penulis', 'en' => 'Author article'],
            'excerpt' => ['id' => 'Ringkasan.', 'en' => 'Summary.'],
            'body' => ['id' => 'Isi.', 'en' => 'Body.'],
            'published_at' => now()->subDay(),
        ]);

        $this->get('/penulis/penulis-uji')
            ->assertOk()
            ->assertSee('Penulis Uji')
            ->assertSee('Bio penulis dalam bahasa Indonesia.')
            ->assertSee('Artikel penulis');

        $this->get('/en/authors/penulis-uji')
            ->assertOk()
            ->assertSee('Penulis Uji')
            ->assertSee('Author bio in English.')
            ->assertSee('Author article');

        $this->get('/penulis/tidak-ada')->assertNotFound();
    }
}
