<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Konten</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Klien</h1>
        <p class="mt-2 text-sm text-slate">Logo dan nama klien yang tampil di beranda dan halaman klien.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">{{ $editingId ? 'Edit klien' : 'Tambah klien' }}</h2>

            <form wire:submit="save" class="mt-4 space-y-4">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-ink">Nama</label>
                    <input id="name" type="text" wire:model="name" class="form-input">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="logo" class="mb-2 block text-sm font-semibold text-ink">Logo</label>
                    <input id="logo" type="file" wire:model="logo" accept="image/*" class="block w-full text-xs text-slate file:mr-3 file:rounded-md file:border-0 file:bg-primary-soft file:px-3 file:py-2 file:text-xs file:font-semibold file:text-primary">
                    <div wire:loading wire:target="logo" class="mt-2 text-xs text-slate">Mengunggah...</div>
                    @error('logo') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="logo_alt" class="mb-2 block text-sm font-semibold text-ink">Alt text</label>
                    <input id="logo_alt" type="text" wire:model="logo_alt" class="form-input">
                </div>

                <div>
                    <label for="url" class="mb-2 block text-sm font-semibold text-ink">URL</label>
                    <input id="url" type="url" wire:model="url" placeholder="https://" class="form-input">
                    @error('url') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description_id" class="mb-2 block text-sm font-semibold text-ink">Deskripsi ID</label>
                    <textarea id="description_id" wire:model="description_id" rows="3" class="form-input"></textarea>
                </div>

                <div>
                    <label for="description_en" class="mb-2 block text-sm font-semibold text-ink">Deskripsi EN</label>
                    <textarea id="description_en" wire:model="description_en" rows="3" class="form-input"></textarea>
                </div>

                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-semibold text-ink">Urutan</label>
                    <input id="sort_order" type="number" min="0" wire:model="sort_order" class="form-input">
                </div>

                <label class="flex items-center gap-2 text-sm text-ink">
                    <input type="checkbox" wire:model="is_active" class="rounded border-ink/20">
                    Aktif
                </label>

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
                <h2 class="font-display text-lg font-semibold text-ink">Daftar klien</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-ink/10 bg-page text-xs uppercase tracking-[0.1em] text-slate">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Klien</th>
                            <th class="px-4 py-3 font-semibold">Urutan</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink/10">
                        @forelse ($clients as $client)
                            <tr wire:key="client-{{ $client->id }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ media_url($client->logo_path) }}" alt="" class="h-6 w-auto max-w-[80px] object-contain">
                                        <div>
                                            <p class="font-semibold text-ink">{{ $client->name }}</p>
                                            <p class="text-xs text-slate">{{ $client->logo_path }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate">{{ $client->sort_order }}</td>
                                <td class="px-4 py-3">
                                    <button type="button" wire:click="toggleActive({{ $client->id }})" class="rounded-full px-2 py-1 text-xs font-semibold {{ $client->is_active ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $client->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" wire:click="edit({{ $client->id }})" class="text-xs font-semibold text-primary hover:underline">Edit</button>
                                    <button type="button" wire:click="delete({{ $client->id }})" wire:confirm="Hapus klien ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-sm text-slate">Belum ada klien.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
