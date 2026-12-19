<?php

namespace App\Livewire\Admin;

use App\Models\Article;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\Project;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Ringkasan')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'stats' => [
                'articles' => Article::published()->count(),
                'projects' => Project::published()->count(),
                'clients' => Client::active()->count(),
                'unread' => ContactMessage::whereNull('read_at')->count(),
            ],
            'messages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
