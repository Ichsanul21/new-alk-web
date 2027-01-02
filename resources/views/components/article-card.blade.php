@props(['article', 'index', 'reveal' => 'up'])

@php
    $isModel = $article instanceof \App\Models\Article;

    if ($isModel) {
        $title = $article->t('title');
        $excerpt = $article->t('excerpt');
        $icon = $article->icon ?: 'notes';
        $topic = $article->category?->t('name') ?: __('site.insights.eyebrow');
        $url = article_url($article);
        $cover = $article->cover_path ? media_url($article->cover_path) : null;

        $words = str_word_count(strip_tags((string) $article->t('body')));
        $minutes = max(1, (int) ceil($words / 200));
        $meta = $article->published_at?->translatedFormat('d M Y');
    } else {
        $title = $article['title'];
        $excerpt = $article['excerpt'];
        $icon = $article['icon'];
        $topic = $article['topic'];
        $url = null;
        $cover = null;
        $minutes = null;
        $meta = null;
    }
@endphp

<article
    class="article-card flex h-full flex-col rounded-2xl border border-ink/10 bg-white p-6"
    data-reveal="{{ $reveal }}"
    style="--reveal-delay: {{ $index * 90 }}ms"
>
    @if ($cover)
        <a href="{{ $url }}" class="mb-5 block overflow-hidden rounded-xl">
            <img src="{{ $cover }}" srcset="{{ image_srcset($article->cover_path) }}" sizes="(min-width: 768px) 33vw, 100vw" alt="{{ $article->cover_alt ?: $title }}" class="aspect-[16/10] w-full object-cover" loading="lazy">
        </a>
    @endif

    <div class="flex items-center justify-between gap-3">
        <span class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-primary">
            <x-icon-tile :name="$icon" size="sm" />
            {{ $topic }}
        </span>

        @if ($isModel)
            @if ($meta)
                <span class="text-xs font-semibold uppercase tracking-[0.12em] text-slate">{{ $meta }}</span>
            @endif
        @else
            <span class="rounded-full bg-primary-soft px-2.5 py-1 text-xs font-semibold uppercase tracking-[0.12em] text-primary">
                {{ __('site.common.sample') }}
            </span>
        @endif
    </div>

    <h3 class="mt-10 text-balance font-display text-2xl font-semibold leading-snug text-ink">
        @if ($url)
            <a href="{{ $url }}" class="underline-offset-4 hover:text-primary hover:underline">{{ $title }}</a>
        @else
            {{ $title }}
        @endif
    </h3>
    <p class="mt-3 text-pretty text-sm leading-relaxed text-slate">{{ $excerpt }}</p>

    @if ($isModel)
        <div class="mt-auto flex items-center justify-between gap-3 pt-6 text-xs text-slate">
            <span>{{ __('site.insights.card_read_time', ['minutes' => $minutes]) }}</span>
            <a href="{{ $url }}" class="inline-flex min-h-11 items-center font-semibold text-primary underline-offset-4 hover:underline">{{ __('site.common.read_more') }}</a>
        </div>
    @endif
</article>
