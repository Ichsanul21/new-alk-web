@extends('layouts.app')

@php
    $seoTitle = $project->t('meta_title') ?: $project->t('title').' | Alenkosa';
    $seoImage = $project->og_image ? media_url($project->og_image) : ($project->cover_path ? media_url($project->cover_path) : asset('images/brand/alenkosa-mark.png'));
@endphp

@push('head')
    <x-seo
        :title="$seoTitle"
        :description="$description ?: ''"
        :canonical="$canonical"
        :image="$seoImage"
        :robots="$robots"
        :alternates="$alternates"
        type="article"
        :schema="$schema"
    />
@endpush

@section('content')
    @if ($preview)
        <div class="bg-primary px-4 py-2 text-center text-xs font-semibold text-white">
            Pratinjau draf. Halaman ini tidak diindeks dan tautannya berlaku sementara.
        </div>
    @endif

    <article>
        <div class="site-shell relative pt-10 pb-16 sm:pt-14 sm:pb-20" data-section-slide data-tech-section data-sheet data-sheet-first>
            <x-tech-lines variant="project" />
            <x-section-motif :name="$project->icon ?: 'work'" position="right" size="md" opacity="02" />

            <div class="relative z-10 mx-auto max-w-[880px]" data-slide-content>
                <a href="{{ lroute('work') }}" class="inline-flex min-h-11 items-center gap-2 text-xs font-semibold text-primary underline-offset-4 hover:underline" data-reveal="up">
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    {{ __('site.work.eyebrow') }}
                </a>

                <p class="eyebrow mt-8" data-reveal="up">
                    <x-icon-tile :name="$project->icon ?: 'work'" size="sm" />
                    {{ $project->client?->name ?: __('site.case_study.eyebrow') }}
                </p>

                <h1 class="mt-4 font-display text-4xl font-bold leading-[1.05] tracking-[-0.04em] text-ink sm:text-5xl lg:text-6xl" data-reveal="up" style="--reveal-delay: 60ms" data-split>
                    {{ $project->t('title') }}
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate sm:text-lg" data-reveal="up" style="--reveal-delay: 120ms">
                    {{ $project->t('summary') }}
                </p>

                @if ($project->project_url || $project->project_url_secondary)
                    <div class="mt-6 flex flex-wrap gap-3" data-reveal="up" style="--reveal-delay: 140ms">
                        @if ($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn-primary">{{ __('site.case_study.visit') }}</a>
                        @endif
                        @if ($project->project_url_secondary)
                            <a href="{{ $project->project_url_secondary }}" target="_blank" rel="noopener" class="btn-secondary">{{ __('site.case_study.visit_secondary') }}</a>
                        @endif
                    </div>
                @endif

                <dl class="mt-8 grid gap-4 border-y border-ink/10 py-5 sm:grid-cols-3" data-reveal="up" style="--reveal-delay: 160ms">
                    @if ($project->client)
                        <div>
                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate">{{ __('site.case_study.client') }}</dt>
                            <dd class="mt-1 text-sm font-semibold text-ink">{{ $project->client->name }}</dd>
                        </div>
                    @endif
                    @if ($project->completed_at)
                        <div>
                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate">{{ __('site.case_study.year') }}</dt>
                            <dd class="mt-1 text-sm font-semibold text-ink">{{ $project->completed_at->format('Y') }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate">{{ __('site.case_study.scope') }}</dt>
                        <dd class="mt-1 text-sm font-semibold text-ink">{{ $project->t('title') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        @if ($project->cover_path)
            <div class="site-shell mt-10 pb-16" data-reveal="scale">
                <div class="mx-auto max-w-[1080px] overflow-hidden rounded-2xl border border-ink/10 bg-white">
                    <img src="{{ media_url($project->cover_path) }}" srcset="{{ image_srcset($project->cover_path) }}" sizes="(min-width: 1024px) 1080px, 100vw" alt="{{ $project->cover_alt ?: $project->t('title') }}" class="w-full object-cover">
                </div>
            </div>
        @endif

        @if ($bodyHtml)
            <div class="sheet-surface py-14 sm:py-20" data-section-slide data-sheet>
                <div class="site-shell" data-slide-content>
                    <div class="article-body mx-auto max-w-[760px]" data-reveal="up">
                        {!! $bodyHtml !!}
                    </div>
                </div>
            </div>
        @endif

        @if ($project->images->isNotEmpty())
            <div class="sheet-surface pb-16 pt-16" data-section-slide data-sheet>
                <div class="site-shell" data-slide-content>
                    <div class="mx-auto grid max-w-[1080px] gap-4 sm:grid-cols-2">
                        @foreach ($project->images as $image)
                            <figure class="overflow-hidden rounded-2xl border border-ink/10 bg-white">
                                <img src="{{ media_url($image->path) }}" srcset="{{ image_srcset($image->path) }}" sizes="(min-width: 640px) 50vw, 100vw" alt="{{ $image->t('alt') ?: $project->t('title') }}" class="w-full object-cover" loading="lazy">
                                @if ($image->t('caption'))
                                    <figcaption class="border-t border-ink/10 px-4 py-3 text-xs text-slate">{{ $image->t('caption') }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
            <x-tech-lines variant="project-cta" :density="6" />

            <div class="site-shell" data-slide-content>
                <div class="relative z-10 mx-auto flex max-w-[1080px] flex-wrap items-center justify-between gap-4 rounded-2xl bg-primary-soft px-6 py-8 sm:px-10">
                    <div>
                        <h2 class="font-display text-2xl font-semibold text-ink">{{ __('site.case_study.cta_heading') }}</h2>
                        <p class="mt-2 text-sm text-slate">{{ __('site.case_study.intro') }}</p>
                    </div>
                    <a href="{{ section_link('contact') }}" class="btn-primary">{{ __('site.case_study.cta_button') }}</a>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
                <x-tech-lines variant="project-related" :density="6" />

                <div class="site-shell" data-slide-content>
                    <div class="relative z-10 mx-auto max-w-[1080px]">
                        <h2 class="font-display text-2xl font-semibold text-ink">{{ __('site.work.cta') }}</h2>
                        <div class="mt-6 grid gap-5 md:grid-cols-3">
                            @foreach ($related as $index => $item)
                                <x-project-card :project="$item" :index="$index" />
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </article>
@endsection
