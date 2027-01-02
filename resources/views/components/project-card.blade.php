@props(['project', 'index', 'reveal' => 'up'])

@php
    $artClasses = [
        'bg-[radial-gradient(circle_at_20%_20%,rgba(191,217,239,0.55),transparent_55%)]',
        'bg-[radial-gradient(circle_at_80%_20%,rgba(226,212,226,0.5),transparent_55%)]',
        'bg-[radial-gradient(circle_at_50%_85%,rgba(255,255,255,0.18),transparent_55%)]',
    ];

    $art = $artClasses[$index % count($artClasses)];

    $isModel = $project instanceof \App\Models\Project;

    if ($isModel) {
        $title = $project->t('title');
        $summary = $project->t('summary');
        $icon = $project->icon ?: 'work';
        $cover = $project->cover_path ? media_url($project->cover_path) : null;
        $url = project_url($project);
        $badge = $project->client?->name;
        $tags = array_values(array_filter([
            $project->client?->name,
            $project->completed_at?->format('Y'),
        ]));
    } else {
        $title = $project['title'];
        $summary = $project['summary'];
        $icon = $project['icon'];
        $cover = null;
        $url = null;
        $badge = __('site.common.sample');
        $tags = $project['tags'];
    }
@endphp

<article
    class="project-card group flex h-full flex-col overflow-hidden rounded-2xl border border-ink/10 bg-white"
    @if ($reveal !== 'none') data-reveal="{{ $reveal }}" @endif
    style="--reveal-delay: {{ $index * 90 }}ms"
>
    <div class="project-card-media relative aspect-[4/3] overflow-hidden bg-primary {{ $cover ? '' : $art }}">
        @if ($cover)
            <img
                src="{{ $cover }}"
                srcset="{{ image_srcset($project->cover_path) }}"
                sizes="(min-width: 768px) 33vw, 100vw"
                alt="{{ $project->cover_alt ?: $title }}"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                loading="lazy"
            >
        @else
            <x-icon
                :name="$icon"
                size="2xl"
                class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-white/25"
            />
        @endif

        <span class="absolute left-4 top-4 font-display text-xs font-semibold tracking-[0.16em] text-white/70">
            0{{ $index + 1 }}
        </span>

        @if ($badge)
            <span class="absolute right-4 top-4 max-w-[70%] truncate rounded-full bg-white px-2.5 py-1 text-xs font-semibold uppercase tracking-[0.12em] text-primary">
                {{ $badge }}
            </span>
        @endif
    </div>

    <div class="project-card-body flex flex-1 flex-col p-5">
        <div class="flex items-center gap-3">
            <x-icon-tile :name="$icon" size="sm" />
            <h3 class="text-balance font-display text-lg font-semibold text-ink">
                @if ($url)
                    <a href="{{ $url }}" class="underline-offset-4 hover:text-primary hover:underline">{{ $title }}</a>
                @else
                    {{ $title }}
                @endif
            </h3>
        </div>

        <p class="mt-3 text-pretty text-sm leading-relaxed text-slate">{{ $summary }}</p>

        <ul class="mt-auto flex flex-wrap gap-2 pt-4">
            @foreach ($tags as $tag)
                <li class="rounded-full border border-ink/10 px-2.5 py-1 text-xs font-medium text-slate">{{ $tag }}</li>
            @endforeach
        </ul>

        @if ($url)
            <a href="{{ $url }}" class="mt-4 inline-flex min-h-11 items-center gap-2 text-xs font-semibold text-primary underline-offset-4 hover:underline">
                {{ __('site.work.card_cta') }}
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        @endif
    </div>
</article>
