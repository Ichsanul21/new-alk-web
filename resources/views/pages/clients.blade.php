@extends('layouts.app')

@push('head')
    <x-seo
        :title="__('site.meta.clients_title')"
        :description="__('site.meta.clients_description')"
        :canonical="lroute('clients')"
        :alternates="locale_alternates('clients')"
        :schema="$schema"
    />
@endpush

@section('content')
    <x-page-header
        :eyebrow="__('site.clients.eyebrow')"
        :title="__('site.clients.page_heading')"
        :intro="__('site.clients.page_intro')"
        icon="trust"
    />

    <div class="sheet-surface pb-20 pt-16 sm:pb-28" data-section-slide data-tech-section data-sheet>
        <x-tech-lines variant="clients-list" />

        <div class="site-shell" data-slide-content>
            <div class="relative z-10 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" data-reveal="up" style="--reveal-delay: 80ms">
            @foreach ($clients as $client)
                <div class="flex h-28 items-center justify-center rounded-xl border border-ink/10 bg-white px-4">
                    <img
                        src="{{ media_url($client->logo_path) }}"
                        alt="{{ $client->logo_alt ?: $client->name }}"
                        class="client-logo max-h-12"
                        loading="lazy"
                        width="140"
                        height="48"
                    >
                </div>
            @endforeach
            </div>
        </div>
    </div>
@endsection
