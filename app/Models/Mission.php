<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasTranslations;

    protected $fillable = ['body', 'sort_order'];

    protected function casts(): array
    {
        return ['body' => 'array'];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
