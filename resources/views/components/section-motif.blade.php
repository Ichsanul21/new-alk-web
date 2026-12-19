@props([
    'name',
    'position' => 'right',
    'size' => 'lg',
    'tone' => 'primary',
    'opacity' => '02',
    'hideOnMobile' => true,
])

@php
    $positionClass = match ($position) {
        'left' => '-left-32 bottom-10',
        'top-right' => '-right-24 -top-24',
        'bottom-left' => '-bottom-24 -left-20',
        'bottom-right' => '-bottom-24 -right-16',
        'center' => 'left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2',
        default => '-right-32 top-16',
    };

    $sizeClass = match ($size) {
        'md' => 'h-[360px] w-[360px]',
        'xl' => 'h-[680px] w-[680px]',
        default => 'h-[520px] w-[520px]',
    };

    $toneClass = $tone === 'white' ? 'text-white' : 'text-primary';

    $opacityClass = match ($opacity) {
        '02' => 'opacity-[0.02]',
        '03' => 'opacity-[0.03]',
        '04' => 'opacity-[0.04]',
        '05' => 'opacity-[0.05]',
        '06' => 'opacity-[0.06]',
        '10' => 'opacity-10',
        '12' => 'opacity-[0.12]',
        default => 'opacity-[0.02]',
    };
@endphp

<div class="{{ $hideOnMobile ? 'hidden lg:block' : '' }} pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute {{ $positionClass }} {{ $sizeClass }} {{ $toneClass }} {{ $opacityClass }}">
        <x-icon :name="$name" size="watermark" />
    </div>
</div>
