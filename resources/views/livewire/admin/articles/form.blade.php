<div class="space-y-6" x-data="{ tab: 'id', manualSlug: false, manualSeo: false }">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-slate hover:text-primary">Kembali ke artikel</a>
            <h1 class="mt-2 font-display text-3xl font-semibold text-ink">
                {{ $article ? 'Edit artikel' : 'Artikel baru' }}
            </h1>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full bg-primary-soft px-3 py-1 text-xs font-semibold text-primary">Kelengkapan {{ $completeness }}%</span>
            <span class="text-xs text-slate">
                {{ $article?->published_at ? 'Terjadwal atau terbit' : 'Draf' }}
            </span>
            <button type="submit" form="article-form" class="btn-primary">Simpan</button>
        </div>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali isian berikut:</p>
            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="article-form" wire:submit="save" class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="space-y-6">
            <div class="rounded-2xl border border-ink/10 bg-white">
                <div class="flex border-b border-ink/10">
                    <button type="button" @click="tab = 'id'" :class="tab === 'id' ? 'border-primary text-primary' : 'border-transparent text-slate'" class="border-b-2 px-5 py-3 text-sm font-semibold">Indonesia</button>
                    <button type="button" @click="tab = 'en'" :class="tab === 'en' ? 'border-primary text-primary' : 'border-transparent text-slate'" class="border-b-2 px-5 py-3 text-sm font-semibold">English</button>
                    <button type="button" wire:click="togglePreview" class="ml-auto px-5 py-3 text-xs font-semibold text-primary hover:underline">{{ $showPreview ? 'Tutup pratinjau' : 'Pratinjau Markdown' }}</button>
                </div>

                @if ($showPreview && $previewHtml)
                    <div class="space-y-6 border-b border-ink/10 bg-page p-5">
                        <div>
                            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.12em] text-slate">Pratinjau ID</p>
                            <div class="article-body">{!! $previewHtml['id'] !!}</div>
                        </div>
                        <div>
                            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.12em] text-slate">Pratinjau EN</p>
                            <div class="article-body">{!! $previewHtml['en'] !!}</div>
                        </div>
                    </div>
                @endif

                <div class="space-y-5 p-5">
                    <div x-show="tab === 'id'" x-cloak>
                        <label for="title_id" class="mb-2 block text-sm font-semibold text-ink">Judul (ID)</label>
                        <input id="title_id" type="text" wire:model.blur="title_id" class="form-input">
                        @error('title_id') <p class="form-error">{{ $message }}</p> @enderror

                        <label for="excerpt_id" class="mb-2 mt-5 block text-sm font-semibold text-ink">Ringkasan (ID)</label>
                        <textarea id="excerpt_id" wire:model="excerpt_id" rows="3" class="form-input"></textarea>
                        @error('excerpt_id') <p class="form-error">{{ $message }}</p> @enderror

                        <label for="body_id" class="mb-2 mt-5 block text-sm font-semibold text-ink">Isi (ID)</label>
                        <x-admin.wysiwyg id="body_id" model="body_id" :value="$body_id" />
                        @error('body_id') <p class="form-error">{{ $message }}</p> @enderror

                        <label for="ai_summary_id" class="mb-2 mt-5 block text-sm font-semibold text-ink">Ringkasan AI (ID)</label>
                        <textarea id="ai_summary_id" wire:model="ai_summary_id" rows="3" class="form-input"></textarea>
                    </div>

                    <div x-show="tab === 'en'" x-cloak>
                        <label for="title_en" class="mb-2 block text-sm font-semibold text-ink">Judul (EN)</label>
                        <input id="title_en" type="text" wire:model.blur="title_en" class="form-input">
                        @error('title_en') <p class="form-error">{{ $message }}</p> @enderror

                        <label for="excerpt_en" class="mb-2 mt-5 block text-sm font-semibold text-ink">Ringkasan (EN)</label>
                        <textarea id="excerpt_en" wire:model="excerpt_en" rows="3" class="form-input"></textarea>
                        @error('excerpt_en') <p class="form-error">{{ $message }}</p> @enderror

                        <label for="body_en" class="mb-2 mt-5 block text-sm font-semibold text-ink">Isi (EN)</label>
                        <x-admin.wysiwyg id="body_en" model="body_en" :value="$body_en" />
                        @error('body_en') <p class="form-error">{{ $message }}</p> @enderror

                        <label for="ai_summary_en" class="mb-2 mt-5 block text-sm font-semibold text-ink">Ringkasan AI (EN)</label>
                        <textarea id="ai_summary_en" wire:model="ai_summary_en" rows="3" class="form-input"></textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-display text-lg font-semibold text-ink">Slug dan kategori</h2>
                    <button type="button" @click="manualSlug = !manualSlug" :aria-expanded="manualSlug.toString()" class="text-xs font-semibold text-primary hover:underline" x-text="manualSlug ? 'Tutup' : 'Ubah manual'"></button>
                </div>
                <div class="mt-3 rounded-lg border border-ink/10 bg-page px-4 py-3">
                    <p class="text-xs text-slate">Slug otomatis dari judul.</p>
                </div>
                <div x-show="manualSlug" x-cloak class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="slug" class="mb-2 block text-sm font-semibold text-ink">Slug ID</label>
                        <input id="slug" type="text" wire:model.blur="slug" placeholder="otomatis dari judul" class="form-input">
                        @error('slug') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="slug_en" class="mb-2 block text-sm font-semibold text-ink">Slug EN</label>
                        <input id="slug_en" type="text" wire:model.blur="slug_en" placeholder="otomatis dari judul" class="form-input">
                        @error('slug_en') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="category_id" class="mb-2 block text-sm font-semibold text-ink">Kategori</label>
                        <select id="category_id" wire:model="category_id" class="form-input">
                            <option value="">Tanpa kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->t('name', 'id') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="author_id" class="mb-2 block text-sm font-semibold text-ink">Penulis</label>
                        <select id="author_id" wire:model="author_id" class="form-input">
                            <option value="">Gunakan akun saya</option>
                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}">{{ $author->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-display text-lg font-semibold text-ink">SEO</h2>
                    <button type="button" @click="manualSeo = !manualSeo" :aria-expanded="manualSeo.toString()" class="text-xs font-semibold text-primary hover:underline" x-text="manualSeo ? 'Tutup' : 'Ubah manual'"></button>
                </div>
                <p x-show="!manualSeo" class="mt-2 text-xs text-slate">Diisi otomatis saat simpan.</p>
                <div x-show="manualSeo" x-cloak class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="meta_title_id" class="mb-2 block text-sm font-semibold text-ink">Meta title ID</label>
                        <input id="meta_title_id" type="text" wire:model="meta_title_id" maxlength="60" class="form-input">
                    </div>
                    <div>
                        <label for="meta_title_en" class="mb-2 block text-sm font-semibold text-ink">Meta title EN</label>
                        <input id="meta_title_en" type="text" wire:model="meta_title_en" maxlength="60" class="form-input">
                    </div>
                    <div>
                        <label for="meta_description_id" class="mb-2 block text-sm font-semibold text-ink">Meta description ID</label>
                        <textarea id="meta_description_id" wire:model="meta_description_id" rows="3" maxlength="160" class="form-input"></textarea>
                    </div>
                    <div>
                        <label for="meta_description_en" class="mb-2 block text-sm font-semibold text-ink">Meta description EN</label>
                        <textarea id="meta_description_en" wire:model="meta_description_en" rows="3" maxlength="160" class="form-input"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">Publikasi</h2>

                <label for="published_at" class="mb-2 mt-4 block text-sm font-semibold text-ink">Tanggal terbit</label>
                <input id="published_at" type="datetime-local" wire:model="published_at" class="form-input">
                <p class="mt-2 text-xs text-slate">Kosongkan untuk draf. Tanggal masa depan menjadi terjadwal.</p>
                @error('published_at') <p class="form-error">{{ $message }}</p> @enderror

                <label class="mt-4 flex items-center gap-2 text-sm text-ink">
                    <input type="checkbox" wire:model="is_featured" class="rounded border-ink/20">
                    Tampilkan sebagai unggulan
                </label>

                <label for="icon" class="mb-2 mt-4 block text-sm font-semibold text-ink">Ikon</label>
                <select id="icon" wire:model="icon" class="form-input">
                    @foreach (['notes', 'software', 'iot', 'media', 'social', 'ai', 'data', 'architecture', 'security', 'maintenance'] as $iconName)
                        <option value="{{ $iconName }}">{{ $iconName }}</option>
                    @endforeach
                </select>
            </div>

            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">Gambar sampul</h2>

                @if ($cover)
                    <img src="{{ $cover->temporaryUrl() }}" alt="Pratinjau sampul" class="mt-4 w-full rounded-lg border border-ink/10">
                @elseif ($cover_path)
                    <img src="{{ media_url($cover_path) }}" alt="Sampul tersimpan" class="mt-4 w-full rounded-lg border border-ink/10">
                @endif

                <input type="file" wire:model="cover" accept="image/*" class="mt-4 block w-full text-xs text-slate file:mr-3 file:rounded-md file:border-0 file:bg-primary-soft file:px-3 file:py-2 file:text-xs file:font-semibold file:text-primary">
                <div wire:loading wire:target="cover" class="mt-2 text-xs text-slate">Mengunggah...</div>
                @error('cover') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            @if ($article)
                <div class="rounded-2xl border border-ink/10 bg-white p-5 text-xs text-slate">
                    <p>Dibuat {{ $article->created_at->format('d M Y H:i') }}</p>
                    <p class="mt-1">Diperbarui {{ $article->updated_at->format('d M Y H:i') }}</p>
                    <a href="{{ URL::temporarySignedRoute('preview.article', now()->addMinutes(30), $article) }}" target="_blank" class="mt-3 inline-flex font-semibold text-primary hover:underline">Pratinjau draf</a>
                    @if ($article->published_at && $article->published_at->isPast())
                        <a href="{{ route('insights.show', $article->slug ?: $article->slug_en) }}" target="_blank" class="mt-3 ml-4 inline-flex font-semibold text-primary hover:underline">Lihat di situs</a>
                    @endif
                </div>
            @endif
        </aside>
    </form>
</div>
