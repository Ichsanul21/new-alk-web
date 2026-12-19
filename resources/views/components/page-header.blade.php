@props(['eyebrow', 'title', 'intro', 'icon' => null, 'motif' => null])

@php
    $motifName = $motif ?? $icon;
@endphp

<div class="relative overflow-hidden" data-section-slide data-tech-section data-sheet data-sheet-first>
    <x-tech-lines :variant="$motifName ?: 'page'" />

    @if ($motifName)
        <x-section-motif :name="$motifName" position="right" size="md" opacity="02" />
    @endif

    <div class="site-shell pt-10 pb-16 sm:pt-14 sm:pb-20" data-slide-content>
        <div class="mx-auto max-w-[1120px]" data-reveal="up">
            <p class="eyebrow">
                @if ($icon)
                    <x-icon-tile :name="$icon" size="sm" />
                @endif
                {{ $eyebrow }}
            </p>
            <h1 class="mt-4 max-w-4xl font-display text-4xl font-bold leading-[1.05] tracking-[-0.04em] text-ink sm:text-5xl lg:text-6xl" data-split>
                {{ $title }}
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate sm:text-lg">
                {{ $intro }}
            </p>
        </div>
    </div>
</div>
