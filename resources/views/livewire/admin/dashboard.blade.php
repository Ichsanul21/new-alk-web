<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Ringkasan</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Panel Alenkosa</h1>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Artikel terbit', $stats['articles'], 'admin.articles.index'],
            ['Proyek terbit', $stats['projects'], 'admin.projects.index'],
            ['Klien aktif', $stats['clients'], 'admin.clients.index'],
            ['Pesan belum dibaca', $stats['unread'], 'admin.messages.index'],
        ] as [$label, $value, $route])
            <a href="{{ route($route) }}" class="rounded-2xl border border-ink/10 bg-white p-5 transition-colors hover:border-primary/30">
                <p class="text-xs font-semibold text-slate">{{ $label }}</p>
                <p class="mt-3 font-display text-3xl font-semibold text-ink">{{ $value }}</p>
            </a>
        @endforeach
    </div>

    <div class="rounded-2xl border border-ink/10 bg-white">
        <div class="flex items-center justify-between border-b border-ink/10 px-5 py-4">
            <h2 class="font-display text-lg font-semibold text-ink">Pesan terbaru</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-primary hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-ink/10">
            @forelse ($messages as $message)
                <div class="px-5 py-3">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-ink">{{ $message->name }}</p>
                        <p class="text-xs text-slate">{{ $message->created_at->format('d M Y') }}</p>
                    </div>
                    <p class="mt-1 truncate text-xs text-slate">{{ $message->message }}</p>
                </div>
            @empty
                <p class="px-5 py-8 text-sm text-slate">Belum ada pesan.</p>
            @endforelse
        </div>
    </div>
</div>
