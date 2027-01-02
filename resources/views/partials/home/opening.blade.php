@php
    $heroTags = $settings?->heroTags() ?: __('site.hero.tags');
@endphp

<section class="hero-wash relative overflow-hidden fit-hero" data-section-slide data-tech-section data-sheet data-sheet-first data-fit-screen>
    <x-tech-lines variant="hero" />

    <x-section-arc position="right" size="xl" opacity="08" :hide-on-mobile="false" />

    <div class="site-shell relative pt-4 pb-16 sm:pt-5 sm:pb-20 lg:pt-6 lg:pb-24" data-slide-content>
        <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10">
            <div>
                <p class="eyebrow" data-reveal="up">
                    <x-icon-tile name="system" size="sm" />
                    {{ $settings?->t('hero_eyebrow') ?: __('site.hero.eyebrow') }}
                </p>

                <h1
                    class="mt-4 max-w-4xl font-display text-[42px] font-bold leading-[1.02] tracking-[-0.045em] text-ink sm:text-6xl lg:text-[82px]"
                    data-reveal="up"
                    style="--reveal-delay: 70ms"
                >
                    <span class="block">{{ $settings?->t('hero_title_top') ?: __('site.hero.title_top') }}</span>
                    <span class="block"><span class="text-primary">{{ $settings?->t('hero_title_highlight') ?: __('site.hero.title_highlight') }}</span></span>
                    <span class="block">{{ $settings?->t('hero_title_bottom') ?: __('site.hero.title_bottom') }}</span>
                </h1>

                <p class="mt-5 max-w-xl text-pretty text-base leading-relaxed text-slate sm:text-lg" data-reveal="up" style="--reveal-delay: 140ms">
                    {{ $settings?->t('hero_subhead') ?: __('site.hero.subhead') }}
                </p>

                <div class="mt-7 flex flex-wrap gap-3" data-reveal="up" style="--reveal-delay: 210ms">
                    <a href="{{ section_anchor('contact') }}" class="btn-primary">{{ $settings?->t('hero_primary_cta') ?: __('site.hero.primary') }}</a>
                    <a href="{{ section_anchor('work') }}" class="btn-secondary">{{ $settings?->t('hero_secondary_cta') ?: __('site.hero.secondary') }}</a>
                </div>

                <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-xs font-medium text-slate sm:text-sm xl:flex-nowrap xl:gap-x-5 xl:text-[13px]" data-reveal="up" style="--reveal-delay: 280ms">
                    @foreach ($heroTags as $tag)
                        <li class="flex items-center gap-2 xl:whitespace-nowrap">
                            <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                            {{ $tag }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="relative" data-reveal="scale" style="--reveal-delay: 180ms">
                <x-signal-field />
            </div>
        </div>
    </div>
</section>
