<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Layanan')]
class ServicesIndex extends Component
{
    public ?int $editingId = null;

    public string $title_id = '';

    public string $title_en = '';

    public string $lead_id = '';

    public string $lead_en = '';

    public string $body_id = '';

    public string $body_en = '';

    public string $bullets_id = '';

    public string $bullets_en = '';

    public string $best_for_id = '';

    public string $best_for_en = '';

    public string $icon = 'software';

    public int $sort_order = 0;

    public function edit(int $id): void
    {
        $service = Service::findOrFail($id);

        $this->editingId = $service->id;
        $this->title_id = $service->t('title', 'id') ?? '';
        $this->title_en = $service->t('title', 'en') ?? '';
        $this->lead_id = $service->t('lead', 'id') ?? '';
        $this->lead_en = $service->t('lead', 'en') ?? '';
        $this->body_id = $service->t('body', 'id') ?? '';
        $this->body_en = $service->t('body', 'en') ?? '';
        $this->bullets_id = implode("\n", $service->translatedArray('bullets', 'id'));
        $this->bullets_en = implode("\n", $service->translatedArray('bullets', 'en'));
        $this->best_for_id = $service->t('best_for', 'id') ?? '';
        $this->best_for_en = $service->t('best_for', 'en') ?? '';
        $this->icon = $service->icon ?: 'software';
        $this->sort_order = (int) $service->sort_order;
        $this->resetValidation();
    }

    public function cancel(): void
    {
        $this->reset([
            'editingId', 'title_id', 'title_en', 'lead_id', 'lead_en', 'body_id', 'body_en',
            'bullets_id', 'bullets_en', 'best_for_id', 'best_for_en', 'icon', 'sort_order',
        ]);
        $this->icon = 'software';
        $this->sort_order = 0;
        $this->resetValidation();
    }

    public function save(): void
    {
        $service = $this->editingId ? Service::findOrFail($this->editingId) : null;

        $this->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'lead_id' => ['nullable', 'string', 'max:255'],
            'lead_en' => ['nullable', 'string', 'max:255'],
            'body_id' => ['nullable', 'string'],
            'body_en' => ['nullable', 'string'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $payload = [
            'title' => ['id' => $this->title_id, 'en' => $this->title_en],
            'lead' => ['id' => $this->lead_id, 'en' => $this->lead_en],
            'body' => ['id' => $this->body_id, 'en' => $this->body_en],
            'bullets' => [
                'id' => $this->lines($this->bullets_id),
                'en' => $this->lines($this->bullets_en),
            ],
            'best_for' => ['id' => $this->best_for_id, 'en' => $this->best_for_en],
            'icon' => $this->icon,
            'sort_order' => $this->sort_order,
        ];

        if ($service) {
            $service->update($payload);
            session()->flash('status', 'Layanan diperbarui.');
        } else {
            Service::create($payload);
            session()->flash('status', 'Layanan ditambahkan.');
        }

        $this->cancel();
    }

    public function delete(int $id): void
    {
        Service::findOrFail($id)->delete();
        session()->flash('status', 'Layanan dihapus.');
    }

    private function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value) ?: [])));
    }

    public function render()
    {
        return view('livewire.admin.services.index', [
            'services' => Service::ordered()->get(),
        ]);
    }
}
