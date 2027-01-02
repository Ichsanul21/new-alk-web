<x-section
    :id="section_id('notes')"
    tone="soft"
    icon="notes"
    motif="notes"
    motif-position="bottom-left"
    motif-size="md"
    :fit="true"
    class="fit-notes"
    :eyebrow="__('site.insights.eyebrow')"
    :title="__('site.insights.heading')"
    :intro="__('site.insights.intro')"
>
    @if ($articles->isNotEmpty())
        <div class="notes-grid mt-12 grid gap-5 md:grid-cols-3">
            @foreach ($articles as $index => $article)
                <x-article-card :article="$article" :index="$index" reveal="fade" />
            @endforeach
        </div>
    @else
        <div class="notes-grid mt-12 grid gap-5 md:grid-cols-3">
            @foreach (__('placeholders.articles') as $index => $article)
                <x-article-card :article="$article" :index="$index" reveal="fade" />
            @endforeach
        </div>
    @endif

    <div class="notes-cta mt-8 flex justify-end" data-reveal="up" style="--reveal-delay: 120ms">
        <a href="{{ lroute('insights') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-primary underline-offset-4 hover:underline">
            {{ __('site.insights.cta') }}
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>
    </div>
</x-section>
