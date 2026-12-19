<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectImage extends Model
{
    use HasTranslations;

    protected $fillable = ['project_id', 'path', 'alt', 'caption', 'sort_order'];

    protected function casts(): array
    {
        return ['alt' => 'array', 'caption' => 'array'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
