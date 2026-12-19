<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Konten</p>
            <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Portofolio</h1>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn-primary">Tambah proyek</a>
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
                <button type="button" wire:click="bulkDelete" wire:confirm="Hapus proyek terpilih?" class="rounded-md bg-white px-3 py-1.5 font-semibold text-red-600">Hapus</button>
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
                        <th class="px-4 py-3 font-semibold">Klien</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Diperbarui</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/10">
                    @forelse ($projects as $project)
                        <tr wire:key="project-{{ $project->id }}">
                            <td class="px-4 py-3">
                                <input type="checkbox" wire:model.live="selected" value="{{ $project->id }}" class="rounded border-ink/20">
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-ink">
                                    {{ $project->t('title', 'id') ?: '(tanpa judul)' }}
                                    @if ($project->is_sample)
                                        <span class="ml-2 rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.1em] text-amber-700">Demo</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 text-xs text-slate">{{ $project->slug }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate">{{ $project->client?->name ?: 'Tanpa klien' }}</td>
                            <td class="px-4 py-3">
                                @if ($project->published_at && $project->published_at->isPast())
                                    <span class="rounded-full bg-green-50 px-2 py-1 text-xs font-semibold text-green-700">Terbit</span>
                                @elseif ($project->published_at)
                                    <span class="rounded-full bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700">Terjadwal</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600">Draf</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate">{{ $project->updated_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="text-xs font-semibold text-primary hover:underline">Edit</a>
                                <button type="button" wire:click="delete({{ $project->id }})" wire:confirm="Hapus proyek ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-slate">Belum ada proyek.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($projects->hasPages())
            <div class="border-t border-ink/10 p-4">{{ $projects->links() }}</div>
        @endif
    </div>
</div>
