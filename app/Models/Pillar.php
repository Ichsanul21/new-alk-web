<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Pillar extends Model
{
    use HasTranslations;

    protected $fillable = ['title', 'lead', 'body', 'icon', 'sort_order'];

    protected function casts(): array
    {
        return ['title' => 'array', 'lead' => 'array', 'body' => 'array'];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
