@props([
    'name',
    'size' => 'md',
])

@php
    $sizeClass = match ($size) {
        'sm' => 'h-3.5 w-3.5',
        'lg' => 'h-5 w-5',
        'xl' => 'h-12 w-12',
        '2xl' => 'h-20 w-20',
        'watermark' => 'h-full w-full',
        default => 'h-4 w-4',
    };
@endphp

<svg
    {{ $attributes->merge(['class' => $sizeClass]) }}
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.6"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    focusable="false"
>
    @switch($name)
        @case('system')
            <circle cx="12" cy="12" r="2.2" />
            <circle cx="5" cy="6" r="1.5" />
            <circle cx="19" cy="6" r="1.5" />
            <circle cx="12" cy="21" r="1.5" />
            <path d="M10.5 10.5L6.2 7.2M13.5 10.5l4.3-3.3M12 14.2v5.1" />
            @break

        @case('trust')
            <circle cx="9" cy="12" r="4.3" />
            <circle cx="15" cy="12" r="4.3" />
            <path d="M9.5 16.4h5" />
            @break

        @case('about')
            <circle cx="12" cy="12" r="8" />
            <path d="M14.8 9.2l-1.8 4.8-4.8 1.8 1.8-4.8 4.8-1.8z" />
            @break

        @case('services')
            <path d="M12 3l8 4.5-8 4.5-8-4.5L12 3z" />
            <path d="M4 12l8 4.5 8-4.5" />
            <path d="M4 16.5L12 21l8-4.5" />
            @break

        @case('work')
            <path d="M3 7.5A1.5 1.5 0 014.5 6h4l2 2.5h6.5A1.5 1.5 0 0118.5 10v6.5A1.5 1.5 0 0117 18H4.5A1.5 1.5 0 013 16.5v-9z" />
            @break

        @case('case-study')
            <path d="M5 5h14v14H5z" />
            <path d="M8 15l3-4 2 2 3-4" />
            <path d="M8 8h3" />
            <circle cx="8" cy="15" r="1" />
            <circle cx="16" cy="9" r="1" />
            @break

        @case('process')
            <circle cx="5" cy="6" r="2" />
            <circle cx="19" cy="6" r="2" />
            <circle cx="12" cy="18" r="2" />
            <path d="M7 6h10M6.5 8l4 8M17.5 8l-4 8" />
            @break

        @case('notes')
            <path d="M6 3.5h8l4 4V20.5H6z" />
            <path d="M14 3.5v4h4M9 12h6M9 15.5h6" />
            @break

        @case('contact')
            <path d="M4 5.5h16v10H9l-5 4v-14z" />
            <path d="M8 9h8M8 12h5" />
            @break

        @case('software')
            <path d="M8.5 8L4.5 12l4 4M15.5 8l4 4-4 4M13.5 5l-3 14" />
            @break

        @case('iot')
            <circle cx="12" cy="12" r="2" />
            <path d="M8.8 8.8a4.5 4.5 0 000 6.4M15.2 8.8a4.5 4.5 0 010 6.4" />
            <path d="M6.2 6.2a8 8 0 000 11.6M17.8 6.2a8 8 0 010 11.6" />
            @break

        @case('media')
            <rect x="4" y="5" width="16" height="14" rx="2" />
            <path d="M10 9l5 3-5 3V9z" />
            @break

        @case('social')
            <circle cx="6" cy="12" r="2" />
            <circle cx="18" cy="6" r="2" />
            <circle cx="18" cy="18" r="2" />
            <path d="M8 11l8-4M8 13l8 4" />
            @break

        @case('ai')
            <rect x="7" y="7" width="10" height="10" rx="1.5" />
            <path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4" />
            @break

        @case('data')
            <path d="M4 20V4M4 20h16" />
            <path d="M7 16v-4M11 16V8M15 16v-6M19 16v-3" />
            @break

        @case('architecture')
            <rect x="4" y="4" width="7" height="7" rx="1" />
            <rect x="13" y="4" width="7" height="7" rx="1" />
            <rect x="4" y="13" width="7" height="7" rx="1" />
            <rect x="13" y="13" width="7" height="7" rx="1" />
            @break

        @case('security')
            <path d="M12 3l7 3v5c0 4.5-3 7.5-7 10-4-2.5-7-5.5-7-10V6l7-3z" />
            <path d="M9 12l2 2 4-4" />
            @break

        @case('maintenance')
            <path d="M20 12a8 8 0 01-13.5 5.8L4 20" />
            <path d="M4 20v-5h5" />
            <path d="M4 12A8 8 0 0117.5 6.2L20 4" />
            <path d="M20 4v5h-5" />
            @break

        @default
            <circle cx="12" cy="12" r="8" />
            @break
    @endswitch
</svg>
