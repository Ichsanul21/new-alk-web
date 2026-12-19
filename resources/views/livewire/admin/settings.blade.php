<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Situs</p>
            <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Pengaturan</h1>
            <p class="mt-2 text-sm text-slate">Identitas perusahaan, hero, tentang, kontak, dan meta.</p>
        </div>
        <button type="submit" form="settings-form" class="btn-primary">Simpan</button>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="settings-form" wire:submit="save" class="space-y-6">
        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">Identitas</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-ink">Nama perusahaan</label>
                    <input id="name" type="text" wire:model="name" class="form-input">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="tagline" class="mb-2 block text-sm font-semibold text-ink">Tagline</label>
                    <input id="tagline" type="text" wire:model="tagline" class="form-input">
                    @error('tagline') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">Hero beranda</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['hero_eyebrow', 'Eyebrow'],
                    ['hero_title_top', 'Judul baris atas'],
                    ['hero_title_highlight', 'Judul kata sorotan'],
                    ['hero_title_bottom', 'Judul baris bawah'],
                    ['hero_primary_cta', 'Tombol utama'],
                    ['hero_secondary_cta', 'Tombol kedua'],
                ] as [$field, $label])
                    <div>
                        <label for="{{ $field }}_id" class="mb-2 block text-sm font-semibold text-ink">{{ $label }} ID</label>
                        <input id="{{ $field }}_id" type="text" wire:model="{{ $field }}_id" class="form-input">
                    </div>
                    <div>
                        <label for="{{ $field }}_en" class="mb-2 block text-sm font-semibold text-ink">{{ $label }} EN</label>
                        <input id="{{ $field }}_en" type="text" wire:model="{{ $field }}_en" class="form-input">
                    </div>
                @endforeach
                <div>
                    <label for="hero_subhead_id" class="mb-2 block text-sm font-semibold text-ink">Subjudul ID</label>
                    <textarea id="hero_subhead_id" wire:model="hero_subhead_id" rows="3" class="form-input"></textarea>
                </div>
                <div>
                    <label for="hero_subhead_en" class="mb-2 block text-sm font-semibold text-ink">Subjudul EN</label>
                    <textarea id="hero_subhead_en" wire:model="hero_subhead_en" rows="3" class="form-input"></textarea>
                </div>
                <div>
                    <label for="hero_tags_id" class="mb-2 block text-sm font-semibold text-ink">Tag ID (satu per baris)</label>
                    <textarea id="hero_tags_id" wire:model="hero_tags_id" rows="4" class="form-input"></textarea>
                </div>
                <div>
                    <label for="hero_tags_en" class="mb-2 block text-sm font-semibold text-ink">Tag EN (satu per baris)</label>
                    <textarea id="hero_tags_en" wire:model="hero_tags_en" rows="4" class="form-input"></textarea>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">Tentang dan visi</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="about_lead_id" class="mb-2 block text-sm font-semibold text-ink">Lead ID</label>
                    <textarea id="about_lead_id" wire:model="about_lead_id" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label for="about_lead_en" class="mb-2 block text-sm font-semibold text-ink">Lead EN</label>
                    <textarea id="about_lead_en" wire:model="about_lead_en" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label for="about_body_1_id" class="mb-2 block text-sm font-semibold text-ink">Paragraf 1 ID</label>
                    <textarea id="about_body_1_id" wire:model="about_body_1_id" rows="4" class="form-input"></textarea>
                </div>
                <div>
                    <label for="about_body_1_en" class="mb-2 block text-sm font-semibold text-ink">Paragraf 1 EN</label>
                    <textarea id="about_body_1_en" wire:model="about_body_1_en" rows="4" class="form-input"></textarea>
                </div>
                <div>
                    <label for="about_body_2_id" class="mb-2 block text-sm font-semibold text-ink">Paragraf 2 ID</label>
                    <textarea id="about_body_2_id" wire:model="about_body_2_id" rows="4" class="form-input"></textarea>
                </div>
                <div>
                    <label for="about_body_2_en" class="mb-2 block text-sm font-semibold text-ink">Paragraf 2 EN</label>
                    <textarea id="about_body_2_en" wire:model="about_body_2_en" rows="4" class="form-input"></textarea>
                </div>
                <div>
                    <label for="vision_id" class="mb-2 block text-sm font-semibold text-ink">Visi ID</label>
                    <textarea id="vision_id" wire:model="vision_id" rows="3" class="form-input"></textarea>
                </div>
                <div>
                    <label for="vision_en" class="mb-2 block text-sm font-semibold text-ink">Visi EN</label>
                    <textarea id="vision_en" wire:model="vision_en" rows="3" class="form-input"></textarea>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">Kontak</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="contact_whatsapp" class="mb-2 block text-sm font-semibold text-ink">Nomor WhatsApp</label>
                    <input id="contact_whatsapp" type="text" wire:model="contact_whatsapp" class="form-input">
                </div>
                <div>
                    <label for="contact_whatsapp_url" class="mb-2 block text-sm font-semibold text-ink">URL WhatsApp</label>
                    <input id="contact_whatsapp_url" type="url" wire:model="contact_whatsapp_url" class="form-input">
                    @error('contact_whatsapp_url') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="contact_whatsapp_message_id" class="mb-2 block text-sm font-semibold text-ink">Pesan WhatsApp ID</label>
                    <textarea id="contact_whatsapp_message_id" wire:model="contact_whatsapp_message_id" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label for="contact_whatsapp_message_en" class="mb-2 block text-sm font-semibold text-ink">Pesan WhatsApp EN</label>
                    <textarea id="contact_whatsapp_message_en" wire:model="contact_whatsapp_message_en" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label for="contact_email" class="mb-2 block text-sm font-semibold text-ink">Email</label>
                    <input id="contact_email" type="email" wire:model="contact_email" class="form-input">
                    @error('contact_email') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="contact_address" class="mb-2 block text-sm font-semibold text-ink">Alamat</label>
                    <input id="contact_address" type="text" wire:model="contact_address" class="form-input">
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-ink/10 bg-white p-5">
            <h2 class="font-display text-lg font-semibold text-ink">Footer dan SEO</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="footer_tagline_id" class="mb-2 block text-sm font-semibold text-ink">Footer ID</label>
                    <textarea id="footer_tagline_id" wire:model="footer_tagline_id" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label for="footer_tagline_en" class="mb-2 block text-sm font-semibold text-ink">Footer EN</label>
                    <textarea id="footer_tagline_en" wire:model="footer_tagline_en" rows="2" class="form-input"></textarea>
                </div>
                <div>
                    <label for="meta_title_id" class="mb-2 block text-sm font-semibold text-ink">Meta title ID</label>
                    <input id="meta_title_id" type="text" wire:model="meta_title_id" maxlength="60" class="form-input">
                    @error('meta_title_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="meta_title_en" class="mb-2 block text-sm font-semibold text-ink">Meta title EN</label>
                    <input id="meta_title_en" type="text" wire:model="meta_title_en" maxlength="60" class="form-input">
                    @error('meta_title_en') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="meta_description_id" class="mb-2 block text-sm font-semibold text-ink">Meta description ID</label>
                    <textarea id="meta_description_id" wire:model="meta_description_id" rows="3" maxlength="160" class="form-input"></textarea>
                    @error('meta_description_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="meta_description_en" class="mb-2 block text-sm font-semibold text-ink">Meta description EN</label>
                    <textarea id="meta_description_en" wire:model="meta_description_en" rows="3" maxlength="160" class="form-input"></textarea>
                    @error('meta_description_en') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="og_image" class="mb-2 block text-sm font-semibold text-ink">OG image path</label>
                    <input id="og_image" type="text" wire:model="og_image" class="form-input">
                </div>
                <div>
                    <label for="ai_crawler_policy" class="mb-2 block text-sm font-semibold text-ink">Kebijakan AI crawler</label>
                    <select id="ai_crawler_policy" wire:model="ai_crawler_policy" class="form-input">
                        <option value="allow_all">Izinkan semua</option>
                        <option value="search_only">Hanya mesin pencari</option>
                        <option value="block_all">Blokir semua crawler AI</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-primary">Simpan pengaturan</button>
        </div>
    </form>
</div>
