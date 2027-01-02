@extends('layouts.app')

@php
    $seoTitle = $article->t('meta_title') ?: $article->t('title').' | Alenkosa';
    $seoImage = $article->og_image ? media_url($article->og_image) : ($article->cover_path ? media_url($article->cover_path) : asset('images/brand/alenkosa-mark.png'));

    $words = str_word_count(strip_tags((string) $article->t('body')));
    $minutes = max(1, (int) ceil($words / 200));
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
            <x-tech-lines variant="article" />
            <x-section-motif :name="$article->icon ?: 'notes'" position="right" size="md" opacity="02" />

            <div class="relative z-10 mx-auto max-w-[880px]" data-slide-content>
                <a href="{{ lroute('insights') }}" class="inline-flex min-h-11 items-center gap-2 text-xs font-semibold text-primary underline-offset-4 hover:underline" data-reveal="up">
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    {{ __('site.insights.eyebrow') }}
                </a>

                <p class="eyebrow mt-8" data-reveal="up">
                    <x-icon-tile :name="$article->icon ?: 'notes'" size="sm" />
                    @if ($article->category)
                        <a href="{{ category_url($article->category) }}" class="underline-offset-4 hover:underline">{{ $article->category->t('name') }}</a>
                    @else
                        {{ __('site.insights.eyebrow') }}
                    @endif
                </p>

                <h1 class="mt-4 font-display text-4xl font-bold leading-[1.05] tracking-[-0.04em] text-ink sm:text-5xl lg:text-6xl" data-reveal="up" style="--reveal-delay: 60ms" data-split>
                    {{ $article->t('title') }}
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate sm:text-lg" data-reveal="up" style="--reveal-delay: 120ms">
                    {{ $article->t('excerpt') }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-x-4 gap-y-2 border-y border-ink/10 py-4 text-xs text-slate" data-reveal="up" style="--reveal-delay: 160ms">
                    <span>{{ $article->published_at?->translatedFormat('d F Y') }}</span>
                    <span class="h-1 w-1 rounded-full bg-slate/40" aria-hidden="true"></span>
                    <span>{{ __('site.insights.card_read_time', ['minutes' => $minutes]) }}</span>
                    @if ($article->author)
                        <span class="h-1 w-1 rounded-full bg-slate/40" aria-hidden="true"></span>
                        @if ($article->author->slug)
                            <a href="{{ author_url($article->author) }}" class="font-semibold text-primary underline-offset-4 hover:underline">{{ $article->author->name }}</a>
                        @else
                            <span>{{ $article->author->name }}</span>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        @if ($article->cover_path)
            <div class="site-shell mt-10 pb-16" data-reveal="scale">
                <div class="mx-auto max-w-[1080px] overflow-hidden rounded-2xl border border-ink/10 bg-white">
                    <img src="{{ media_url($article->cover_path) }}" srcset="{{ image_srcset($article->cover_path) }}" sizes="(min-width: 1024px) 1080px, 100vw" alt="{{ $article->cover_alt ?: $article->t('title') }}" class="w-full object-cover">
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

        <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
            <x-tech-lines variant="article-cta" :density="6" />

            <div class="site-shell" data-slide-content>
                <div class="relative z-10 mx-auto flex max-w-[1080px] flex-wrap items-center justify-between gap-4 rounded-2xl bg-primary-soft px-6 py-8 sm:px-10">
                    <p class="max-w-lg text-sm leading-relaxed text-slate">{{ __('site.contact.intro') }}</p>
                    <a href="{{ section_link('contact') }}" class="btn-primary">{{ __('site.nav.cta') }}</a>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
                <x-tech-lines variant="article-related" :density="6" />

                <div class="site-shell" data-slide-content>
                    <div class="relative z-10 mx-auto max-w-[1080px]">
                        <h2 class="font-display text-2xl font-semibold text-ink">{{ __('site.insights.cta') }}</h2>
                        <div class="mt-6 grid gap-5 md:grid-cols-3">
                            @foreach ($related as $index => $item)
                                <x-article-card :article="$item" :index="$index" />
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </article>
@endsection
