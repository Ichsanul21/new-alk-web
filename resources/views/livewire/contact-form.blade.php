<div>
    @if ($submitted)
        <div
            role="status"
            aria-live="polite"
            aria-atomic="true"
            tabindex="-1"
            x-data
            x-init="$nextTick(() => $el.focus())"
            class="rounded-2xl border border-primary/15 bg-primary-soft/60 p-4 md:p-6"
        >
            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-primary text-white">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M5 12.5l4.2 4.2L19 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <p class="mt-5 font-display text-base font-semibold leading-snug text-ink sm:text-lg">{{ __('site.contact.success') }}</p>
            <button type="button" wire:click="sendAnother" class="mt-5 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-primary underline-offset-4 hover:underline">
                {{ __('site.contact.send_another') }}
            </button>
        </div>
    @else
        <form wire:submit="submit" class="grid gap-4" novalidate>
            <p class="text-xs leading-relaxed text-slate">
                <span class="text-primary" aria-hidden="true">*</span>
                {{ __('site.contact.required') }}
            </p>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="contact-name" class="mb-2 block text-sm font-semibold text-ink">
                        {{ __('site.contact.name') }}
                        <span class="text-primary" aria-hidden="true">*</span>
                        <span class="sr-only">({{ __('site.contact.required') }})</span>
                    </label>
                    <input
                        id="contact-name"
                        type="text"
                        wire:model.blur="name"
                        autocomplete="name"
                        placeholder="{{ __('site.contact.name_placeholder') }}"
                        class="form-input"
                        required
                        aria-required="true"
                        @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror
                    />
                    @error('name') <p id="contact-name-error" class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="contact-email" class="mb-2 block text-sm font-semibold text-ink">
                        {{ __('site.contact.email') }}
                        <span class="text-primary" aria-hidden="true">*</span>
                        <span class="sr-only">({{ __('site.contact.required') }})</span>
                    </label>
                    <input
                        id="contact-email"
                        type="email"
                        wire:model.blur="email"
                        autocomplete="email"
                        placeholder="{{ __('site.contact.email_placeholder') }}"
                        class="form-input"
                        required
                        aria-required="true"
                        @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror
                    />
                    @error('email') <p id="contact-email-error" class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="contact-phone" class="mb-2 block text-sm font-semibold text-ink">{{ __('site.contact.phone') }}</label>
                <input
                    id="contact-phone"
                    type="tel"
                    wire:model.blur="phone"
                    autocomplete="tel"
                    placeholder="{{ __('site.contact.phone_placeholder') }}"
                    class="form-input"
                    @error('phone') aria-invalid="true" aria-describedby="contact-phone-error" @enderror
                />
                @error('phone') <p id="contact-phone-error" class="form-error" role="alert">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="contact-message" class="mb-2 block text-sm font-semibold text-ink">
                    {{ __('site.contact.message') }}
                    <span class="text-primary" aria-hidden="true">*</span>
                    <span class="sr-only">({{ __('site.contact.required') }})</span>
                </label>
                <textarea
                    id="contact-message"
                    rows="4"
                    wire:model.blur="message"
                    placeholder="{{ __('site.contact.message_placeholder') }}"
                    class="form-input resize-y"
                    required
                    aria-required="true"
                    @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror
                ></textarea>
                @error('message') <p id="contact-message-error" class="form-error" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="hidden" aria-hidden="true">
                <label for="contact-website">Website</label>
                <input id="contact-website" type="text" wire:model="website" tabindex="-1" autocomplete="off" />
            </div>

            <p class="text-pretty text-xs leading-relaxed text-slate">
                {{ __('site.contact.consent') }}
                <a href="{{ lroute('privacy') }}" class="font-semibold text-primary underline underline-offset-4 hover:text-primary-dark">{{ __('site.contact.consent_privacy') }}</a>
            </p>

            <div>
                <button type="submit" class="btn-primary w-full sm:w-auto" wire:loading.attr="disabled" wire:target="submit">
                    <span wire:loading.remove wire:target="submit">{{ __('site.contact.submit') }}</span>
                    <span wire:loading wire:target="submit">{{ __('site.contact.submitting') }}</span>
                </button>
            </div>
        </form>
    @endif
</div>
