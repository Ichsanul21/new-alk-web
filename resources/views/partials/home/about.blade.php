@php
    $pillarIcons = ['software', 'iot', 'media'];

    $pillarItems = $pillars->map(fn ($pillar) => [
        'title' => $pillar->t('title'),
        'lead' => $pillar->t('lead'),
        'body' => $pillar->t('body'),
        'icon' => $pillar->icon ?: 'services',
    ])->all();

    if (empty($pillarItems)) {
        $pillarItems = collect(__('site.pillars'))->values()->map(fn ($pillar, $index) => [
            'title' => $pillar['title'],
            'lead' => $pillar['lead'],
            'body' => $pillar['body'],
            'icon' => $pillarIcons[$index] ?? 'services',
        ])->all();
    }
@endphp

<section id="{{ section_id('about') }}" class="section section-soft fit-about" data-section-slide data-tech-section data-sheet data-fit-screen>
    <x-tech-lines variant="about" />

    <x-section-motif name="about" position="right" size="md" opacity="02" />

    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-44 bottom-0 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgba(226,212,226,0.5),transparent_68%)]"></div>
    </div>

    <div class="site-shell section-pad" data-slide-content>
        <div class="about-grid grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10">
            <div class="lg:self-start" data-reveal="left">
                <p class="eyebrow" data-reveal="up">
                    <x-icon-tile name="about" size="sm" />
                    {{ __('site.about.eyebrow') }}
                </p>

                <h2 class="section-title" data-reveal="up" style="--reveal-delay: 60ms" data-split>
                    {{ __('site.about.heading') }}
                </h2>

                <div class="about-lifecycle mt-6" data-reveal="up" style="--reveal-delay: 120ms">
                    <p class="eyebrow">
                        <x-icon-tile name="process" size="sm" />
                        {{ __('site.about.lifecycle_heading') }}
                    </p>

                    <ol class="lifecycle-track mt-4">
                        @foreach (__('site.about.lifecycle') as $index => $step)
                            <li class="lifecycle-step">
                                <span class="lifecycle-node">0{{ $index + 1 }}</span>
                                <p class="lifecycle-title">{{ $step['title'] }}</p>
                                <p class="lifecycle-note">{{ $step['note'] }}</p>
                            </li>
                        @endforeach
                    </ol>

                    <div class="lifecycle-solutions mt-4">
                        <p class="lifecycle-solutions-label">{{ __('site.about.solution_heading') }}</p>
                        <ul class="mt-2 flex flex-wrap gap-1.5">
                            @foreach (__('site.about.solution_types') as $type)
                                <li class="lifecycle-chip">{{ $type }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <p class="sr-only">{{ $settings?->t('about_lead') ?: __('site.about.lead') }}</p>
                </div>

                <div class="about-body mt-5 max-w-[65ch] space-y-3 text-pretty text-sm leading-relaxed text-slate sm:text-base" data-reveal="up" style="--reveal-delay: 150ms">
                    <p>{{ $settings?->t('about_body_1') ?: __('site.about.body1') }}</p>
                    <p>{{ $settings?->t('about_body_2') ?: __('site.about.body2') }}</p>
                </div>

                <a href="{{ section_anchor('contact') }}" class="btn-secondary mt-7" data-reveal="up" style="--reveal-delay: 180ms">
                    {{ __('site.services.cta') }}
                </a>
            </div>

            <div class="lg:self-center" data-reveal="right">
                <p class="eyebrow" data-reveal="up">
                    <x-icon-tile name="services" size="sm" />
                    {{ __('site.about.pillars_heading') }}
                </p>

                <div class="about-pillars mt-5 divide-y divide-ink/10 border-y border-ink/10">
                    @foreach ($pillarItems as $index => $pillar)
                        <article class="pillar-item py-5 first:pt-0 last:pb-0" data-reveal="up" style="--reveal-delay: {{ $index * 90 }}ms">
                            <div class="flex items-start gap-4">
                                <x-icon-tile :name="$pillar['icon']" size="lg" />
                                <div class="min-w-0">
                                    <div class="flex items-center gap-3">
                                        <span class="font-display text-xs font-semibold tracking-[0.16em] text-primary">0{{ $index + 1 }}</span>
                                        <h3 class="pillar-title text-balance font-display text-xl font-semibold text-ink">{{ $pillar['title'] }}</h3>
                                    </div>
                                    <p class="pillar-lead mt-1 text-pretty text-sm font-medium text-primary">{{ $pillar['lead'] }}</p>
                                    <p class="pillar-body mt-2 max-w-[65ch] text-pretty text-sm leading-relaxed text-slate">{{ $pillar['body'] }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
