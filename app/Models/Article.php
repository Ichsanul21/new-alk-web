<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use HasTranslations;

    protected $fillable = [
        'category_id',
        'author_id',
        'slug',
        'slug_en',
        'title',
        'excerpt',
        'body',
        'body_html',
        'ai_summary',
        'icon',
        'cover_path',
        'cover_alt',
        'published_at',
        'is_featured',
        'is_sample',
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
            'excerpt' => 'array',
            'body' => 'array',
            'body_html' => 'array',
            'ai_summary' => 'array',
            'meta_title' => 'array',
            'meta_description' => 'array',
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeOrdered($query)
    {
        return $query->orderByDesc('published_at');
    }

    public function slugForLocale(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? $this->slug_en : $this->slug;
    }
}
