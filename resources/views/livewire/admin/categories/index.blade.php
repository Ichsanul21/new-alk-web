<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Konten</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Kategori</h1>
        <p class="mt-2 text-sm text-slate">Topik untuk artikel. Kategori tanpa artikel tetap aman dihapus.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[400px_1fr]">
        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">{{ $editingId ? 'Edit kategori' : 'Tambah kategori' }}</h2>

            <form wire:submit="save" class="mt-4 space-y-4">
                <div>
                    <label for="name_id" class="mb-2 block text-sm font-semibold text-ink">Nama ID</label>
                    <input id="name_id" type="text" wire:model="name_id" class="form-input">
                    @error('name_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="name_en" class="mb-2 block text-sm font-semibold text-ink">Nama EN</label>
                    <input id="name_en" type="text" wire:model="name_en" class="form-input">
                    @error('name_en') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="slug" class="mb-2 block text-sm font-semibold text-ink">Slug ID</label>
                        <input id="slug" type="text" wire:model="slug" placeholder="otomatis" class="form-input">
                        @error('slug') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="slug_en" class="mb-2 block text-sm font-semibold text-ink">Slug EN</label>
                        <input id="slug_en" type="text" wire:model="slug_en" placeholder="otomatis" class="form-input">
                    </div>
                </div>
                <div>
                    <label for="description_id" class="mb-2 block text-sm font-semibold text-ink">Deskripsi ID</label>
                    <textarea id="description_id" wire:model="description_id" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label for="description_en" class="mb-2 block text-sm font-semibold text-ink">Deskripsi EN</label>
                    <textarea id="description_en" wire:model="description_en" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-semibold text-ink">Urutan</label>
                    <input id="sort_order" type="number" min="0" wire:model="sort_order" class="form-input">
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
                <h2 class="font-display text-lg font-semibold text-ink">Daftar kategori</h2>
            </div>
            <div class="divide-y divide-ink/10">
                @forelse ($categories as $category)
                    <div wire:key="category-{{ $category->id }}" class="flex items-start justify-between gap-4 px-5 py-4">
                        <div>
                            <p class="font-semibold text-ink">{{ $category->t('name', 'id') }}</p>
                            <p class="mt-0.5 text-xs text-slate">{{ $category->slug }} / {{ $category->slug_en }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <button type="button" wire:click="edit({{ $category->id }})" class="text-xs font-semibold text-primary hover:underline">Edit</button>
                            <button type="button" wire:click="delete({{ $category->id }})" wire:confirm="Hapus kategori ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
