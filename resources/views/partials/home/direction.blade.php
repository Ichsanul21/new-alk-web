@php
    $missionItems = $missions->map(fn ($mission) => $mission->t('body'))->filter()->values()->all();

    if (empty($missionItems)) {
        $missionItems = __('site.missions');
    }

    $valueItems = $values->map(fn ($value) => [
        'label' => $value->t('label'),
        'definition' => $value->t('definition'),
    ])->all();

    if (empty($valueItems)) {
        $valueItems = __('site.values');
    }
@endphp

<x-section
    :id="section_id('direction')"
    tone="paper"
    icon="about"
    motif="about"
    motif-position="right"
    motif-size="md"
    :fit="true"
    class="fit-direction"
    :eyebrow="__('site.about.eyebrow')"
    :title="__('site.vision.eyebrow')"
>
    <div class="direction-grid mt-8 grid gap-4 lg:grid-cols-3">
        <div class="vision-box rounded-2xl bg-primary-soft p-5" data-reveal="left">
            <p class="eyebrow">{{ __('site.vision.eyebrow') }}</p>
            <h3 class="vision-title mt-3 font-display text-2xl font-semibold text-ink">{{ __('site.vision.vision_heading') }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate">{{ $settings?->t('vision') ?: __('site.vision_body') }}</p>
        </div>

        <div data-reveal="up">
            <h3 class="font-display text-lg font-semibold text-ink">{{ __('site.vision.mission_heading') }}</h3>
            <ul class="mini-list mt-3 space-y-2">
                @foreach ($missionItems as $mission)
                    <li class="flex gap-2 text-sm leading-relaxed text-slate">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                        {{ $mission }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div data-reveal="right">
            <h3 class="font-display text-lg font-semibold text-ink">{{ __('site.vision.values_heading') }}</h3>
            <ul class="mini-list mt-3 space-y-2">
                @foreach ($valueItems as $value)
                    <li>
                        <p class="text-sm font-semibold text-ink">{{ $value['label'] }}</p>
                        <p class="mt-0.5 text-sm leading-relaxed text-slate">{{ $value['definition'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-section>
