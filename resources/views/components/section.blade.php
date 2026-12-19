@props([
    'id',
    'tone' => 'paper',
    'eyebrow',
    'title',
    'intro' => null,
    'icon' => null,
    'motif' => null,
    'motifPosition' => 'right',
    'motifSize' => 'lg',
    'arc' => false,
    'arcPosition' => 'right',
    'signalLine' => false,
    'fit' => false,
])

<section id="{{ $id }}" {{ $attributes->merge(['class' => 'section section-'.$tone]) }} data-section-slide data-tech-section data-sheet @if ($fit) data-fit-screen @endif>
    <x-tech-lines :variant="$id" />

    @if ($motif)
        <x-section-motif :name="$motif" :position="$motifPosition" :size="$motifSize" />
    @endif

    @if ($arc)
        <x-section-arc :position="$arcPosition" />
    @endif

    @if ($signalLine)
        <x-signal-line />
    @endif

    <div class="site-shell section-pad" data-slide-content>
        <div class="section-head" data-reveal="up">
            <div>
                <p class="eyebrow">
                    @if ($icon)
                        <x-icon-tile :name="$icon" size="sm" />
                    @endif
                    {{ $eyebrow }}
                </p>
                <h2 class="section-title" data-split>{{ $title }}</h2>
            </div>
            @if ($intro)
                <p class="section-intro">{{ $intro }}</p>
            @endif
        </div>

        {{ $slot }}
    </div>
</section>
