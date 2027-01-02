<section id="{{ section_id('contact') }}" class="contact-wash relative fit-contact" data-section-slide data-tech-section data-sheet data-sheet-tone="white" data-fit-screen>
    <x-tech-lines variant="contact" tone="white" />

    <x-signal-mesh class="text-white" />
    <x-section-arc position="right" size="xl" tone="white" opacity="08" />

    <div class="site-shell relative z-10 py-20 sm:py-24 lg:py-32" data-slide-content>
        <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-start lg:gap-14">
            <div data-reveal="left">
                <p class="flex items-center gap-3 text-sm font-semibold text-white/70" data-reveal="up">
                    <x-icon-tile name="contact" size="sm" tone="dark" />
                    {{ __('site.contact.eyebrow') }}
                </p>
                <h2 class="mt-4 font-display text-4xl font-semibold tracking-[-0.03em] text-white sm:text-5xl" data-reveal="up" style="--reveal-delay: 60ms">
                    {{ __('site.contact.heading') }}
                </h2>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-white/75 sm:text-base" data-reveal="up" style="--reveal-delay: 120ms">
                    {{ __('site.contact.intro') }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-4" data-reveal="up" style="--reveal-delay: 180ms">
                    <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-[8px] bg-white px-6 py-3.5 text-sm font-semibold text-primary transition-colors hover:bg-white/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-primary">
                        {{ __('site.contact.whatsapp') }}
                        <span class="sr-only">{{ __('site.common.new_tab') }}</span>
                    </a>
                </div>

                <div class="contact-qr mt-10 flex items-center gap-4 rounded-2xl border border-white/15 bg-white/5 p-4" data-reveal="up" style="--reveal-delay: 240ms">
                    <img
                        src="{{ asset('images/whatsapp-qr.png') }}"
                        alt="{{ __('site.contact.qr_alt') }}"
                        class="h-24 w-24 rounded-lg bg-white p-1.5"
                        width="96"
                        height="96"
                        loading="lazy"
                    >
                    <div>
                        <p class="text-sm font-semibold text-white">{{ __('site.contact.qr_label') }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-white/60">WhatsApp {{ $settings?->contact_whatsapp ?: '+62 812-5807-0694' }}</p>
                    </div>
                </div>
            </div>

            <div class="contact-panel rounded-2xl bg-white p-4 text-ink shadow-[0_8px_24px_rgba(0,0,0,0.10)] sm:p-6 md:p-8" data-reveal="right" style="--reveal-delay: 120ms">
                <livewire:contact-form />
            </div>
        </div>
    </div>
</section>
