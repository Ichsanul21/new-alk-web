@props(['client', 'variant' => 'marquee', 'clone' => false])

@php
    $logoImage = image_asset($client->logo_path);
    $isMarquee = $variant === 'marquee';
    $isAdmin = $variant === 'admin';
    $isDecorative = $clone || $isAdmin;
    $alt = $clone ? '' : ($client->logo_alt ?: $client->name);
    $imageClass = match (true) {
        $isAdmin => 'h-6 w-auto max-w-[80px] object-contain',
        $isMarquee => 'client-logo h-10 w-[150px] max-w-none object-contain sm:h-12 sm:w-[190px]',
        default => 'client-logo max-h-12',
    };
    $monogramClass = match (true) {
        $isAdmin => 'h-7 min-w-7 rounded-md px-2 text-[10px]',
        $isMarquee => 'h-10 min-w-10 px-3 text-xs sm:h-12 sm:min-w-12 sm:text-sm',
        default => 'h-12 min-w-12 px-3 text-sm',
    };
@endphp

@if ($logoImage['exists'])
    <picture>
        @if ($logoImage['webp'])
            <source srcset="{{ $logoImage['webp'] }}" type="image/webp">
        @endif
        <img
            src="{{ $logoImage['src'] }}"
            alt="{{ $alt }}"
            class="{{ $imageClass }}"
            @if ($logoImage['width'])
                width="{{ $logoImage['width'] }}"
                height="{{ $logoImage['height'] }}"
            @endif
            @if (! $isAdmin)
                loading="lazy"
                decoding="async"
            @endif
            @if ($isMarquee && ! $clone && ! $isAdmin)
                fetchpriority="low"
            @endif
        >
    </picture>
@else
    <span
        class="client-monogram {{ $monogramClass }}"
        @if ($isDecorative)
            aria-hidden="true"
        @else
            role="img" aria-label="{{ $client->name }}"
        @endif
    >{{ client_initials($client->name) }}</span>
@endif
