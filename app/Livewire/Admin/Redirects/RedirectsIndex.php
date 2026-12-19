<?php

namespace App\Livewire\Admin\Redirects;

use App\Models\Redirect;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Redirect')]
class RedirectsIndex extends Component
{
    use WithPagination;

    public ?int $editingId = null;

    public string $from_path = '';

    public string $to_path = '';

    public int $status_code = 301;

    public function edit(int $id): void
    {
        $redirect = Redirect::findOrFail($id);

        $this->editingId = $redirect->id;
        $this->from_path = $redirect->from_path;
        $this->to_path = $redirect->to_path;
        $this->status_code = $redirect->status_code;
        $this->resetValidation();
    }

    public function cancel(): void
    {
        $this->reset(['editingId', 'from_path', 'to_path', 'status_code']);
        $this->status_code = 301;
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate([
            'from_path' => ['required', 'string', 'max:500'],
            'to_path' => ['required', 'string', 'max:500'],
            'status_code' => ['required', 'integer', 'in:301,302'],
        ]);

        $from = '/'.ltrim($this->from_path, '/');
        $to = str_starts_with($this->to_path, 'http://') || str_starts_with($this->to_path, 'https://')
            ? $this->to_path
            : '/'.ltrim($this->to_path, '/');

        Redirect::updateOrCreate(
            ['from_path' => $from],
            ['to_path' => $to, 'status_code' => $this->status_code],
        );

        session()->flash('status', 'Redirect disimpan.');
        $this->cancel();
    }

    public function delete(int $id): void
    {
        Redirect::findOrFail($id)->delete();
        session()->flash('status', 'Redirect dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.redirects.index', [
            'redirects' => Redirect::latest()->paginate(20),
        ]);
    }
}
