<?php

namespace App\Livewire;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $message = '';

    public string $website = '';

    public bool $submitted = false;

    public function submit(): void
    {
        if ($this->website !== '') {
            $this->submitted = true;

            return;
        }

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $key = 'contact:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('message', __('site.contact.throttle'));

            return;
        }

        RateLimiter::hit($key, 60);

        $message = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'message' => $validated['message'],
            'ip' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 512),
        ]);

        $contactEmail = site_setting()?->contact_email;

        if ($contactEmail) {
            try {
                Mail::to($contactEmail)->queue(new ContactMessageReceived($message));
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        $this->reset(['name', 'email', 'phone', 'message', 'website']);
        $this->submitted = true;
    }

    public function sendAnother(): void
    {
        $this->submitted = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
