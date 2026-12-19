<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Kotak masuk</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Pesan</h1>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_420px]">
        <div class="rounded-2xl border border-ink/10 bg-white">
            <div class="divide-y divide-ink/10">
                @forelse ($messages as $message)
                    <button
                        type="button"
                        wire:key="message-{{ $message->id }}"
                        wire:click="open({{ $message->id }})"
                        class="flex w-full items-start justify-between gap-4 px-5 py-4 text-left transition-colors hover:bg-page {{ $selectedId === $message->id ? 'bg-page' : '' }}"
                    >
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                @if (! $message->read_at)
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                                @endif
                                <p class="truncate text-sm font-semibold text-ink">{{ $message->name }}</p>
                            </div>
                            <p class="mt-1 truncate text-xs text-slate">{{ $message->email }}</p>
                            <p class="mt-1 truncate text-xs text-slate">{{ $message->message }}</p>
                        </div>
                        <span class="shrink-0 text-[10px] text-slate">{{ $message->created_at->format('d M Y') }}</span>
                    </button>
                @empty
                    <p class="px-5 py-12 text-center text-sm text-slate">Belum ada pesan.</p>
                @endforelse
            </div>

            @if ($messages->hasPages())
                <div class="border-t border-ink/10 p-4">{{ $messages->links() }}</div>
            @endif
        </div>

        <div class="rounded-2xl border border-ink/10 bg-white">
            @if ($selected)
                <div class="border-b border-ink/10 p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="font-display text-xl font-semibold text-ink">{{ $selected->name }}</h2>
                            <p class="mt-1 text-xs text-slate">{{ $selected->email }}</p>
                            @if ($selected->phone)
                                <p class="mt-1 text-xs text-slate">{{ $selected->phone }}</p>
                            @endif
                        </div>
                        <span class="text-[10px] text-slate">{{ $selected->created_at->format('d M Y H:i') }}</span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="mailto:{{ $selected->email }}" class="text-xs font-semibold text-primary hover:underline">Balas email</a>
                        @if ($selected->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $selected->phone) }}" target="_blank" rel="noopener" class="text-xs font-semibold text-primary hover:underline">WhatsApp</a>
                        @endif
                        <button type="button" wire:click="toggleRead({{ $selected->id }})" class="text-xs font-semibold text-slate hover:text-primary">
                            {{ $selected->read_at ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}
                        </button>
                        <button type="button" wire:click="delete({{ $selected->id }})" wire:confirm="Hapus pesan ini?" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                    </div>
                </div>

                <div class="whitespace-pre-line p-5 text-sm leading-relaxed text-slate">{{ $selected->message }}</div>
            @else
                <p class="p-5 text-sm text-slate">Pilih pesan untuk melihat isinya.</p>
            @endif
        </div>
    </div>
</div>
