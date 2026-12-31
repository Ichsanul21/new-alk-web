<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;

if (! function_exists('lroute')) {
    function lroute(string $name, array $parameters = []): string
    {
        $route = app()->getLocale() === 'en' ? 'en.'.$name : $name;

        return route($route, $parameters);
    }
}

if (! function_exists('locale_alternates')) {
    function locale_alternates(string $name): array
    {
        return [
            'id' => route($name),
            'en' => route('en.'.$name),
        ];
    }
}

if (! function_exists('section_anchor')) {
    function section_anchor(string $key): string
    {
        $map = [
            'about' => ['tentang', 'about'],
            'direction' => ['arah', 'direction'],
            'services' => ['layanan', 'services'],
            'work' => ['karya', 'work'],
            'process' => ['proses', 'process'],
            'notes' => ['catatan', 'notes'],
            'contact' => ['kontak', 'contact'],
        ];

        $pair = $map[$key] ?? [$key, $key];

        return '#'.(app()->getLocale() === 'en' ? $pair[1] : $pair[0]);
    }
}

if (! function_exists('section_link')) {
    function section_link(string $key): string
    {
        return lroute('home').section_anchor($key);
    }
}

if (! function_exists('section_id')) {
    function section_id(string $key): string
    {
        return ltrim(section_anchor($key), '#');
    }
}

if (! function_exists('site_setting')) {
    function site_setting(): ?SiteSetting
    {
        $cached = app()->bound('site.setting.cache') ? app('site.setting.cache') : null;

        if (is_array($cached) && ($cached['resolved'] ?? false)) {
            return $cached['value'];
        }

        try {
            $setting = SiteSetting::query()->first();
        } catch (Throwable) {
            return null;
        }

        app()->instance('site.setting.cache', [
            'resolved' => true,
            'value' => $setting,
        ]);

        return $setting;
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'images/')) {
            $path = substr($path, 7);
        }

        return asset('images/'.$path);
    }
}

if (! function_exists('image_asset')) {
    function image_asset(?string $path): array
    {
        static $cache = [];

        $cacheKey = (string) $path;

        if (isset($cache[$cacheKey])) {
            return $cache[$cacheKey];
        }

        $src = media_url($path);
        $webp = null;
        $width = null;
        $height = null;
        $exists = $path && (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'));

        if ($path && ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://')) {
            $relative = ltrim($path, '/');

            if (str_starts_with($relative, 'images/')) {
                $relative = substr($relative, 7);
            }

            $absolute = public_path('images/'.$relative);

            if (is_file($absolute)) {
                $exists = true;
                $size = @getimagesize($absolute);

                if ($size) {
                    $width = $size[0];
                    $height = $size[1];
                }

                $info = pathinfo($relative);
                $extension = strtolower($info['extension'] ?? '');

                if ($extension !== '' && $extension !== 'webp') {
                    $webpRelative = ($info['dirname'] === '.' ? '' : $info['dirname'].'/')
                        .$info['filename'].'.webp';

                    if (is_file(public_path('images/'.$webpRelative))) {
                        $webp = media_url($webpRelative);
                    }
                }
            }
        }

        return $cache[$cacheKey] = [
            'src' => $src,
            'exists' => $exists,
            'webp' => $webp,
            'width' => $width,
            'height' => $height,
        ];
    }
}

if (! function_exists('client_initials')) {
    function client_initials(?string $name): string
    {
        $words = preg_split('/\s+/', trim((string) $name)) ?: [];
        $words = array_values(array_filter(
            $words,
            fn (string $word): bool => ! in_array(strtolower(rtrim($word, '.')), ['pt', 'cv', 'tbk'], true),
        ));

        if ($words === []) {
            return '?';
        }

        return implode('', array_map(
            fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)),
            array_slice($words, 0, 2),
        ));
    }
}

if (! function_exists('image_srcset')) {
    function image_srcset(?string $path): ?string
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return null;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'images/')) {
            $path = substr($path, 7);
        }

        $info = pathinfo($path);
        $directory = $info['dirname'] === '.' ? '' : $info['dirname'].'/';
        $srcset = [];

        foreach ([640, 1280] as $width) {
            $variant = $directory.$info['filename'].'-'.$width.'.'.($info['extension'] ?? '');
            $variant = rtrim($variant, '.');

            if (file_exists(public_path('images/'.$variant))) {
                $srcset[] = media_url($variant).' '.$width.'w';
            }
        }

        return $srcset === [] ? null : implode(', ', $srcset);
    }
}

