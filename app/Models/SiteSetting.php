<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasTranslations;

    protected static function booted(): void
    {
        static::saved(static function (): void {
            app()->forgetInstance('site.setting.cache');
        });

        static::deleted(static function (): void {
            app()->forgetInstance('site.setting.cache');
        });
    }

    protected $fillable = [
        'name',
        'tagline',
        'hero_eyebrow',
        'hero_title_top',
        'hero_title_highlight',
        'hero_title_bottom',
        'hero_subhead',
        'hero_tags',
        'hero_primary_cta',
        'hero_secondary_cta',
        'intro',
        'about_lead',
        'about_body_1',
        'about_body_2',
        'vision',
        'contact_whatsapp',
        'contact_whatsapp_url',
        'contact_whatsapp_message',
        'contact_email',
        'contact_address',
        'footer_tagline',
        'meta_title',
        'meta_description',
        'og_image',
        'ai_crawler_policy',
    ];

    protected function casts(): array
    {
        return [
            'hero_eyebrow' => 'array',
            'hero_title_top' => 'array',
            'hero_title_highlight' => 'array',
            'hero_title_bottom' => 'array',
            'hero_subhead' => 'array',
            'hero_tags' => 'array',
            'hero_primary_cta' => 'array',
            'hero_secondary_cta' => 'array',
            'intro' => 'array',
            'about_lead' => 'array',
            'about_body_1' => 'array',
            'about_body_2' => 'array',
            'vision' => 'array',
            'contact_whatsapp_message' => 'array',
            'footer_tagline' => 'array',
            'meta_title' => 'array',
            'meta_description' => 'array',
        ];
    }

    public static function current(): ?self
    {
        return static::query()->first();
    }

    public function heroTags(?string $locale = null): array
    {
        return $this->translatedArray('hero_tags', $locale);
    }
}
