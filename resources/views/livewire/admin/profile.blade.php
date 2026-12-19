<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate">Akun</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink">Profil</h1>
        <p class="mt-2 text-sm text-slate">Data ini tampil di halaman penulis publik jika profil aktif.</p>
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

    <form wire:submit="save" class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="space-y-6">
            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">Identitas</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-ink">Nama</label>
                        <input id="name" type="text" wire:model="name" class="form-input">
                        @error('name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-ink">Email</label>
                        <input id="email" type="email" wire:model="email" class="form-input">
                        @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="slug" class="mb-2 block text-sm font-semibold text-ink">Slug penulis</label>
                        <input id="slug" type="text" wire:model="slug" class="form-input">
                        @error('slug') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="job_title" class="mb-2 block text-sm font-semibold text-ink">Jabatan</label>
                        <input id="job_title" type="text" wire:model="job_title" class="form-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="linkedin_url" class="mb-2 block text-sm font-semibold text-ink">LinkedIn</label>
                        <input id="linkedin_url" type="url" wire:model="linkedin_url" placeholder="https://" class="form-input">
                        @error('linkedin_url') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">Bio</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="bio_id" class="mb-2 block text-sm font-semibold text-ink">Bio ID</label>
                        <textarea id="bio_id" wire:model="bio_id" rows="4" class="form-input"></textarea>
                    </div>
                    <div>
                        <label for="bio_en" class="mb-2 block text-sm font-semibold text-ink">Bio EN</label>
                        <textarea id="bio_en" wire:model="bio_en" rows="4" class="form-input"></textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">Kata sandi</h2>
                <p class="mt-1 text-xs text-slate">Kosongkan jika tidak ingin mengganti.</p>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-ink">Kata sandi baru</label>
                        <input id="password" type="password" wire:model="password" class="form-input">
                        @error('password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-ink">Ulangi kata sandi</label>
                        <input id="password_confirmation" type="password" wire:model="password_confirmation" class="form-input">
                    </div>
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-ink/10 bg-white p-5">
                <h2 class="font-display text-lg font-semibold text-ink">Foto profil</h2>

                @if ($avatar)
                    <img src="{{ $avatar->temporaryUrl() }}" alt="Pratinjau foto" class="mt-4 h-32 w-32 rounded-full border border-ink/10 object-cover">
                @elseif ($avatar_path)
                    <img src="{{ media_url($avatar_path) }}" alt="{{ $name }}" class="mt-4 h-32 w-32 rounded-full border border-ink/10 object-cover">
                @endif

                <input type="file" wire:model="avatar" accept="image/*" class="mt-4 block w-full text-xs text-slate file:mr-3 file:rounded-md file:border-0 file:bg-primary-soft file:px-3 file:py-2 file:text-xs file:font-semibold file:text-primary">
                <div wire:loading wire:target="avatar" class="mt-2 text-xs text-slate">Mengunggah...</div>
                @error('avatar') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            @if ($slug)
                <div class="rounded-2xl border border-ink/10 bg-white p-5 text-xs text-slate">
                    <p class="font-semibold text-ink">Halaman publik</p>
                    <a href="{{ route('authors.show', $slug) }}" target="_blank" class="mt-2 inline-flex font-semibold text-primary hover:underline">Lihat halaman penulis</a>
                </div>
            @endif

            <button type="submit" class="btn-primary w-full">Simpan profil</button>
        </aside>
    </form>
</div>
