<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">SEO</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Redirect</h1>
        <p class="mt-2 text-sm text-slate">Aturan 301 atau 302 untuk path lama. Slug yang berubah tercatat otomatis.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[400px_1fr]">
        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">{{ $editingId ? 'Edit redirect' : 'Tambah redirect' }}</h2>

            <form wire:submit="save" class="mt-4 space-y-4">
                <div>
                    <label for="from_path" class="mb-2 block text-sm font-semibold text-ink">Dari path</label>
                    <input id="from_path" type="text" wire:model="from_path" placeholder="/portofolio/slug-lama" class="form-input">
                    @error('from_path') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="to_path" class="mb-2 block text-sm font-semibold text-ink">Ke path</label>
                    <input id="to_path" type="text" wire:model="to_path" placeholder="/portofolio/slug-baru" class="form-input">
                    @error('to_path') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status_code" class="mb-2 block text-sm font-semibold text-ink">Status</label>
                    <select id="status_code" wire:model="status_code" class="form-input">
                        <option value="301">301 Permanen</option>
                        <option value="302">302 Sementara</option>
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">{{ $editingId ? 'Simpan' : 'Tambah' }}</button>
                    @if ($editingId)
                        <button type="button" wire:click="cancel" class="btn-secondary py-2.5">Batal</button>
                    @endif
                </div>
            </form>
        </div>

        <div class="rounded-2xl border border-ink/10 bg-white">
            <div class="border-b border-ink/10 px-5 py-4">
                <h2 class="font-display text-lg font-semibold text-ink">Daftar redirect</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-ink/10 bg-page text-xs uppercase tracking-[0.1em] text-slate">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Dari</th>
                            <th class="px-4 py-3 font-semibold">Ke</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Hit</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink/10">
                        @forelse ($redirects as $redirect)
                            <tr wire:key="redirect-{{ $redirect->id }}">
                                <td class="px-4 py-3 font-mono text-xs text-ink">{{ $redirect->from_path }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-slate">{{ $redirect->to_path }}</td>
                                <td class="px-4 py-3 text-xs text-slate">{{ $redirect->status_code }}</td>
                                <td class="px-4 py-3 text-xs text-slate">{{ $redirect->hits }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" wire:click="edit({{ $redirect->id }})" class="text-xs font-semibold text-primary hover:underline">Edit</button>
                                    <button type="button" wire:click="delete({{ $redirect->id }})" wire:confirm="Hapus redirect ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-slate">Belum ada redirect.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($redirects->hasPages())
                <div class="border-t border-ink/10 p-4">{{ $redirects->links() }}</div>
            @endif
        </div>
    </div>
</div>
