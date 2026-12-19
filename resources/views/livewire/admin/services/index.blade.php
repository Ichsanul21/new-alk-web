<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Konten</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Layanan</h1>
        <p class="mt-2 text-sm text-slate">Empat kartu layanan di beranda.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">{{ $editingId ? 'Edit layanan' : 'Tambah layanan' }}</h2>

            <form wire:submit="save" class="mt-4 space-y-4">
                <div>
                    <label for="title_id" class="mb-2 block text-sm font-semibold text-ink">Judul ID</label>
                    <input id="title_id" type="text" wire:model="title_id" class="form-input">
                    @error('title_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="title_en" class="mb-2 block text-sm font-semibold text-ink">Judul EN</label>
                    <input id="title_en" type="text" wire:model="title_en" class="form-input">
                    @error('title_en') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="lead_id" class="mb-2 block text-sm font-semibold text-ink">Lead ID</label>
                    <input id="lead_id" type="text" wire:model="lead_id" class="form-input">
                </div>
                <div>
                    <label for="lead_en" class="mb-2 block text-sm font-semibold text-ink">Lead EN</label>
                    <input id="lead_en" type="text" wire:model="lead_en" class="form-input">
                </div>
                <div>
                    <label for="body_id" class="mb-2 block text-sm font-semibold text-ink">Deskripsi ID</label>
                    <textarea id="body_id" wire:model="body_id" rows="4" class="form-input"></textarea>
                </div>
                <div>
                    <label for="body_en" class="mb-2 block text-sm font-semibold text-ink">Deskripsi EN</label>
                    <textarea id="body_en" wire:model="body_en" rows="4" class="form-input"></textarea>
                </div>
                <div>
                    <label for="bullets_id" class="mb-2 block text-sm font-semibold text-ink">Poin ID (satu per baris)</label>
                    <textarea id="bullets_id" wire:model="bullets_id" rows="3" class="form-input"></textarea>
                </div>
                <div>
                    <label for="bullets_en" class="mb-2 block text-sm font-semibold text-ink">Poin EN (satu per baris)</label>
                    <textarea id="bullets_en" wire:model="bullets_en" rows="3" class="form-input"></textarea>
                </div>
                <div>
                    <label for="best_for_id" class="mb-2 block text-sm font-semibold text-ink">Cocok untuk ID</label>
                    <input id="best_for_id" type="text" wire:model="best_for_id" class="form-input">
                </div>
                <div>
                    <label for="best_for_en" class="mb-2 block text-sm font-semibold text-ink">Cocok untuk EN</label>
                    <input id="best_for_en" type="text" wire:model="best_for_en" class="form-input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="icon" class="mb-2 block text-sm font-semibold text-ink">Ikon</label>
                        <select id="icon" wire:model="icon" class="form-input">
                            @foreach (['software', 'iot', 'media', 'social', 'ai', 'data', 'architecture', 'security', 'maintenance'] as $iconName)
                                <option value="{{ $iconName }}">{{ $iconName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="sort_order" class="mb-2 block text-sm font-semibold text-ink">Urutan</label>
                        <input id="sort_order" type="number" min="0" wire:model="sort_order" class="form-input">
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">{{ $editingId ? 'Simpan' : 'Tambah' }}</button>
                    @if ($editingId)
                        <button type="button" wire:click="cancel" class="btn-secondary py-2.5">Batal</button>
                    @endif
                </div>
            </form>
        </div>

        <div class="space-y-3">
            @foreach ($services as $service)
                <div wire:key="service-{{ $service->id }}" class="rounded-2xl border border-ink/10 bg-white p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <x-icon-tile :name="$service->icon ?: 'services'" size="lg" />
                            <div>
                                <p class="text-xs font-semibold text-slate">0{{ $service->sort_order + 1 }}</p>
                                <h3 class="font-display text-lg font-semibold text-ink">{{ $service->t('title', 'id') }}</h3>
                                <p class="mt-1 text-sm text-primary">{{ $service->t('lead', 'id') }}</p>
                                <p class="mt-2 text-sm text-slate">{{ $service->t('body', 'id') }}</p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <button type="button" wire:click="edit({{ $service->id }})" class="text-xs font-semibold text-primary hover:underline">Edit</button>
                            <button type="button" wire:click="delete({{ $service->id }})" wire:confirm="Hapus layanan ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
