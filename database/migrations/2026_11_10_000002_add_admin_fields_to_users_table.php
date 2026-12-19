<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
            $table->string('slug')->nullable()->index();
            $table->string('job_title')->nullable();
            $table->json('bio')->nullable();
            $table->string('avatar_path')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_admin',
                'slug',
                'job_title',
                'bio',
                'avatar_path',
                'linkedin_url',
                'is_active',
            ]);
        });
    }
};
