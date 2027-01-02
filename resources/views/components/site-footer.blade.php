@php
    $isEn = current_locale_is_en();
    $switcher = locale_switch_urls();
    $idUrl = $switcher['id'];
    $enUrl = $switcher['en'];
@endphp

<footer data-menu-background class="relative z-10 border-t border-ink/10 bg-[linear-gradient(180deg,#f7f8fc_0%,#fcfdff_100%)]">
    <div class="site-shell py-14 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-[1.2fr_0.8fr_0.8fr]">
            <div>
                <img src="{{ asset('images/brand/alenkosa-wordmark.webp') }}" alt="Alenkosa" class="h-7 w-auto" width="664" height="176" loading="lazy" decoding="async">
                <p class="mt-5 max-w-sm text-pretty text-sm leading-relaxed text-slate">{{ site_setting()?->t('footer_tagline') ?: __('site.footer.tagline') }}</p>
                <div class="mt-6 flex items-center gap-1 text-xs font-semibold">
                    <a href="{{ $idUrl }}" aria-label="{{ __('site.nav.lang_id') }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full {{ $isEn ? 'text-slate hover:text-primary' : 'text-primary' }}">ID</a>
                    <span class="text-slate/40" aria-hidden="true">/</span>
                    <a href="{{ $enUrl }}" aria-label="{{ __('site.nav.lang_en') }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full {{ $isEn ? 'text-primary' : 'text-slate hover:text-primary' }}">EN</a>
                </div>
            </div>

            <div>
                <h2 class="text-xs font-semibold tracking-[0.14em] text-slate uppercase">{{ __('site.footer.nav_heading') }}</h2>
                <ul class="mt-4 space-y-1 text-sm">
                    <li><a href="{{ lroute('home') }}" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">{{ __('site.nav.home') }}</a></li>
                    <li><a href="{{ section_link('about') }}" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">{{ __('site.nav.about') }}</a></li>
                    <li><a href="{{ section_link('services') }}" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">{{ __('site.nav.services') }}</a></li>
                    <li><a href="{{ lroute('work') }}" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">{{ __('site.nav.work') }}</a></li>
                    <li><a href="{{ lroute('insights') }}" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">{{ __('site.nav.insights') }}</a></li>
                    <li><a href="{{ lroute('clients') }}" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">{{ __('site.nav.clients') }}</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold tracking-[0.14em] text-slate uppercase">{{ __('site.footer.contact_heading') }}</h2>
                <ul class="mt-4 space-y-1 text-sm">
                    <li>
                        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">
                            WhatsApp <span class="sr-only">{{ __('site.common.new_tab') }}</span>
                        </a>
                    </li>
                    <li><a href="{{ section_link('contact') }}" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">{{ __('site.nav.contact') }}</a></li>
                    <li><a href="{{ lroute('privacy') }}" class="inline-flex min-h-11 items-center text-ink/80 transition-colors hover:text-primary">{{ __('site.footer.privacy') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-ink/10 pt-6 text-xs text-slate sm:flex-row sm:items-center sm:justify-between">
            <p>{{ __('site.footer.copyright') }}</p>
            <button type="button" x-data="backToTop" @click="go()" class="inline-flex min-h-11 items-center gap-2 font-semibold text-ink transition-colors hover:text-primary">
                {{ __('site.footer.back_to_top') }}
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 19V5M5 12l7-7 7 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
</footer>
