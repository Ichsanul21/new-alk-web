<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasTranslations;

    protected $fillable = ['title', 'lead', 'body', 'bullets', 'best_for', 'icon', 'sort_order'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'lead' => 'array',
            'body' => 'array',
            'bullets' => 'array',
            'best_for' => 'array',
        ];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