if (! function_exists('project_url')) {
    function project_url(Project $project): string
    {
        $slug = app()->getLocale() === 'en'
            ? ($project->slug_en ?: $project->slug)
            : ($project->slug ?: $project->slug_en);

        return app()->getLocale() === 'en'
            ? route('en.work.show', $slug)
            : route('work.show', $slug);
    }
}

if (! function_exists('article_url')) {
    function article_url(Article $article): string
    {
        $slug = app()->getLocale() === 'en'
            ? ($article->slug_en ?: $article->slug)
            : ($article->slug ?: $article->slug_en);

        return app()->getLocale() === 'en'
            ? route('en.insights.show', $slug)
            : route('insights.show', $slug);
    }
}

if (! function_exists('project_alternates')) {
    function project_alternates(Project $project): array
    {
        return [
            'id' => route('work.show', $project->slug ?: $project->slug_en),
            'en' => route('en.work.show', $project->slug_en ?: $project->slug),
        ];
    }
}

if (! function_exists('article_alternates')) {
    function article_alternates(Article $article): array
    {
        return [
            'id' => route('insights.show', $article->slug ?: $article->slug_en),
            'en' => route('en.insights.show', $article->slug_en ?: $article->slug),
        ];
    }
}

if (! function_exists('category_url')) {
    function category_url(Category $category): string
    {
        $slug = app()->getLocale() === 'en'
            ? ($category->slug_en ?: $category->slug)
            : ($category->slug ?: $category->slug_en);

        return app()->getLocale() === 'en'
            ? route('en.categories.show', $slug)
            : route('categories.show', $slug);
    }
}

if (! function_exists('category_alternates')) {
    function category_alternates(Category $category): array
    {
        return [
            'id' => route('categories.show', $category->slug ?: $category->slug_en),
            'en' => route('en.categories.show', $category->slug_en ?: $category->slug),
        ];
    }
}

if (! function_exists('author_url')) {
    function author_url(User $author): string
    {
        return app()->getLocale() === 'en'
            ? route('en.authors.show', $author->slug)
            : route('authors.show', $author->slug);
    }
}

if (! function_exists('author_alternates')) {
    function author_alternates(User $author): array
    {
        return [
            'id' => route('authors.show', $author->slug),
            'en' => route('en.authors.show', $author->slug),
        ];
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(): string
    {
        $setting = site_setting();
        $base = $setting?->contact_whatsapp_url ?: 'https://wa.me/6281258070694';
        $message = $setting?->t('contact_whatsapp_message') ?: __('site.contact.whatsapp_message');

        $parts = parse_url($base) ?: [];
        $query = [];

        if (! empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        $query['text'] = $message;

        $scheme = $parts['scheme'] ?? 'https';
        $host = $parts['host'] ?? 'wa.me';
        $path = $parts['path'] ?? '';
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        return $scheme.'://'.$host.$port.$path.'?'.http_build_query($query);
    }
}

if (! function_exists('current_locale_is_en')) {
    function current_locale_is_en(): bool
    {
        return app()->getLocale() === 'en';
    }
}

if (! function_exists('locale_switch_urls')) {
    function locale_switch_urls(): array
    {
        $cached = request()->attributes->get('locale_switch_urls');

        if (is_array($cached)) {
            return $cached;
        }

        $route = request()->route();
        $name = $route?->getName() ?? 'home';
        $base = str_starts_with($name, 'en.') ? substr($name, 3) : $name;

        if ($base === 'work.show') {
            $slug = $route?->parameter('slug');
            $project = $slug ? Project::published()
                ->where(fn ($query) => $query->where('slug', $slug)->orWhere('slug_en', $slug))
                ->first() : null;

            if ($project) {
                return project_alternates($project);
            }
        }

        if ($base === 'insights.show') {
            $slug = $route?->parameter('slug');
            $article = $slug ? Article::published()
                ->where(fn ($query) => $query->where('slug', $slug)->orWhere('slug_en', $slug))
                ->first() : null;

            if ($article) {
                return article_alternates($article);
            }
        }

        try {
            return [
                'id' => route($base),
                'en' => route('en.'.$base),
            ];
        } catch (Throwable) {
            return [
                'id' => url('/'),
                'en' => url('/en'),
            ];
        }
    }
}
