@php
    $isEn = current_locale_is_en();
    $switcher = locale_switch_urls();
    $idUrl = $switcher['id'];
    $enUrl = $switcher['en'];
    $onHome = request()->routeIs('home', 'en.home');
    $isClients = request()->routeIs('clients', 'en.clients');
@endphp

<header x-data data-menu-background class="sticky top-0 z-40 h-20">
    <div class="site-nav-shell flex items-center justify-between gap-6 px-4 sm:px-6 lg:px-8" data-site-nav>
        <a href="{{ lroute('home') }}" class="inline-flex min-h-11 shrink-0 items-center gap-3" aria-label="Alenkosa">
            <img src="{{ asset('images/brand/alenkosa-wordmark.webp') }}" alt="Alenkosa" class="h-6 w-auto sm:h-7" width="664" height="176" decoding="async">
        </a>

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Primary">
            <a href="{{ section_link('about') }}" class="nav-link">{{ __('site.nav.about') }}</a>
            <a href="{{ section_link('services') }}" class="nav-link">{{ __('site.nav.services') }}</a>
            <a href="{{ section_link('work') }}" class="nav-link">{{ __('site.nav.work') }}</a>
            <a href="{{ section_link('notes') }}" class="nav-link">{{ __('site.nav.insights') }}</a>
            <a href="{{ lroute('clients') }}" class="nav-link {{ $isClients ? 'nav-link--active' : '' }}">{{ __('site.nav.clients') }}</a>
        </nav>

        <div class="hidden items-center gap-5 lg:flex">
            <div class="flex items-center gap-1 text-xs font-semibold" aria-label="Language">
                <a
                    href="{{ $idUrl }}"
                    aria-label="{{ __('site.nav.lang_id') }}"
                    @if (! $isEn) aria-current="true" @endif
                    @if ($isEn) data-locale-switch data-to="id" @if ($onHome) data-home="true" @endif @endif
                    class="inline-flex h-11 w-11 items-center justify-center rounded-full {{ $isEn ? 'text-slate transition-colors hover:text-primary' : 'text-primary' }}"
                >ID</a>
                <span class="text-slate/40" aria-hidden="true">/</span>
                <a
                    href="{{ $enUrl }}"
                    aria-label="{{ __('site.nav.lang_en') }}"
                    @if ($isEn) aria-current="true" @endif
                    @if (! $isEn) data-locale-switch data-to="en" @if ($onHome) data-home="true" @endif @endif
                    class="inline-flex h-11 w-11 items-center justify-center rounded-full {{ $isEn ? 'text-primary' : 'text-slate transition-colors hover:text-primary' }}"
                >EN</a>
            </div>

            <a href="{{ section_link('contact') }}" class="btn-pill">
                {{ __('site.nav.cta') }}
            </a>
        </div>

        <button
            type="button"
            class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-ink/10 text-ink lg:hidden"
            data-menu-trigger
            @click="$store.ui.menuOpen = true"
            :aria-expanded="$store.ui.menuOpen ? 'true' : 'false'"
            aria-controls="mobile-menu"
            aria-label="{{ __('site.nav.menu_open') }}"
        >
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
            </svg>
        </button>
    </div>
</header>

<div
    x-data="mobileMenu"
    x-show="$store.ui.menuOpen"
    x-cloak
    x-transition.opacity.duration.200ms
    @keydown.escape.window="$store.ui.menuOpen = false"
    @keydown.tab="trapTab($event)"
    id="mobile-menu"
    data-mobile-menu
    class="fixed inset-0 z-50 bg-page lg:hidden"
    role="dialog"
    aria-modal="true"
    aria-label="{{ __('site.nav.menu_label') }}"
>
    <div class="site-shell flex h-20 items-center justify-between">
        <a href="{{ lroute('home') }}" @click="$store.ui.menuOpen = false" class="inline-flex min-h-11 items-center">
            <img src="{{ asset('images/brand/alenkosa-wordmark.webp') }}" alt="Alenkosa" class="h-6 w-auto" width="664" height="176" decoding="async">
        </a>
        <button
            type="button"
            class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-ink/10 text-ink"
            @click="$store.ui.menuOpen = false"
            data-menu-initial-focus
            aria-label="{{ __('site.nav.menu_close') }}"
        >
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
            </svg>
        </button>
    </div>

    <div class="site-shell flex h-[calc(100dvh-5rem)] flex-col justify-between pb-10 pt-6">
        <nav class="flex flex-col gap-2" aria-label="Mobile">
            <a href="{{ lroute('home') }}" @click="$store.ui.menuOpen = false" class="border-b border-ink/10 py-4 font-display text-3xl font-semibold text-ink">{{ __('site.nav.home') }}</a>
            <a href="{{ section_link('about') }}" @click="$store.ui.menuOpen = false" class="border-b border-ink/10 py-4 font-display text-3xl font-semibold text-ink">{{ __('site.nav.about') }}</a>
            <a href="{{ section_link('services') }}" @click="$store.ui.menuOpen = false" class="border-b border-ink/10 py-4 font-display text-3xl font-semibold text-ink">{{ __('site.nav.services') }}</a>
            <a href="{{ section_link('work') }}" @click="$store.ui.menuOpen = false" class="border-b border-ink/10 py-4 font-display text-3xl font-semibold text-ink">{{ __('site.nav.work') }}</a>
            <a href="{{ section_link('notes') }}" @click="$store.ui.menuOpen = false" class="border-b border-ink/10 py-4 font-display text-3xl font-semibold text-ink">{{ __('site.nav.insights') }}</a>
            <a href="{{ lroute('clients') }}" @click="$store.ui.menuOpen = false" class="border-b border-ink/10 py-4 font-display text-3xl font-semibold text-ink">{{ __('site.nav.clients') }}</a>
            <a href="{{ section_link('contact') }}" @click="$store.ui.menuOpen = false" class="border-b border-ink/10 py-4 font-display text-3xl font-semibold text-ink">{{ __('site.nav.contact') }}</a>
        </nav>

        <div class="space-y-6">
            <div class="flex items-center gap-1 text-sm font-semibold">
                <a href="{{ $idUrl }}" aria-label="{{ __('site.nav.lang_id') }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full {{ $isEn ? 'text-slate' : 'text-primary' }}">ID</a>
                <span class="text-slate/40" aria-hidden="true">/</span>
                <a href="{{ $enUrl }}" aria-label="{{ __('site.nav.lang_en') }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full {{ $isEn ? 'text-primary' : 'text-slate' }}">EN</a>
            </div>
            <a href="{{ section_link('contact') }}" @click="$store.ui.menuOpen = false" class="btn-pill w-full">
                {{ __('site.nav.cta') }}
            </a>
        </div>
    </div>
</div>
