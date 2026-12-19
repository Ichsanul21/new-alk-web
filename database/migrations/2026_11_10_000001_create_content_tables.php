<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Alenkosa');
            $table->string('tagline')->default('Tech Development & Intelligence Company');
            $table->json('hero_eyebrow')->nullable();
            $table->json('hero_title_top')->nullable();
            $table->json('hero_title_highlight')->nullable();
            $table->json('hero_title_bottom')->nullable();
            $table->json('hero_subhead')->nullable();
            $table->json('hero_tags')->nullable();
            $table->json('hero_primary_cta')->nullable();
            $table->json('hero_secondary_cta')->nullable();
            $table->json('intro')->nullable();
            $table->json('about_lead')->nullable();
            $table->json('about_body_1')->nullable();
            $table->json('about_body_2')->nullable();
            $table->json('vision')->nullable();
            $table->string('contact_whatsapp')->nullable();
            $table->string('contact_whatsapp_url')->nullable();
            $table->json('contact_whatsapp_message')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_address')->nullable();
            $table->json('footer_tagline')->nullable();
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('ai_crawler_policy')->default('allow_all');
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->json('title')->nullable();
            $table->json('lead')->nullable();
            $table->json('body')->nullable();
            $table->json('bullets')->nullable();
            $table->json('best_for')->nullable();
            $table->string('icon')->default('services');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('pillars', function (Blueprint $table) {
            $table->id();
            $table->json('title')->nullable();
            $table->json('lead')->nullable();
            $table->json('body')->nullable();
            $table->string('icon')->default('services');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('core_values', function (Blueprint $table) {
            $table->id();
            $table->json('label')->nullable();
            $table->json('definition')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->json('body')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo_path');
            $table->string('logo_alt')->nullable();
            $table->string('url')->nullable();
            $table->json('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('slug_en');
            $table->json('name')->nullable();
            $table->json('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug');
            $table->string('slug_en');
            $table->json('title')->nullable();
            $table->json('summary')->nullable();
            $table->json('body')->nullable();
            $table->json('body_html')->nullable();
            $table->json('ai_summary')->nullable();
            $table->string('icon')->default('work');
            $table->string('cover_path')->nullable();
            $table->string('cover_alt')->nullable();
            $table->string('project_url')->nullable();
            $table->date('completed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots')->default('index,follow,max-image-preview:large');
            $table->string('schema_type')->default('CreativeWork');
            $table->timestamps();

            $table->index('slug');
            $table->index('slug_en');
            $table->index('published_at');
            $table->index('is_featured');
        });

        Schema::create('project_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->json('alt')->nullable();
            $table->json('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug');
            $table->string('slug_en');
            $table->json('title')->nullable();
            $table->json('excerpt')->nullable();
            $table->json('body')->nullable();
            $table->json('body_html')->nullable();
            $table->json('ai_summary')->nullable();
            $table->string('icon')->default('notes');
            $table->string('cover_path')->nullable();
            $table->string('cover_alt')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots')->default('index,follow,max-image-preview:large');
            $table->string('schema_type')->default('BlogPosting');
            $table->timestamps();

            $table->index('slug');
            $table->index('slug_en');
            $table->index('published_at');
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
        Schema::dropIfExists('project_images');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('missions');
        Schema::dropIfExists('core_values');
        Schema::dropIfExists('pillars');
        Schema::dropIfExists('services');
        Schema::dropIfExists('site_settings');
    }
};
