<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@alenkosa.test');
        $envPassword = env('ADMIN_PASSWORD');

        if (! $envPassword) {
            if (app()->environment('production')) {
                $this->command?->warn('ADMIN_PASSWORD is not set. Skipping admin seeder in production.');

                return;
            }
        }

        $name = env('ADMIN_NAME', 'Admin Alenkosa');
        $user = User::query()->firstOrNew(['email' => $email]);

        $user->fill([
            'name' => $name,
            'is_admin' => true,
            'is_active' => true,
            'slug' => Str::slug($name),
            'job_title' => 'Administrator',
            'bio' => [
                'id' => 'Admin Alenkosa mengelola konten, portofolio, dan publikasi di situs perusahaan.',
                'en' => 'The Alenkosa admin manages content, portfolio, and publishing on the company site.',
            ],
        ]);

        if (! $user->exists) {
            $user->password = $envPassword ?: 'password';
        } elseif ($envPassword) {
            $user->password = $envPassword;
        }

        $user->save();
    }
}
