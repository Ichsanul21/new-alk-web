<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#000AA5">
    <link rel="icon" type="image/png" href="{{ asset('images/brand/alenkosa-mark.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/alenkosa-mark.png') }}">
    <title>{{ $title ?? 'Admin' }} | Alenkosa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-page text-ink antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 border-r border-ink/10 bg-white lg:block">
            <div class="sticky top-0 flex h-screen flex-col p-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center">
                    <img src="{{ asset('images/brand/alenkosa-wordmark.webp') }}" alt="Alenkosa" class="h-6 w-auto" width="664" height="176" decoding="async">
                </a>
                <p class="mt-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate">Admin panel</p>

                <nav class="mt-8 flex flex-1 flex-col gap-1 text-sm">
                    @php
                        $nav = [
                            ['admin.dashboard', 'Ringkasan', 'dashboard'],
                            ['admin.articles.index', 'Artikel', 'articles'],
                            ['admin.categories.index', 'Kategori', 'categories'],
                            ['admin.projects.index', 'Portofolio', 'projects'],
                            ['admin.clients.index', 'Klien', 'clients'],
                            ['admin.services.index', 'Layanan', 'services'],
                            ['admin.messages.index', 'Pesan', 'messages'],
                            ['admin.content.index', 'Konten', 'content'],
                            ['admin.redirects.index', 'Redirect', 'redirects'],
                            ['admin.settings', 'Pengaturan', 'settings'],
                            ['admin.profile', 'Profil', 'profile'],
                        ];
                    @endphp
                    @foreach ($nav as [$route, $label, $key])
                        <a
                            href="{{ route($route) }}"
                            class="rounded-lg px-3 py-2 font-medium transition-colors {{ request()->routeIs($route) || request()->routeIs($route.'.*') ? 'bg-primary-soft text-primary' : 'text-ink/70 hover:bg-page hover:text-ink' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-ink/10 pt-4">
                    <p class="truncate text-xs font-semibold text-ink">{{ auth()->user()->name }}</p>
                    <div class="mt-3 flex items-center justify-between text-xs">
                        <a href="{{ route('home') }}" class="text-slate hover:text-primary" target="_blank">Lihat situs</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="font-semibold text-slate hover:text-primary">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="border-b border-ink/10 bg-white">
                <div class="flex items-center justify-between gap-4 px-4 py-4 lg:px-8">
                    <a href="{{ route('admin.dashboard') }}" class="lg:hidden">
                        <img src="{{ asset('images/brand/alenkosa-wordmark.webp') }}" alt="Alenkosa" class="h-5 w-auto" width="664" height="176" decoding="async">
                    </a>
                    <div class="hidden text-sm text-slate lg:block">{{ $title ?? 'Admin' }}</div>
                    <div class="flex items-center gap-4 text-xs">
                        <a href="{{ route('home') }}" class="font-semibold text-slate hover:text-primary" target="_blank">Lihat situs</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="font-semibold text-slate hover:text-primary">Keluar</button>
                        </form>
                    </div>
                </div>
                <nav class="flex gap-1 overflow-x-auto border-t border-ink/5 px-4 py-2 lg:hidden">
                    @foreach ($nav as [$route, $label, $key])
                        <a href="{{ route($route) }}" class="whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold {{ request()->routeIs($route) || request()->routeIs($route.'.*') ? 'bg-primary text-white' : 'text-slate' }}">{{ $label }}</a>
                    @endforeach
                </nav>
            </header>

            <main class="p-4 lg:p-8">
                @if (session('status'))
                    <div class="mb-5 rounded-lg border border-primary/15 bg-primary-soft px-4 py-3 text-sm text-primary">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
