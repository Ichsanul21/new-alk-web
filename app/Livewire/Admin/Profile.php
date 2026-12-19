<?php

namespace App\Livewire\Admin;

use App\Support\ImagePipeline;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Profil')]
class Profile extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $slug = '';

    public string $job_title = '';

    public string $bio_id = '';

    public string $bio_en = '';

    public string $linkedin_url = '';

    public string $avatar_path = '';

    public string $password = '';

    public string $password_confirmation = '';

    public $avatar = null;

    public function mount(): void
    {
        $user = auth()->user();

        $this->name = $user->name;
        $this->email = $user->email;
        $this->slug = $user->slug ?? Str::slug($user->name);
        $this->job_title = $user->job_title ?? '';
        $this->bio_id = $user->t('bio', 'id') ?? '';
        $this->bio_en = $user->t('bio', 'en') ?? '';
        $this->linkedin_url = $user->linkedin_url ?? '';
        $this->avatar_path = $user->avatar_path ?? '';
    }

    public function save(): void
    {
        $user = auth()->user();

        $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($user->id)],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('users', 'slug')->ignore($user->id)],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:4096'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($this->avatar) {
            $stored = ImagePipeline::store($this->avatar, 'authors');

            if ($this->avatar_path) {
                ImagePipeline::delete($this->avatar_path);
            }

            $this->avatar_path = $stored['path'];
        }

        $payload = [
            'name' => $this->name,
            'email' => $this->email,
            'slug' => $this->slug ?: Str::slug($this->name),
            'job_title' => $this->job_title ?: null,
            'bio' => ['id' => $this->bio_id, 'en' => $this->bio_en],
            'linkedin_url' => $this->linkedin_url ?: null,
            'avatar_path' => $this->avatar_path ?: null,
        ];

        if ($this->password !== '') {
            $payload['password'] = $this->password;
        }

        $user->update($payload);
        $this->password = '';
        $this->password_confirmation = '';
        $this->avatar = null;

        session()->flash('status', 'Profil disimpan.');
    }

    public function render()
    {
        return view('livewire.admin.profile');
    }
}
