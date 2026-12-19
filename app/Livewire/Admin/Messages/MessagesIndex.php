<?php

namespace App\Livewire\Admin\Messages;

use App\Models\ContactMessage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Pesan')]
class MessagesIndex extends Component
{
    use WithPagination;

    public ?int $selectedId = null;

    public function open(int $id): void
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['read_at' => $message->read_at ?? now()]);
        $this->selectedId = $message->id;
    }

    public function toggleRead(int $id): void
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['read_at' => $message->read_at ? null : now()]);
    }

    public function delete(int $id): void
    {
        ContactMessage::findOrFail($id)->delete();

        if ($this->selectedId === $id) {
            $this->selectedId = null;
        }

        session()->flash('status', 'Pesan dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.messages.index', [
            'messages' => ContactMessage::latest()->paginate(20),
            'selected' => $this->selectedId ? ContactMessage::find($this->selectedId) : null,
        ]);
    }
}
