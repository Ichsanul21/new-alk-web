<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'logo_path', 'logo_alt', 'url', 'description', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['description' => 'array', 'is_active' => 'boolean'];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
