<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasTranslations;

    protected $fillable = ['slug', 'slug_en', 'name', 'description', 'sort_order'];

    protected function casts(): array
    {
        return ['name' => 'array', 'description' => 'array'];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function slugForLocale(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? $this->slug_en : $this->slug;
    }
}
