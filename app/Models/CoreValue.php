<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class CoreValue extends Model
{
    use HasTranslations;

    protected $table = 'core_values';

    protected $fillable = ['label', 'definition', 'sort_order'];

    protected function casts(): array
    {
        return ['label' => 'array', 'definition' => 'array'];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
