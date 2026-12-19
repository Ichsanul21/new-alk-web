<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Redirect;
use App\Support\ImagePipeline;
use App\Support\SeoDefaults;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Portofolio')]
class ProjectForm extends Component
{
    use WithFileUploads;

    public ?Project $project = null;

    public ?int $client_id = null;

    public string $title_id = '';

    public string $title_en = '';

    public string $slug = '';

    public string $slug_en = '';

    public string $summary_id = '';

    public string $summary_en = '';

    public string $body_id = '';

    public string $body_en = '';

    public string $ai_summary_id = '';

    public string $ai_summary_en = '';

    public string $meta_title_id = '';

    public string $meta_title_en = '';

    public string $meta_description_id = '';

    public string $meta_description_en = '';

    public string $project_url = '';

    public string $project_url_secondary = '';

    public string $completed_at = '';

    public string $published_at = '';

    public string $icon = 'work';

    public string $cover_path = '';

    public string $cover_alt = '';

    public string $robots = 'index,follow,max-image-preview:large';

    public string $schema_type = 'CreativeWork';

    public bool $is_featured = false;

    public bool $showPreview = false;

    public bool $slugManual = false;

    public bool $slugEnManual = false;

    public bool $coverAltManual = false;

    public int $sort_order = 0;

    public $cover = null;

    public array $gallery = [];

    public function mount(?Project $project = null): void
    {
        if (! $project) {
            return;
        }

        $this->project = $project;
        $this->client_id = $project->client_id;
        $this->title_id = $project->t('title', 'id') ?? '';
        $this->title_en = $project->t('title', 'en') ?? '';
        $this->slug = $project->slug;
        $this->slug_en = $project->slug_en;
        $this->summary_id = $project->t('summary', 'id') ?? '';
        $this->summary_en = $project->t('summary', 'en') ?? '';
        $this->body_id = $project->t('body', 'id') ?? '';
        $this->body_en = $project->t('body', 'en') ?? '';
        $this->ai_summary_id = $project->t('ai_summary', 'id') ?? '';
        $this->ai_summary_en = $project->t('ai_summary', 'en') ?? '';
        $this->meta_title_id = $project->t('meta_title', 'id') ?? '';
        $this->meta_title_en = $project->t('meta_title', 'en') ?? '';
        $this->meta_description_id = $project->t('meta_description', 'id') ?? '';
        $this->meta_description_en = $project->t('meta_description', 'en') ?? '';
        $this->project_url = $project->project_url ?? '';
        $this->project_url_secondary = $project->project_url_secondary ?? '';
        $this->completed_at = $project->completed_at?->format('Y-m-d') ?? '';
        $this->published_at = $project->published_at?->format('Y-m-d\TH:i') ?? '';
        $this->icon = $project->icon ?: 'work';
        $this->cover_path = $project->cover_path ?? '';
        $this->cover_alt = $project->cover_alt ?? '';
        $this->robots = $project->robots ?: 'index,follow,max-image-preview:large';
        $this->schema_type = $project->schema_type ?: 'CreativeWork';
        $this->is_featured = (bool) $project->is_featured;
        $this->sort_order = (int) $project->sort_order;
        $this->slugManual = filled($this->slug);
        $this->slugEnManual = filled($this->slug_en);
        $this->coverAltManual = filled($this->cover_alt);
    }

