<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Artikel')]
class ArticlesIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public array $selected = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function selectAll(): void
    {
        $this->selected = Article::query()->pluck('id')->map(fn ($id) => (string) $id)->all();
    }

    public function clearSelection(): void
    {
        $this->selected = [];
    }

    public function bulkDelete(): void
    {
        $ids = array_map('intval', $this->selected);

        if ($ids === []) {
            return;
        }

        Article::whereIn('id', $ids)->delete();
        $this->selected = [];
        session()->flash('status', 'Artikel terpilih dihapus.');
    }

    public function bulkPublish(): void
    {
        $ids = array_map('intval', $this->selected);

        if ($ids === []) {
            return;
        }

        Article::whereIn('id', $ids)->whereNull('published_at')->update(['published_at' => now()]);
        $this->selected = [];
        session()->flash('status', 'Artikel terpilih diterbitkan.');
    }

    public function bulkUnpublish(): void
    {
        $ids = array_map('intval', $this->selected);

        if ($ids === []) {
            return;
        }

        Article::whereIn('id', $ids)->update(['published_at' => null]);
        $this->selected = [];
        session()->flash('status', 'Artikel terpilih dikembalikan ke draf.');
    }

    public function delete(int $id): void
    {
        Article::findOrFail($id)->delete();
        session()->flash('status', 'Artikel dihapus.');
    }

    public function render()
    {
        $articles = Article::query()
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('title->id', 'like', '%'.$this->search.'%')
                        ->orWhere('title->en', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%');
                });
            })
            ->latest('updated_at')
            ->paginate(12);

        return view('livewire.admin.articles.index', compact('articles'));
    }
}
