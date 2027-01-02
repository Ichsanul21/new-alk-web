@php
    $serviceIcons = ['software', 'iot', 'media', 'social'];

    $serviceItems = $services->map(fn ($service) => [
        'title' => $service->t('title'),
        'lead' => $service->t('lead'),
        'body' => $service->t('body'),
        'bullets' => $service->translatedArray('bullets'),
        'best_for' => $service->t('best_for'),
        'icon' => $service->icon ?: 'services',
    ])->all();

    if (empty($serviceItems)) {
        $serviceItems = collect(__('site.service_items'))->values()->map(fn ($service, $index) => [
            'title' => $service['title'],
            'lead' => $service['lead'],
            'body' => $service['body'],
            'bullets' => $service['bullets'],
            'best_for' => $service['best_for'],
            'icon' => $serviceIcons[$index] ?? 'services',
        ])->all();
    }
@endphp

<x-section
    :id="section_id('services')"
    tone="soft"
    icon="services"
    motif="services"
    motif-position="top-right"
    motif-size="md"
    :arc="true"
    arc-position="right"
    :fit="true"
    class="fit-services"
    :eyebrow="__('site.services.eyebrow')"
    :title="__('site.services.heading')"
    :intro="__('site.services.intro')"
>
    <div class="service-grid mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($serviceItems as $index => $service)
            <article
                class="service-card flex h-full flex-col rounded-2xl border border-ink/10 bg-white p-6 transition-colors duration-200 hover:border-primary/40"
                data-reveal="scale"
                style="--reveal-delay: {{ $index * 80 }}ms"
            >
                <div class="flex items-start justify-between gap-3">
                    <x-icon-tile :name="$service['icon']" size="lg" />
                    <span class="font-display text-xs font-semibold tracking-[0.16em] text-slate">0{{ $index + 1 }}</span>
                </div>

                <h3 class="mt-5 text-balance font-display text-lg font-semibold leading-snug text-ink">{{ $service['title'] }}</h3>
                <p class="mt-2 text-pretty text-sm font-medium text-primary">{{ $service['lead'] }}</p>
                <p class="mt-3 flex-1 text-pretty text-sm leading-relaxed text-slate">{{ $service['body'] }}</p>

                <ul class="mt-4 space-y-1.5">
                    @foreach ($service['bullets'] as $bullet)
                        <li class="flex gap-2 text-pretty text-xs leading-relaxed text-slate">
                            <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                            {{ $bullet }}
                        </li>
                    @endforeach
                </ul>

                <p class="service-bestfor mt-4 border-t border-ink/10 pt-3 text-pretty text-xs leading-relaxed text-slate">
                    <span class="font-semibold text-ink">{{ __('site.services.best_for') }}:</span>
                    {{ $service['best_for'] }}
                </p>

                <a href="{{ section_anchor('contact') }}" class="service-link mt-4 inline-flex min-h-11 items-center gap-2 text-xs font-semibold text-primary underline-offset-4 hover:underline">
                    {{ __('site.services.card_cta') }}
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </article>
        @endforeach
    </div>

    <div class="service-cta mt-8 flex justify-end" data-reveal="up" style="--reveal-delay: 120ms">
        <a href="{{ section_anchor('contact') }}" class="btn-primary">{{ __('site.services.cta') }}</a>
    </div>
</x-section>
