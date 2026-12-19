<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Konten</p>
            <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Artikel</h1>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn-primary">Tambah artikel</a>
    </div>

    <div class="rounded-2xl border border-ink/10 bg-white">
        <div class="border-b border-ink/10 p-4">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari judul atau slug" class="form-input max-w-sm">
        </div>

        @if (count($selected))
            <div class="flex flex-wrap items-center gap-3 border-b border-ink/10 bg-primary-soft px-4 py-3 text-xs">
                <span class="font-semibold text-primary">{{ count($selected) }} dipilih</span>
                <button type="button" wire:click="bulkPublish" class="rounded-md bg-white px-3 py-1.5 font-semibold text-primary">Terbitkan</button>
                <button type="button" wire:click="bulkUnpublish" class="rounded-md bg-white px-3 py-1.5 font-semibold text-slate">Kembali ke draf</button>
                <button type="button" wire:click="bulkDelete" wire:confirm="Hapus artikel terpilih?" class="rounded-md bg-white px-3 py-1.5 font-semibold text-red-600">Hapus</button>
                <button type="button" wire:click="clearSelection" class="font-semibold text-slate">Batal</button>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-ink/10 bg-page text-xs uppercase tracking-[0.1em] text-slate">
                    <tr>
                        <th class="px-4 py-3">
                            <button type="button" wire:click="selectAll" class="text-[10px] font-semibold uppercase tracking-[0.1em] text-primary">Semua</button>
                        </th>
                        <th class="px-4 py-3 font-semibold">Judul</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Diperbarui</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/10">
                    @forelse ($articles as $article)
                        <tr wire:key="article-{{ $article->id }}">
                            <td class="px-4 py-3">
                                <input type="checkbox" wire:model.live="selected" value="{{ $article->id }}" class="rounded border-ink/20">
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-ink">
                                    {{ $article->t('title', 'id') ?: '(tanpa judul)' }}
                                    @if ($article->is_sample)
                                        <span class="ml-2 rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.1em] text-amber-700">Demo</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 text-xs text-slate">{{ $article->slug }}</p>
                            </td>
                            <td class="px-4 py-3">
                                @if ($article->published_at && $article->published_at->isPast())
                                    <span class="rounded-full bg-green-50 px-2 py-1 text-xs font-semibold text-green-700">Terbit</span>
                                @elseif ($article->published_at)
                                    <span class="rounded-full bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700">Terjadwal</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600">Draf</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate">{{ $article->updated_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-semibold text-primary hover:underline">Edit</a>
                                <button type="button" wire:click="delete({{ $article->id }})" wire:confirm="Hapus artikel ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-slate">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="border-t border-ink/10 p-4">{{ $articles->links() }}</div>
        @endif
    </div>
</div>
