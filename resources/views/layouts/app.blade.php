@php
    $softSnap = request()->routeIs([
        'home', 'en.home',
        'work', 'en.work',
        'insights', 'en.insights',
        'clients', 'en.clients',
        'categories.show', 'en.categories.show',
    ]);
@endphp
<!DOCTYPE html>
<html lang="{{ current_locale_is_en() ? 'en' : 'id' }}" class="scroll-smooth {{ $softSnap ? 'soft-snap' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#000AA5">
    <link rel="icon" type="image/png" href="{{ asset('images/brand/alenkosa-mark.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/alenkosa-mark.png') }}">
    <script>
        document.documentElement.classList.add('js');
        window.setTimeout(function () {
            if (!document.querySelector('[data-reveal].is-revealed')) {
                document.documentElement.classList.remove('js');
            }
        }, 2500);
    </script>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @hasSection('livewire-assets')
        @livewireStyles
    @endif
</head>
<body class="min-h-screen antialiased">
    <a href="#main" data-menu-background class="sr-only z-50 bg-primary px-4 py-3 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        {{ __('site.nav.skip') }}
    </a>

    <x-site-header />

    <main id="main" data-menu-background class="relative z-10">
        @yield('content')
    </main>

    <x-site-footer />

    @hasSection('livewire-assets')
        @livewireScripts
    @endif
    @stack('scripts')
</body>
</html>
