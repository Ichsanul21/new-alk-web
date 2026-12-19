@extends('layouts.app')

@push('head')
    <x-seo
        :title="__('site.meta.privacy_title')"
        :description="__('site.meta.privacy_description')"
        :canonical="lroute('privacy')"
        :alternates="locale_alternates('privacy')"
        :schema="$schema"
    />
@endpush

@section('content')
    <x-page-header
        :eyebrow="__('site.footer.legal_heading')"
        :title="__('site.privacy_page.title')"
        :intro="__('site.privacy_page.intro')"
        icon="security"
    />

    <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
        <x-tech-lines variant="privacy" />

        <div class="site-shell" data-slide-content>
            <div class="relative z-10 max-w-3xl space-y-8" data-reveal="up" style="--reveal-delay: 80ms">
            @foreach (__('site.privacy_page.sections') as $section)
                <section>
                    <h2 class="font-display text-xl font-semibold text-ink">{{ $section['heading'] }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate sm:text-base">{{ $section['body'] }}</p>
                </section>
            @endforeach
            </div>
        </div>
    </div>
@endsection
