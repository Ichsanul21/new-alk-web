<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {email} {--name=} {--password=}';

    protected $description = 'Create or update an admin user';

    public function handle(): int
    {
        $email = $this->argument('email');
        $name = $this->option('name') ?: $this->ask('Name', 'Admin');
        $password = $this->option('password') ?: $this->secret('Password');

        if (! $password || strlen($password) < 8) {
            $this->error('Password must be at least 8 characters.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'is_admin' => true,
                'is_active' => true,
                'slug' => Str::slug($name),
            ],
        );

        $this->info("Admin ready: {$user->email}");

        return self::SUCCESS;
    }
}
