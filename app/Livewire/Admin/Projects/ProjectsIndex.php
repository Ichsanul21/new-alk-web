<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Portofolio')]
class ProjectsIndex extends Component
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
        $this->selected = Project::query()->pluck('id')->map(fn ($id) => (string) $id)->all();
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

        Project::whereIn('id', $ids)->delete();
        $this->selected = [];
        session()->flash('status', 'Proyek terpilih dihapus.');
    }

    public function bulkPublish(): void
    {
        $ids = array_map('intval', $this->selected);

        if ($ids === []) {
            return;
        }

        Project::whereIn('id', $ids)->whereNull('published_at')->update(['published_at' => now()]);
        $this->selected = [];
        session()->flash('status', 'Proyek terpilih diterbitkan.');
    }

    public function bulkUnpublish(): void
    {
        $ids = array_map('intval', $this->selected);

        if ($ids === []) {
            return;
        }

        Project::whereIn('id', $ids)->update(['published_at' => null]);
        $this->selected = [];
        session()->flash('status', 'Proyek terpilih dikembalikan ke draf.');
    }

    public function delete(int $id): void
    {
        Project::findOrFail($id)->delete();
        session()->flash('status', 'Proyek dihapus.');
    }

    public function render()
    {
        $projects = Project::query()
            ->with('client')
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('title->id', 'like', '%'.$this->search.'%')
                        ->orWhere('title->en', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%');
                });
            })
            ->latest('updated_at')
            ->paginate(12);

        return view('livewire.admin.projects.index', compact('projects'));
    }
}
