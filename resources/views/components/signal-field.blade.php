@php
    $labels = __('site.hero.system_labels');
@endphp

<div class="signal-field" role="img" aria-label="{{ __('site.hero.system_alt') }}">
    <svg viewBox="0 0 440 440" class="absolute inset-0 h-full w-full" fill="none" aria-hidden="true">
        <circle cx="220" cy="220" r="168" stroke="#000AA5" stroke-opacity="0.12" />
        <circle cx="220" cy="220" r="196" stroke="#000AA5" stroke-opacity="0.08" stroke-dasharray="2 9" />
        <line x1="220" y1="220" x2="74" y2="88" stroke="#000AA5" stroke-opacity="0.22" />
        <line x1="220" y1="220" x2="366" y2="88" stroke="#000AA5" stroke-opacity="0.22" />
        <line x1="220" y1="220" x2="74" y2="352" stroke="#000AA5" stroke-opacity="0.22" />
        <line x1="220" y1="220" x2="366" y2="352" stroke="#000AA5" stroke-opacity="0.22" />
        <circle cx="74" cy="88" r="3" fill="#000AA5" />
        <circle cx="366" cy="88" r="3" fill="#000AA5" />
        <circle cx="74" cy="352" r="3" fill="#000AA5" />
        <circle cx="366" cy="352" r="3" fill="#000AA5" />
    </svg>

    <div class="signal-disc border border-white/10"></div>

    <div class="absolute inset-0 flex flex-col items-center justify-center gap-4">
        <img
            src="{{ asset('images/brand/alenkosa-mark.webp') }}"
            alt=""
            class="w-[26%] max-w-[120px] brightness-0 invert"
            width="609"
            height="553"
            aria-hidden="true"
        >
        <img
            src="{{ asset('images/brand/alenkosa-wordmark.webp') }}"
            alt=""
            class="w-[48%] max-w-[220px] brightness-0 invert"
            width="664"
            height="176"
            aria-hidden="true"
        >
    </div>

    <span class="signal-node left-0 top-6">{{ $labels[0] }}</span>
    <span class="signal-node right-0 top-6">{{ $labels[1] }}</span>
    <span class="signal-node bottom-6 left-0">{{ $labels[2] }}</span>
    <span class="signal-node bottom-6 right-0">{{ $labels[3] }}</span>
</div>
