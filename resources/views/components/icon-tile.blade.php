@props([
    'name',
    'size' => 'md',
    'tone' => 'light',
])

@php
    $tileClass = match ($size) {
        'sm' => 'h-7 w-7 rounded-[5px]',
        'lg' => 'h-10 w-10 rounded-[8px]',
        default => 'h-8 w-8 rounded-[6px]',
    };

    $iconSize = match ($size) {
        'sm' => 'sm',
        'lg' => 'lg',
        default => 'md',
    };

    $toneClass = match ($tone) {
        'dark' => 'bg-white/15 text-white',
        'soft' => 'bg-white text-primary',
        default => 'bg-primary/10 text-primary',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center justify-center '.$tileClass.' '.$toneClass]) }}>
    <x-icon :name="$name" :size="$iconSize" />
</span>
