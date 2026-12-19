<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CopyLintTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_copy_lint_passes_on_seeded_content(): void
    {
        $this->artisan('copy:lint')->assertSuccessful();
    }

    public function test_copy_lint_flags_banned_terms(): void
    {
        Article::create([
            'slug' => 'artikel-terlarang',
            'slug_en' => 'banned-article',
            'title' => ['id' => 'Solusi terbaik untuk tim', 'en' => 'The ultimate solution'],
            'excerpt' => ['id' => 'Ringkasan.', 'en' => 'Summary.'],
            'body' => ['id' => 'Isi.', 'en' => 'Body.'],
        ]);

        $this->artisan('copy:lint')->assertFailed();
    }
}
