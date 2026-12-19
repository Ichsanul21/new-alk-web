<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use App\Models\Category;
use App\Models\Redirect;
use App\Models\User;
use App\Support\ImagePipeline;
use App\Support\SeoDefaults;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Artikel')]
class ArticleForm extends Component
{
    use WithFileUploads;

    public ?Article $article = null;

    public ?int $category_id = null;

    public ?int $author_id = null;

    public bool $showPreview = false;

    public bool $slugManual = false;

    public bool $slugEnManual = false;

    public string $title_id = '';

    public string $title_en = '';

    public string $slug = '';

    public string $slug_en = '';

    public string $excerpt_id = '';

    public string $excerpt_en = '';

    public string $body_id = '';

    public string $body_en = '';

    public string $ai_summary_id = '';

    public string $ai_summary_en = '';

    public string $meta_title_id = '';

    public string $meta_title_en = '';

    public string $meta_description_id = '';

    public string $meta_description_en = '';

    public string $published_at = '';

    public bool $is_featured = false;

    public string $icon = 'notes';

    public string $cover_path = '';

    public $cover = null;

    public function mount(?Article $article = null): void
    {
        if (! $article) {
            return;
        }

        $this->article = $article;
        $this->category_id = $article->category_id;
        $this->author_id = $article->author_id;
        $this->title_id = $article->t('title', 'id') ?? '';
        $this->title_en = $article->t('title', 'en') ?? '';
        $this->slug = $article->slug;
        $this->slug_en = $article->slug_en;
        $this->excerpt_id = $article->t('excerpt', 'id') ?? '';
        $this->excerpt_en = $article->t('excerpt', 'en') ?? '';
        $this->body_id = $article->t('body', 'id') ?? '';
        $this->body_en = $article->t('body', 'en') ?? '';
        $this->ai_summary_id = $article->t('ai_summary', 'id') ?? '';
        $this->ai_summary_en = $article->t('ai_summary', 'en') ?? '';
        $this->meta_title_id = $article->t('meta_title', 'id') ?? '';
        $this->meta_title_en = $article->t('meta_title', 'en') ?? '';
        $this->meta_description_id = $article->t('meta_description', 'id') ?? '';
        $this->meta_description_en = $article->t('meta_description', 'en') ?? '';
        $this->published_at = $article->published_at?->format('Y-m-d\TH:i') ?? '';
        $this->is_featured = (bool) $article->is_featured;
        $this->icon = $article->icon ?: 'notes';
        $this->cover_path = $article->cover_path ?? '';
        $this->slugManual = filled($this->slug);
        $this->slugEnManual = filled($this->slug_en);
    }

    public function updatedTitleId(): void
    {
        if (! $this->slugManual) {
            $this->slug = Str::slug($this->title_id);
        }
    }

    public function updatedTitleEn(): void
    {
        if (! $this->slugEnManual) {
            $this->slug_en = Str::slug($this->title_en);
        }
    }

    public function updatedSlug(): void
    {
        $this->slugManual = trim($this->slug) !== '';
    }

    public function updatedSlugEn(): void
    {
        $this->slugEnManual = trim($this->slug_en) !== '';
    }

    public function save(): void
    {
        $validated = $this->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'slug_en' => ['nullable', 'string', 'max:200'],
            'excerpt_id' => ['nullable', 'string', 'max:500'],
            'excerpt_en' => ['nullable', 'string', 'max:500'],
            'body_id' => ['nullable', 'string'],
            'body_en' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'cover' => ['nullable', 'image', 'max:5120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $slug = $this->slug ?: Str::slug($this->title_id);
        $slugEn = $this->slug_en ?: Str::slug($this->title_en);

        $slugExists = Article::query()
            ->where('slug', $slug)
            ->when($this->article, fn ($query) => $query->whereKeyNot($this->article->id))
            ->exists();

        $slugEnExists = Article::query()
            ->where('slug_en', $slugEn)
            ->when($this->article, fn ($query) => $query->whereKeyNot($this->article->id))
            ->exists();

        if ($slugExists || $slugEnExists) {
            $this->addError('slug', 'Slug sudah dipakai artikel lain.');

            return;
        }

        if ($this->cover) {
            $stored = ImagePipeline::store($this->cover, 'articles');

            if ($this->cover_path) {
                ImagePipeline::delete($this->cover_path);
            }

            $this->cover_path = $stored['path'];
        }

        $bodyHtml = [
            'id' => Str::markdown($this->body_id, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
            'en' => Str::markdown($this->body_en, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
        ];

        $this->meta_title_id = SeoDefaults::fill($this->meta_title_id, SeoDefaults::metaTitle($this->title_id));
        $this->meta_title_en = SeoDefaults::fill($this->meta_title_en, SeoDefaults::metaTitle($this->title_en));
        $this->meta_description_id = SeoDefaults::fill($this->meta_description_id, SeoDefaults::metaDescription($this->excerpt_id, $this->body_id));
        $this->meta_description_en = SeoDefaults::fill($this->meta_description_en, SeoDefaults::metaDescription($this->excerpt_en, $this->body_en));

        $payload = [
            'author_id' => $this->author_id ?: auth()->id(),
            'category_id' => $this->category_id,
            'slug' => $slug,
            'slug_en' => $slugEn,
            'title' => ['id' => $this->title_id, 'en' => $this->title_en],
            'excerpt' => ['id' => $this->excerpt_id, 'en' => $this->excerpt_en],
            'body' => ['id' => $this->body_id, 'en' => $this->body_en],
            'body_html' => $bodyHtml,
            'ai_summary' => ['id' => $this->ai_summary_id, 'en' => $this->ai_summary_en],
            'meta_title' => ['id' => $this->meta_title_id, 'en' => $this->meta_title_en],
            'meta_description' => ['id' => $this->meta_description_id, 'en' => $this->meta_description_en],
            'published_at' => $this->published_at ? Carbon::parse($this->published_at) : null,
            'is_featured' => $this->is_featured,
            'icon' => $this->icon,
            'cover_path' => $this->cover_path ?: null,
            'cover_alt' => $this->article?->cover_alt ?: $this->title_id,
            'robots' => $this->article?->robots ?: 'index,follow,max-image-preview:large',
            'schema_type' => $this->article?->schema_type ?: 'BlogPosting',
        ];

        if ($this->article) {
            if ($this->article->slug && $this->article->slug !== $slug) {
                Redirect::record('/artikel/'.$this->article->slug, '/artikel/'.$slug);
            }

            if ($this->article->slug_en && $this->article->slug_en !== $slugEn) {
                Redirect::record('/en/articles/'.$this->article->slug_en, '/en/articles/'.$slugEn);
            }

            $this->article->update($payload);
            $article = $this->article;
        } else {
            $article = Article::create($payload);
        }

        session()->flash('status', 'Artikel disimpan.');

        $this->redirectRoute('admin.articles.edit', $article);
    }

    public function togglePreview(): void
    {
        $this->showPreview = ! $this->showPreview;
    }

    public function render()
    {
        $previewHtml = null;

        if ($this->showPreview) {
            $previewHtml = [
                'id' => Str::markdown($this->body_id, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
                'en' => Str::markdown($this->body_en, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
            ];
        }

        $fields = [$this->title_id, $this->title_en, $this->excerpt_id, $this->excerpt_en, $this->body_id, $this->body_en];
        $filled = count(array_filter($fields, fn ($value) => trim($value) !== ''));

        return view('livewire.admin.articles.form', [
            'categories' => Category::ordered()->get(),
            'authors' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'previewHtml' => $previewHtml,
            'completeness' => (int) round($filled / count($fields) * 100),
        ]);
    }
}
