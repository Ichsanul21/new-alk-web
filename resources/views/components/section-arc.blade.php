@props([
    'position' => 'right',
    'size' => 'lg',
    'tone' => 'primary',
    'opacity' => '10',
    'hideOnMobile' => true,
])

@php
    $positionClass = match ($position) {
        'left' => '-left-44 bottom-0',
        'center' => 'left-1/2 top-0 -translate-x-1/2',
        'bottom-right' => '-right-24 bottom-0',
        default => '-right-40 -top-24',
    };

    $sizeClass = match ($size) {
        'md' => 'h-[520px] w-[520px]',
        'xl' => 'h-[760px] w-[760px]',
        default => 'h-[640px] w-[640px]',
    };

    $toneClass = $tone === 'white' ? 'text-white' : 'text-primary';

    $opacityClass = match ($opacity) {
        '08' => 'opacity-[0.08]',
        '12' => 'opacity-[0.12]',
        default => 'opacity-10',
    };
@endphp

<div class="{{ $hideOnMobile ? 'hidden lg:block' : '' }} pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <svg class="absolute {{ $positionClass }} {{ $sizeClass }} {{ $toneClass }} {{ $opacityClass }}" viewBox="0 0 600 600" fill="none">
        <path d="M40 380C80 190 250 60 470 90" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" />
        <path d="M70 430C110 270 250 150 500 160" stroke="currentColor" stroke-width="1" stroke-linecap="round" />
        <path d="M100 480C150 350 260 240 520 230" stroke="currentColor" stroke-width="0.8" stroke-linecap="round" />
        <circle cx="470" cy="90" r="6" fill="currentColor" />
        <circle cx="500" cy="160" r="4" fill="currentColor" />
        <circle cx="520" cy="230" r="3" fill="currentColor" />
        <circle cx="180" cy="300" r="4" fill="currentColor" opacity="0.7" />
    </svg>
</div>
