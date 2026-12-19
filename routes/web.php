<?php

use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientsController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InsightsController;
use App\Http\Controllers\LlmsController;
use App\Http\Controllers\LlmsFullController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WorkController;
use App\Livewire\Admin\Articles\ArticleForm;
use App\Livewire\Admin\Articles\ArticlesIndex;
use App\Livewire\Admin\Categories\CategoriesIndex;
use App\Livewire\Admin\Clients\ClientsIndex;
use App\Livewire\Admin\Content\ContentIndex;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Messages\MessagesIndex;
use App\Livewire\Admin\Profile;
use App\Livewire\Admin\Projects\ProjectForm;
use App\Livewire\Admin\Projects\ProjectsIndex;
use App\Livewire\Admin\Redirects\RedirectsIndex;
use App\Livewire\Admin\Services\ServicesIndex;
use App\Livewire\Admin\Settings;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [LoginController::class, 'show'])->name('login')->middleware('guest');
    Route::post('login', [LoginController::class, 'login'])->name('login.store')->middleware('guest');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', Dashboard::class)->name('dashboard');

        Route::get('articles', ArticlesIndex::class)->name('articles.index');
        Route::get('articles/create', ArticleForm::class)->name('articles.create');
        Route::get('articles/{article}/edit', ArticleForm::class)->name('articles.edit');

        Route::get('projects', ProjectsIndex::class)->name('projects.index');
        Route::get('projects/create', ProjectForm::class)->name('projects.create');
        Route::get('projects/{project}/edit', ProjectForm::class)->name('projects.edit');

        Route::get('clients', ClientsIndex::class)->name('clients.index');
        Route::get('categories', CategoriesIndex::class)->name('categories.index');
        Route::get('services', ServicesIndex::class)->name('services.index');
        Route::get('messages', MessagesIndex::class)->name('messages.index');
        Route::get('content', ContentIndex::class)->name('content.index');
        Route::get('redirects', RedirectsIndex::class)->name('redirects.index');
        Route::get('settings', Settings::class)->name('settings');
        Route::get('profile', Profile::class)->name('profile');
    });
});

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemaps/pages.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');
Route::get('/sitemaps/articles.xml', [SitemapController::class, 'articles'])->name('sitemap.articles');
Route::get('/sitemaps/projects.xml', [SitemapController::class, 'projects'])->name('sitemap.projects');
Route::get('/llms.txt', LlmsController::class)->name('llms');
Route::get('/llms-full.txt', LlmsFullController::class)->name('llms.full');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/feed.xml', FeedController::class)->name('feed');
Route::get('/en/feed.xml', FeedController::class)->name('en.feed');

Route::get('/preview/project/{project}', [ProjectController::class, 'preview'])
    ->name('preview.project')
    ->middleware('signed');
Route::get('/preview/article/{article}', [ArticleController::class, 'preview'])
    ->name('preview.article')
    ->middleware('signed');

Route::get('/', HomeController::class)->name('home');
Route::get('/portofolio', WorkController::class)->name('work');
Route::get('/portofolio/{slug}', [ProjectController::class, 'show'])->name('work.show');
Route::get('/artikel', InsightsController::class)->name('insights');
Route::get('/artikel/kategori/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('insights.show');
Route::get('/klien', ClientsController::class)->name('clients');
Route::get('/penulis/{slug}', [AuthorController::class, 'show'])->name('authors.show');
Route::get('/kebijakan-privasi', PrivacyController::class)->name('privacy');

Route::prefix('en')->name('en.')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/work', WorkController::class)->name('work');
    Route::get('/work/{slug}', [ProjectController::class, 'show'])->name('work.show');
    Route::get('/articles', InsightsController::class)->name('insights');
    Route::get('/articles/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('insights.show');
    Route::get('/clients', ClientsController::class)->name('clients');
    Route::get('/authors/{slug}', [AuthorController::class, 'show'])->name('authors.show');
    Route::get('/privacy-policy', PrivacyController::class)->name('privacy');
});

Route::fallback(RedirectController::class);
