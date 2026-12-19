@props(['tone' => 'primary', 'hideOnMobile' => true])

@php
    $toneClass = $tone === 'white' ? 'text-white' : 'text-primary';
@endphp

<div class="{{ $hideOnMobile ? 'hidden lg:block' : '' }} pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <svg class="absolute left-1/2 top-10 h-[220px] w-[1400px] -translate-x-1/2 {{ $toneClass }} opacity-10" viewBox="0 0 1400 220" fill="none">
        <path d="M0 150C170 150 220 70 400 70s210 90 390 90 250-70 410-70 160 30 200 40" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" />
        <circle cx="400" cy="70" r="5" fill="currentColor" />
        <circle cx="790" cy="160" r="4" fill="currentColor" />
        <circle cx="1200" cy="90" r="6" fill="currentColor" />
    </svg>
</div>
