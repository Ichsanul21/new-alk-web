@extends('layouts.app')

@push('head')
    <x-seo
        :title="__('site.not_found.title').' | Alenkosa'"
        :description="__('site.not_found.body')"
        robots="noindex,follow"
    />
@endpush

@section('content')
    <div class="site-shell py-20 text-center sm:py-28" data-section-slide data-tech-section data-sheet data-sheet-first>
        <x-tech-lines variant="error" />
        <div class="relative z-10 mx-auto max-w-xl" data-reveal="up" data-slide-content>
            <span class="font-display text-xs font-semibold tracking-[0.18em] text-primary">404</span>
            <h1 class="mt-4 font-display text-4xl font-bold tracking-[-0.04em] text-ink sm:text-5xl">
                {{ __('site.not_found.title') }}
            </h1>
            <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed text-slate sm:text-base">
                {{ __('site.not_found.body') }}
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ lroute('home') }}" class="btn-primary">{{ __('site.not_found.home') }}</a>
                <a href="{{ lroute('work') }}" class="btn-secondary">{{ __('site.not_found.work') }}</a>
            </div>
        </div>
    </div>
@endsection
