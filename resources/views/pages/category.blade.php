@extends('layouts.app')

@push('head')
    <x-seo
        :title="$seoTitle"
        :description="$description"
        :canonical="category_url($category)"
        robots="noindex,follow"
        :alternates="category_alternates($category)"
        :schema="$schema"
    />
@endpush

@section('content')
    <x-page-header
        :eyebrow="__('site.insights.card_category')"
        :title="$category->t('name')"
        :intro="$description"
        icon="notes"
    />

    <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
        <x-tech-lines variant="category-list" />

        <div class="site-shell" data-slide-content>
            <a href="{{ lroute('insights') }}" class="mb-8 inline-flex min-h-11 items-center gap-2 text-xs font-semibold text-primary underline-offset-4 hover:underline">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                {{ __('site.insights.eyebrow') }}
            </a>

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
@endsection
