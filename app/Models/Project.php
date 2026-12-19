<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasTranslations;

    protected $fillable = [
        'client_id',
        'slug',
        'slug_en',
        'title',
        'summary',
        'body',
        'body_html',
        'ai_summary',
        'icon',
        'cover_path',
        'cover_alt',
        'project_url',
        'project_url_secondary',
        'completed_at',
        'published_at',
        'is_featured',
        'is_sample',
        'sort_order',
        'meta_title',
        'meta_description',
        'og_image',
        'robots',
        'schema_type',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'summary' => 'array',
            'body' => 'array',
            'body_html' => 'array',
            'ai_summary' => 'array',
            'meta_title' => 'array',
            'meta_description' => 'array',
            'completed_at' => 'date',
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('published_at');
    }

    public function slugForLocale(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? $this->slug_en : $this->slug;
    }
}
