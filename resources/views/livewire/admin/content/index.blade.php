<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Konten</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Konten perusahaan</h1>
        <p class="mt-2 text-sm text-slate">Pilar, nilai inti, dan misi yang tampil di bagian tentang.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        @foreach ([['pillars', 'Pilar'], ['values', 'Nilai'], ['missions', 'Misi']] as [$key, $label])
            <button type="button" wire:click="$set('tab', '{{ $key }}')" class="rounded-full px-4 py-2 text-sm font-semibold {{ $tab === $key ? 'bg-primary text-white' : 'bg-white text-slate border border-ink/10' }}">{{ $label }}</button>
        @endforeach
    </div>

    @if ($tab === 'pillars')
        <div class="grid gap-6 lg:grid-cols-[440px_1fr]">
            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">{{ $pillarId ? 'Edit pilar' : 'Tambah pilar' }}</h2>
                <form wire:submit="savePillar" class="mt-4 space-y-3">
                    <div>
                        <label for="pillar_title_id" class="mb-2 block text-sm font-semibold text-ink">Judul ID</label>
                        <input id="pillar_title_id" type="text" wire:model="pillar_title_id" class="form-input">
                        @error('pillar_title_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="pillar_title_en" class="mb-2 block text-sm font-semibold text-ink">Judul EN</label>
                        <input id="pillar_title_en" type="text" wire:model="pillar_title_en" class="form-input">
                        @error('pillar_title_en') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="pillar_lead_id" class="mb-2 block text-sm font-semibold text-ink">Lead ID</label>
                        <input id="pillar_lead_id" type="text" wire:model="pillar_lead_id" class="form-input">
                    </div>
                    <div>
                        <label for="pillar_lead_en" class="mb-2 block text-sm font-semibold text-ink">Lead EN</label>
                        <input id="pillar_lead_en" type="text" wire:model="pillar_lead_en" class="form-input">
                    </div>
                    <div>
                        <label for="pillar_body_id" class="mb-2 block text-sm font-semibold text-ink">Isi ID</label>
                        <textarea id="pillar_body_id" wire:model="pillar_body_id" rows="4" class="form-input"></textarea>
                    </div>
                    <div>
                        <label for="pillar_body_en" class="mb-2 block text-sm font-semibold text-ink">Isi EN</label>
                        <textarea id="pillar_body_en" wire:model="pillar_body_en" rows="4" class="form-input"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="pillar_icon" class="mb-2 block text-sm font-semibold text-ink">Ikon</label>
                            <select id="pillar_icon" wire:model="pillar_icon" class="form-input">
                                @foreach (['software', 'iot', 'media', 'social', 'ai', 'data', 'architecture', 'security', 'maintenance'] as $iconName)
                                    <option value="{{ $iconName }}">{{ $iconName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="pillar_sort" class="mb-2 block text-sm font-semibold text-ink">Urutan</label>
                            <input id="pillar_sort" type="number" min="0" wire:model="pillar_sort" class="form-input">
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary">{{ $pillarId ? 'Simpan' : 'Tambah' }}</button>
                        @if ($pillarId)
                            <button type="button" wire:click="resetPillar" class="btn-secondary py-2.5">Batal</button>
                        @endif
                    </div>
                </form>
            </div>

            <div class="space-y-3">
                @foreach ($pillars as $pillar)
                    <div wire:key="pillar-{{ $pillar->id }}" class="rounded-2xl border border-ink/10 bg-white p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs text-slate">{{ $pillar->sort_order }}</p>
                                <h3 class="font-display text-lg font-semibold text-ink">{{ $pillar->t('title', 'id') }}</h3>
                                <p class="mt-1 text-sm text-primary">{{ $pillar->t('lead', 'id') }}</p>
                                <p class="mt-2 text-sm text-slate">{{ $pillar->t('body', 'id') }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <button type="button" wire:click="editPillar({{ $pillar->id }})" class="text-xs font-semibold text-primary hover:underline">Edit</button>
                                <button type="button" wire:click="deletePillar({{ $pillar->id }})" wire:confirm="Hapus pilar ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($tab === 'values')
        <div class="grid gap-6 lg:grid-cols-[440px_1fr]">
            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">{{ $valueId ? 'Edit nilai' : 'Tambah nilai' }}</h2>
                <form wire:submit="saveValue" class="mt-4 space-y-3">
                    <div>
                        <label for="value_label_id" class="mb-2 block text-sm font-semibold text-ink">Label ID</label>
                        <input id="value_label_id" type="text" wire:model="value_label_id" class="form-input">
                        @error('value_label_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="value_label_en" class="mb-2 block text-sm font-semibold text-ink">Label EN</label>
                        <input id="value_label_en" type="text" wire:model="value_label_en" class="form-input">
                        @error('value_label_en') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="value_definition_id" class="mb-2 block text-sm font-semibold text-ink">Definisi ID</label>
                        <textarea id="value_definition_id" wire:model="value_definition_id" rows="3" class="form-input"></textarea>
                    </div>
                    <div>
                        <label for="value_definition_en" class="mb-2 block text-sm font-semibold text-ink">Definisi EN</label>
                        <textarea id="value_definition_en" wire:model="value_definition_en" rows="3" class="form-input"></textarea>
                    </div>
                    <div>
                        <label for="value_sort" class="mb-2 block text-sm font-semibold text-ink">Urutan</label>
                        <input id="value_sort" type="number" min="0" wire:model="value_sort" class="form-input">
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary">{{ $valueId ? 'Simpan' : 'Tambah' }}</button>
                        @if ($valueId)
                            <button type="button" wire:click="resetValue" class="btn-secondary py-2.5">Batal</button>
                        @endif
                    </div>
                </form>
            </div>

            <div class="space-y-3">
                @foreach ($values as $value)
                    <div wire:key="value-{{ $value->id }}" class="rounded-2xl border border-ink/10 bg-white p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-display text-lg font-semibold text-ink">{{ $value->t('label', 'id') }}</h3>
                                <p class="mt-1 text-sm text-slate">{{ $value->t('definition', 'id') }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <button type="button" wire:click="editValue({{ $value->id }})" class="text-xs font-semibold text-primary hover:underline">Edit</button>
                                <button type="button" wire:click="deleteValue({{ $value->id }})" wire:confirm="Hapus nilai ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($tab === 'missions')
        <div class="grid gap-6 lg:grid-cols-[440px_1fr]">
            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">{{ $missionId ? 'Edit misi' : 'Tambah misi' }}</h2>
                <form wire:submit="saveMission" class="mt-4 space-y-3">
                    <div>
                        <label for="mission_body_id" class="mb-2 block text-sm font-semibold text-ink">Misi ID</label>
                        <textarea id="mission_body_id" wire:model="mission_body_id" rows="4" class="form-input"></textarea>
                        @error('mission_body_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mission_body_en" class="mb-2 block text-sm font-semibold text-ink">Misi EN</label>
                        <textarea id="mission_body_en" wire:model="mission_body_en" rows="4" class="form-input"></textarea>
                        @error('mission_body_en') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mission_sort" class="mb-2 block text-sm font-semibold text-ink">Urutan</label>
                        <input id="mission_sort" type="number" min="0" wire:model="mission_sort" class="form-input">
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary">{{ $missionId ? 'Simpan' : 'Tambah' }}</button>
                        @if ($missionId)
                            <button type="button" wire:click="resetMission" class="btn-secondary py-2.5">Batal</button>
                        @endif
                    </div>
                </form>
            </div>

            <div class="space-y-3">
                @foreach ($missions as $mission)
                    <div wire:key="mission-{{ $mission->id }}" class="rounded-2xl border border-ink/10 bg-white p-5">
                        <div class="flex items-start justify-between gap-4">
                            <p class="text-sm text-slate">{{ $mission->t('body', 'id') }}</p>
                            <div class="shrink-0 text-right">
                                <button type="button" wire:click="editMission({{ $mission->id }})" class="text-xs font-semibold text-primary hover:underline">Edit</button>
                                <button type="button" wire:click="deleteMission({{ $mission->id }})" wire:confirm="Hapus misi ini?" class="ml-3 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
