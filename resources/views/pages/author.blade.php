@extends('layouts.app')

@push('head')
    <x-seo
        :title="$seoTitle"
        :description="$description"
        :canonical="author_url($author)"
        :alternates="author_alternates($author)"
        :schema="$schema"
    />
@endpush

@section('content')
    <div class="relative overflow-hidden" data-section-slide data-tech-section data-sheet data-sheet-first>
        <x-tech-lines variant="author" />
        <x-section-motif name="about" position="right" size="md" opacity="02" />

        <div class="site-shell pt-10 pb-16 sm:pt-14 sm:pb-20" data-slide-content>
            <div class="mx-auto max-w-[1120px]" data-reveal="up">
                <p class="eyebrow">
                    <x-icon-tile name="about" size="sm" />
                    {{ __('site.insights.eyebrow') }}
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-6">
                    @if ($author->avatar_path)
                        <img src="{{ media_url($author->avatar_path) }}" srcset="{{ image_srcset($author->avatar_path) }}" alt="{{ $author->name }}" class="h-24 w-24 rounded-full border border-ink/10 object-cover">
                    @else
                        <div class="flex h-24 w-24 items-center justify-center rounded-full bg-primary-soft font-display text-3xl font-semibold text-primary">
                            {{ str($author->name)->substr(0, 1)->upper() }}
                        </div>
                    @endif

                    <div>
                        <h1 class="font-display text-4xl font-bold leading-[1.05] tracking-[-0.04em] text-ink sm:text-5xl" data-split>{{ $author->name }}</h1>
                        @if ($author->job_title)
                            <p class="mt-2 text-sm font-semibold text-primary">{{ $author->job_title }}</p>
                        @endif
                    </div>
                </div>

                @if ($author->t('bio'))
                    <p class="mt-6 max-w-2xl text-base leading-relaxed text-slate sm:text-lg">{{ $author->t('bio') }}</p>
                @endif

                @if ($author->linkedin_url)
                    <a href="{{ $author->linkedin_url }}" target="_blank" rel="noopener" class="mt-4 inline-flex min-h-11 items-center text-xs font-semibold text-primary underline-offset-4 hover:underline">LinkedIn</a>
                @endif
            </div>
        </div>
    </div>

    <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
        <x-tech-lines variant="author-list" />

        <div class="site-shell" data-slide-content>
            <div class="relative z-10 mx-auto max-w-[1120px]">
            @if ($articles->isNotEmpty())
                <div class="grid gap-5 md:grid-cols-3" data-reveal="up" style="--reveal-delay: 80ms">
                    @foreach ($articles as $index => $article)
                        <x-article-card :article="$article" :index="$index" />
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate">{{ __('site.insights.page_empty') }}</p>
            @endif
            </div>
        </div>
    </div>
@endsection
