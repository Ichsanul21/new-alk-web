<?php

namespace App\Livewire\Admin;

use App\Models\SiteSetting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Pengaturan')]
class Settings extends Component
{
    public string $name = 'Alenkosa';

    public string $tagline = 'Tech Development & Intelligence Company';

    public string $hero_eyebrow_id = '';

    public string $hero_eyebrow_en = '';

    public string $hero_title_top_id = '';

    public string $hero_title_top_en = '';

    public string $hero_title_highlight_id = '';

    public string $hero_title_highlight_en = '';

    public string $hero_title_bottom_id = '';

    public string $hero_title_bottom_en = '';

    public string $hero_subhead_id = '';

    public string $hero_subhead_en = '';

    public string $hero_tags_id = '';

    public string $hero_tags_en = '';

    public string $hero_primary_cta_id = '';

    public string $hero_primary_cta_en = '';

    public string $hero_secondary_cta_id = '';

    public string $hero_secondary_cta_en = '';

    public string $about_lead_id = '';

    public string $about_lead_en = '';

    public string $about_body_1_id = '';

    public string $about_body_1_en = '';

    public string $about_body_2_id = '';

    public string $about_body_2_en = '';

    public string $vision_id = '';

    public string $vision_en = '';

    public string $contact_whatsapp = '';

    public string $contact_whatsapp_url = '';

    public string $contact_whatsapp_message_id = '';

    public string $contact_whatsapp_message_en = '';

    public string $contact_email = '';

    public string $contact_address = '';

    public string $footer_tagline_id = '';

    public string $footer_tagline_en = '';

    public string $meta_title_id = '';

    public string $meta_title_en = '';

    public string $meta_description_id = '';

    public string $meta_description_en = '';

    public string $og_image = '';

    public string $ai_crawler_policy = 'allow_all';

    public function mount(): void
    {
        $setting = SiteSetting::query()->first();

        if (! $setting) {
            return;
        }

        foreach ([
            'name', 'tagline', 'contact_whatsapp', 'contact_whatsapp_url', 'contact_email',
            'contact_address', 'og_image', 'ai_crawler_policy',
        ] as $field) {
            $this->{$field} = (string) ($setting->{$field} ?? $this->{$field});
        }

        $translatable = [
            'hero_eyebrow', 'hero_title_top', 'hero_title_highlight', 'hero_title_bottom',
            'hero_subhead', 'hero_primary_cta', 'hero_secondary_cta', 'about_lead',
            'about_body_1', 'about_body_2', 'vision', 'contact_whatsapp_message',
            'footer_tagline', 'meta_title', 'meta_description',
        ];

        foreach ($translatable as $field) {
            $this->{$field.'_id'} = $setting->t($field, 'id') ?? '';
            $this->{$field.'_en'} = $setting->t($field, 'en') ?? '';
        }

        $this->hero_tags_id = implode("\n", $setting->translatedArray('hero_tags', 'id'));
        $this->hero_tags_en = implode("\n", $setting->translatedArray('hero_tags', 'en'));
    }

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:160'],
            'contact_whatsapp_url' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:180'],
            'meta_title_id' => ['nullable', 'string', 'max:60'],
            'meta_title_en' => ['nullable', 'string', 'max:60'],
            'meta_description_id' => ['nullable', 'string', 'max:160'],
            'meta_description_en' => ['nullable', 'string', 'max:160'],
        ]);

        $setting = SiteSetting::query()->first() ?? new SiteSetting;

        $setting->fill([
            'name' => $this->name,
            'tagline' => $this->tagline,
            'hero_eyebrow' => ['id' => $this->hero_eyebrow_id, 'en' => $this->hero_eyebrow_en],
            'hero_title_top' => ['id' => $this->hero_title_top_id, 'en' => $this->hero_title_top_en],
            'hero_title_highlight' => ['id' => $this->hero_title_highlight_id, 'en' => $this->hero_title_highlight_en],
            'hero_title_bottom' => ['id' => $this->hero_title_bottom_id, 'en' => $this->hero_title_bottom_en],
            'hero_subhead' => ['id' => $this->hero_subhead_id, 'en' => $this->hero_subhead_en],
            'hero_tags' => [
                'id' => $this->lines($this->hero_tags_id),
                'en' => $this->lines($this->hero_tags_en),
            ],
            'hero_primary_cta' => ['id' => $this->hero_primary_cta_id, 'en' => $this->hero_primary_cta_en],
            'hero_secondary_cta' => ['id' => $this->hero_secondary_cta_id, 'en' => $this->hero_secondary_cta_en],
            'about_lead' => ['id' => $this->about_lead_id, 'en' => $this->about_lead_en],
            'about_body_1' => ['id' => $this->about_body_1_id, 'en' => $this->about_body_1_en],
            'about_body_2' => ['id' => $this->about_body_2_id, 'en' => $this->about_body_2_en],
            'vision' => ['id' => $this->vision_id, 'en' => $this->vision_en],
            'contact_whatsapp' => $this->contact_whatsapp ?: null,
            'contact_whatsapp_url' => $this->contact_whatsapp_url ?: null,
            'contact_whatsapp_message' => [
                'id' => $this->contact_whatsapp_message_id,
                'en' => $this->contact_whatsapp_message_en,
            ],
            'contact_email' => $this->contact_email ?: null,
            'contact_address' => $this->contact_address ?: null,
            'footer_tagline' => ['id' => $this->footer_tagline_id, 'en' => $this->footer_tagline_en],
            'meta_title' => ['id' => $this->meta_title_id, 'en' => $this->meta_title_en],
            'meta_description' => ['id' => $this->meta_description_id, 'en' => $this->meta_description_en],
            'og_image' => $this->og_image ?: null,
            'ai_crawler_policy' => $this->ai_crawler_policy,
        ]);

        $setting->save();

        session()->flash('status', 'Pengaturan disimpan.');
    }

    private function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value) ?: [])));
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}
