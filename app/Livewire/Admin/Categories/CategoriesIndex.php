<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Kategori')]
class CategoriesIndex extends Component
{
    public ?int $editingId = null;

    public string $slug = '';

    public string $slug_en = '';

    public string $name_id = '';

    public string $name_en = '';

    public string $description_id = '';

    public string $description_en = '';

    public int $sort_order = 0;

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);

        $this->editingId = $category->id;
        $this->slug = $category->slug;
        $this->slug_en = $category->slug_en;
        $this->name_id = $category->t('name', 'id') ?? '';
        $this->name_en = $category->t('name', 'en') ?? '';
        $this->description_id = $category->t('description', 'id') ?? '';
        $this->description_en = $category->t('description', 'en') ?? '';
        $this->sort_order = (int) $category->sort_order;
        $this->resetValidation();
    }

    public function cancel(): void
    {
        $this->reset([
            'editingId', 'slug', 'slug_en', 'name_id', 'name_en',
            'description_id', 'description_en', 'sort_order',
        ]);
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate([
            'name_id' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:160'],
            'slug_en' => ['nullable', 'string', 'max:160'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $slug = $this->slug ?: str()->slug($this->name_id);
        $slugEn = $this->slug_en ?: str()->slug($this->name_en);

        $exists = Category::query()
            ->where(fn ($query) => $query->where('slug', $slug)->orWhere('slug_en', $slugEn)->orWhere('slug', $slugEn)->orWhere('slug_en', $slug))
            ->when($this->editingId, fn ($query) => $query->whereKeyNot($this->editingId))
            ->exists();

        if ($exists) {
            $this->addError('slug', 'Slug kategori sudah dipakai.');

            return;
        }

        $payload = [
            'slug' => $slug,
            'slug_en' => $slugEn,
            'name' => ['id' => $this->name_id, 'en' => $this->name_en],
            'description' => ['id' => $this->description_id, 'en' => $this->description_en],
            'sort_order' => $this->sort_order,
        ];

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Kategori diperbarui.');
        } else {
            Category::create($payload);
            session()->flash('status', 'Kategori ditambahkan.');
        }

        $this->cancel();
    }

    public function delete(int $id): void
    {
        Category::findOrFail($id)->delete();
        session()->flash('status', 'Kategori dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.categories.index', [
            'categories' => Category::ordered()->get(),
        ]);
    }
}