    public function updatedTitleId(): void
    {
        if (! $this->slugManual) {
            $this->slug = Str::slug($this->title_id);
        }

        if (! $this->coverAltManual) {
            $this->cover_alt = trim($this->title_id);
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

    public function updatedCoverAlt(): void
    {
        $this->coverAltManual = trim($this->cover_alt) !== '';
    }

    public function save(): void
    {
        $this->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'slug_en' => ['nullable', 'string', 'max:200'],
            'summary_id' => ['nullable', 'string', 'max:500'],
            'summary_en' => ['nullable', 'string', 'max:500'],
            'body_id' => ['nullable', 'string'],
            'body_en' => ['nullable', 'string'],
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'project_url_secondary' => ['nullable', 'url', 'max:255'],
            'completed_at' => ['nullable', 'date'],
            'published_at' => ['nullable', 'date'],
            'cover' => ['nullable', 'image', 'max:6144'],
            'gallery.*' => ['nullable', 'image', 'max:6144'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $slug = $this->slug ?: Str::slug($this->title_id);
        $slugEn = $this->slug_en ?: Str::slug($this->title_en);

        $slugExists = Project::query()
            ->where('slug', $slug)
            ->when($this->project, fn ($query) => $query->whereKeyNot($this->project->id))
            ->exists();

        $slugEnExists = Project::query()
            ->where('slug_en', $slugEn)
            ->when($this->project, fn ($query) => $query->whereKeyNot($this->project->id))
            ->exists();

        if ($slugExists || $slugEnExists) {
            $this->addError('slug', 'Slug sudah dipakai proyek lain.');

            return;
        }

        if ($this->cover) {
            $stored = ImagePipeline::store($this->cover, 'projects');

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
        $this->meta_description_id = SeoDefaults::fill($this->meta_description_id, SeoDefaults::metaDescription($this->summary_id, $this->body_id));
        $this->meta_description_en = SeoDefaults::fill($this->meta_description_en, SeoDefaults::metaDescription($this->summary_en, $this->body_en));
        $this->schema_type = SeoDefaults::fill($this->schema_type, 'CreativeWork');
        $this->robots = SeoDefaults::fill($this->robots, 'index,follow,max-image-preview:large');

        $payload = [
            'client_id' => $this->client_id,
            'slug' => $slug,
            'slug_en' => $slugEn,
            'title' => ['id' => $this->title_id, 'en' => $this->title_en],
            'summary' => ['id' => $this->summary_id, 'en' => $this->summary_en],
            'body' => ['id' => $this->body_id, 'en' => $this->body_en],
            'body_html' => $bodyHtml,
            'ai_summary' => ['id' => $this->ai_summary_id, 'en' => $this->ai_summary_en],
            'meta_title' => ['id' => $this->meta_title_id, 'en' => $this->meta_title_en],
            'meta_description' => ['id' => $this->meta_description_id, 'en' => $this->meta_description_en],
            'project_url' => $this->project_url ?: null,
            'project_url_secondary' => $this->project_url_secondary ?: null,
            'completed_at' => $this->completed_at ?: null,
            'published_at' => $this->published_at ? Carbon::parse($this->published_at) : null,
            'is_featured' => $this->is_featured,
            'icon' => $this->icon,
            'cover_path' => $this->cover_path ?: null,
            'cover_alt' => $this->cover_alt ?: $this->title_id,
            'robots' => $this->robots ?: 'index,follow,max-image-preview:large',
            'schema_type' => $this->schema_type ?: 'CreativeWork',
            'sort_order' => $this->sort_order,
        ];

        if ($this->project) {
            if ($this->project->slug && $this->project->slug !== $slug) {
                Redirect::record('/portofolio/'.$this->project->slug, '/portofolio/'.$slug);
            }

            if ($this->project->slug_en && $this->project->slug_en !== $slugEn) {
                Redirect::record('/en/work/'.$this->project->slug_en, '/en/work/'.$slugEn);
            }

            $this->project->update($payload);
            $project = $this->project;
        } else {
            $project = Project::create($payload);
        }

        $startOrder = (int) ($project->images()->max('sort_order') ?? -1) + 1;

        foreach ($this->gallery as $index => $image) {
            $stored = ImagePipeline::store($image, 'projects/gallery');

            $project->images()->create([
                'path' => $stored['path'],
                'alt' => ['id' => $this->title_id, 'en' => $this->title_en],
                'sort_order' => $startOrder + $index,
            ]);
        }

        $this->gallery = [];
        session()->flash('status', 'Proyek disimpan.');

        $this->redirectRoute('admin.projects.edit', $project);
    }

    public function deleteImage(int $id): void
    {
        $image = ProjectImage::findOrFail($id);

        if ($this->project && $image->project_id !== $this->project->id) {
            return;
        }

        ImagePipeline::delete($image->path);
        $image->delete();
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

        $fields = [$this->title_id, $this->title_en, $this->summary_id, $this->summary_en, $this->body_id, $this->body_en];
        $filled = count(array_filter($fields, fn ($value) => trim($value) !== ''));

        return view('livewire.admin.projects.form', [
            'clients' => Client::active()->ordered()->get(),
            'images' => $this->project?->images()->get() ?? collect(),
            'previewHtml' => $previewHtml,
            'completeness' => (int) round($filled / count($fields) * 100),
        ]);
    }

    public function togglePreview(): void
    {
        $this->showPreview = ! $this->showPreview;
    }
}
