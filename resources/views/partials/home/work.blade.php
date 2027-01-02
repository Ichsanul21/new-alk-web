<x-section
    :id="section_id('work')"
    tone="soft"
    icon="work"
    motif="work"
    motif-position="left"
    motif-size="md"
    :fit="true"
    class="fit-work"
    :eyebrow="__('site.work.eyebrow')"
    :title="__('site.work.heading')"
    :intro="__('site.work.intro')"
>
    @if ($projects->isNotEmpty())
        <div class="work-grid mt-12 grid gap-5 md:grid-cols-3">
            @foreach ($projects as $index => $project)
                <x-project-card :project="$project" :index="$index" reveal="none" />
            @endforeach
        </div>
    @else
        <div class="work-grid mt-12 grid gap-5 md:grid-cols-3">
            @foreach (__('placeholders.projects') as $index => $project)
                <x-project-card :project="$project" :index="$index" reveal="none" />
            @endforeach
        </div>
    @endif

    <div class="work-cta mt-8 flex flex-wrap items-center justify-between gap-4" data-reveal="up" style="--reveal-delay: 120ms">
        <a href="{{ lroute('work') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-primary underline-offset-4 hover:underline">
            {{ __('site.work.cta') }}
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>
        <a href="{{ section_anchor('contact') }}" class="btn-primary">{{ __('site.hero.primary') }}</a>
    </div>
</x-section>
