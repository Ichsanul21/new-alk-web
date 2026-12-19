@extends('layouts.app')

@push('head')
    <x-seo
        :title="__('site.meta.work_title')"
        :description="__('site.meta.work_description')"
        :canonical="lroute('work')"
        :alternates="locale_alternates('work')"
        :schema="$schema"
    />
@endpush

@section('content')
    <x-page-header
        :eyebrow="__('site.work.eyebrow')"
        :title="__('site.work.heading')"
        :intro="__('site.work.page_intro')"
        icon="work"
    />

    <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
        <x-tech-lines variant="work-list" />

        <div class="site-shell" data-slide-content>
            @if ($projects->isNotEmpty())
                <div class="grid gap-5 md:grid-cols-3" data-reveal="up" style="--reveal-delay: 80ms">
                    @foreach ($projects as $index => $project)
                        <x-project-card :project="$project" :index="$index" />
                    @endforeach
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-3" data-reveal="up" style="--reveal-delay: 80ms">
                    @foreach (__('placeholders.projects') as $index => $project)
                        <x-project-card :project="$project" :index="$index" />
                    @endforeach
                </div>
                <p class="mt-6 text-sm text-slate">{{ __('site.work.page_empty') }}</p>
            @endif

            <div class="mt-8 flex justify-end" data-reveal="up" style="--reveal-delay: 120ms">
                <a href="{{ section_link('contact') }}" class="btn-primary">{{ __('site.hero.primary') }}</a>
            </div>
        </div>
    </div>
@endsection
