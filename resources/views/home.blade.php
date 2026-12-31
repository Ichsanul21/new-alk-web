@extends('layouts.app')

@section('livewire-assets', true)

@push('head')
    <x-seo
        :title="$settings?->t('meta_title') ?: __('site.meta.home_title')"
        :description="$settings?->t('meta_description') ?: __('site.meta.home_description')"
        :canonical="lroute('home')"
        :image="$settings?->og_image ? media_url($settings->og_image) : asset('images/brand/alenkosa-mark.png')"
        :alternates="locale_alternates('home')"
        :schema="$schema"
    />
@endpush

@section('content')
    @include('partials.home.opening')
    @include('partials.home.clients', ['clients' => $clients])
    @include('partials.home.about')
    @include('partials.home.direction')
    @include('partials.home.services')
    @include('partials.home.work')
    @include('partials.home.process')
    @include('partials.home.notes')
    @include('partials.home.contact')
@endsection
