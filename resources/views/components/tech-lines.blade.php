@props([
    'variant' => 'default',
    'tone' => 'primary',
    'density' => 10,
])

@php
    $paths = [
        'M-60 120C140 60 300 220 520 150S880 40 1260 120',
        'M-60 240C120 180 300 340 540 260S900 150 1260 230',
        'M-60 360C160 300 340 460 560 380S920 270 1260 350',
        'M-60 480C180 420 360 580 580 500S940 390 1260 470',
        'M-60 600C160 540 380 700 600 620S960 510 1260 590',
        'M-60 720C200 660 400 820 620 740S980 630 1260 710',
        'M120 -60C60 140 220 300 160 500S120 740 220 860',
        'M360 -60C300 160 460 320 400 520S360 760 460 860',
        'M600 -60C540 180 700 340 640 540S600 780 700 860',
        'M840 -60C780 160 940 320 880 520S840 760 940 860',
    ];

    $paths = array_slice($paths, 0, max(1, min(10, (int) $density)));

    $transform = match (true) {
        str_contains($variant, 'about') => 'scale(-1, 1)',
        str_contains($variant, 'services') => 'rotate(180 600 400)',
        str_contains($variant, 'work') => 'scale(-1, 1) rotate(180 600 400)',
        str_contains($variant, 'process') => 'scale(-1, 1)',
        str_contains($variant, 'notes') => 'rotate(180 600 400)',
        str_contains($variant, 'contact') => 'scale(-1, 1)',
        default => '',
    };
@endphp

<div
    class="tech-lines {{ $tone === 'white' ? 'tech-lines--white' : '' }}"
    aria-hidden="true"
    data-tech-lines
>
    <svg class="tech-lines-svg" viewBox="0 0 1200 800" preserveAspectRatio="xMidYMid slice" fill="none">
        <g transform="{{ $transform }}">
            <g class="tech-paths">
                @foreach ($paths as $index => $path)
                    <path
                        d="{{ $path }}"
                        pathLength="1"
                        class="tech-line"
                        data-tech-line="{{ $index }}"
                        style="--line-index: {{ $index }}"
                    />
                @endforeach
            </g>

            <g class="tech-pulses">
                @foreach ([0, 3, 6] as $pulse)
                    @if (isset($paths[$pulse]))
                        <path d="{{ $paths[$pulse] }}" pathLength="1" class="tech-pulse" />
                    @endif
                @endforeach
            </g>

            <g class="tech-nodes">
                <circle cx="520" cy="150" r="4" class="tech-node" />
                <circle cx="540" cy="260" r="3" class="tech-node" />
                <circle cx="560" cy="380" r="4" class="tech-node" />
                <circle cx="580" cy="500" r="3" class="tech-node" />
            </g>
        </g>
    </svg>
</div>
