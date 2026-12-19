<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(CompanyContentSeeder::class);
        $this->call(AdminUserSeeder::class);
        $this->call(SampleContentSeeder::class);
        $this->call(ProjectSeeder::class);
    }
}
