<?php

namespace App\Livewire\Admin\Clients;

use App\Models\Client;
use App\Support\ImagePipeline;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Klien')]
class ClientsIndex extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public string $name = '';

    public string $url = '';

    public string $logo_alt = '';

    public string $description_id = '';

    public string $description_en = '';

    public int $sort_order = 0;

    public bool $is_active = true;

    public $logo = null;

    public function edit(int $id): void
    {
        $client = Client::findOrFail($id);

        $this->editingId = $client->id;
        $this->name = $client->name;
        $this->url = $client->url ?? '';
        $this->logo_alt = $client->logo_alt ?? '';
        $this->description_id = $client->t('description', 'id') ?? '';
        $this->description_en = $client->t('description', 'en') ?? '';
        $this->sort_order = (int) $client->sort_order;
        $this->is_active = $client->is_active;
        $this->logo = null;
        $this->resetValidation();
    }

    public function cancel(): void
    {
        $this->reset(['editingId', 'name', 'url', 'logo_alt', 'description_id', 'description_en', 'sort_order', 'is_active', 'logo']);
        $this->is_active = true;
        $this->sort_order = 0;
        $this->resetValidation();
    }

    public function save(): void
    {
        $client = $this->editingId ? Client::findOrFail($this->editingId) : null;

        $this->validate([
            'name' => ['required', 'string', 'max:160'],
            'url' => ['nullable', 'url', 'max:255'],
            'logo' => [$client ? 'nullable' : 'required', 'image', 'max:4096'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $logoPath = $client?->logo_path;

        if ($this->logo) {
            $stored = ImagePipeline::store($this->logo, 'clients/uploads');
            $logoPath = $stored['path'];

            if ($client?->logo_path && str_starts_with($client->logo_path, 'clients/uploads/')) {
                ImagePipeline::delete($client->logo_path);
            }
        }

        $payload = [
            'name' => $this->name,
            'logo_path' => $logoPath,
            'logo_alt' => $this->logo_alt ?: $this->name,
            'url' => $this->url ?: null,
            'description' => ['id' => $this->description_id, 'en' => $this->description_en],
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($client) {
            $client->update($payload);
            session()->flash('status', 'Klien diperbarui.');
        } else {
            Client::create($payload);
            session()->flash('status', 'Klien ditambahkan.');
        }

        $this->cancel();
    }

    public function toggleActive(int $id): void
    {
        $client = Client::findOrFail($id);
        $client->update(['is_active' => ! $client->is_active]);
    }

    public function delete(int $id): void
    {
        $client = Client::findOrFail($id);

        if ($client->logo_path && str_starts_with($client->logo_path, 'clients/uploads/')) {
            ImagePipeline::delete($client->logo_path);
        }

        $client->delete();
        session()->flash('status', 'Klien dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.clients.index', [
            'clients' => Client::ordered()->get(),
        ]);
    }
}
