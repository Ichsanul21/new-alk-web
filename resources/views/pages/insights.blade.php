@extends('layouts.app')

@push('head')
    <x-seo
        :title="__('site.meta.insights_title')"
        :description="__('site.meta.insights_description')"
        :canonical="lroute('insights')"
        :alternates="locale_alternates('insights')"
        :schema="$schema"
    />
@endpush

@section('content')
    <x-page-header
        :eyebrow="__('site.insights.eyebrow')"
        :title="__('site.insights.heading')"
        :intro="__('site.insights.page_intro')"
        icon="notes"
    />

    <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
        <x-tech-lines variant="insights-list" />

        <div class="site-shell" data-slide-content>
            @if ($articles->isNotEmpty())
                <div class="grid gap-5 md:grid-cols-3" data-reveal="up" style="--reveal-delay: 80ms">
                    @foreach ($articles as $index => $article)
                        <x-article-card :article="$article" :index="$index" />
                    @endforeach
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-3" data-reveal="up" style="--reveal-delay: 80ms">
                    @foreach (__('placeholders.articles') as $index => $article)
                        <x-article-card :article="$article" :index="$index" />
                    @endforeach
                </div>
                <p class="mt-6 text-sm text-slate">{{ __('site.insights.page_empty') }}</p>
            @endif
        </div>
    </div>
@endsection
