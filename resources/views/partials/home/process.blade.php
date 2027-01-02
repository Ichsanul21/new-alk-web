@php
    $capabilityIcons = ['architecture', 'data', 'iot', 'media', 'security', 'maintenance'];
@endphp

<x-section
    :id="section_id('process')"
    tone="soft"
    icon="process"
    :signal-line="true"
    :fit="true"
    class="fit-process"
    :eyebrow="__('site.process.eyebrow')"
    :title="__('site.process.heading')"
    :intro="__('site.process.intro')"
>
    <div class="process-grid mt-12 grid gap-4 md:grid-cols-4">
        @foreach (__('site.process_steps') as $index => $step)
            <article class="process-step flex h-full flex-col rounded-2xl border border-ink/10 bg-white p-5" data-reveal="left" style="--reveal-delay: {{ $index * 80 }}ms">
                <span class="process-step-number inline-flex items-center self-start rounded-full bg-primary/10 px-2.5 py-1 font-display text-xs font-semibold tracking-[0.16em] text-primary">0{{ $index + 1 }}</span>
                <h3 class="mt-3 text-balance font-display text-lg font-semibold text-ink">{{ $step['title'] }}</h3>
                <p class="mt-2 text-pretty text-sm leading-relaxed text-slate">{{ $step['body'] }}</p>
            </article>
        @endforeach
    </div>

    <div class="capabilities-wrap mt-14">
        <h3 class="font-display text-xl font-semibold text-ink" data-reveal="up">{{ __('site.process.capabilities_heading') }}</h3>
        <div class="capabilities-grid mt-5 grid gap-x-10 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (__('site.capabilities') as $index => $capability)
                <div class="capability flex items-start gap-3 rounded-xl border border-ink/10 bg-white p-4" data-reveal="fade" style="--reveal-delay: {{ ($index % 3) * 70 }}ms">
                    <x-icon-tile :name="$capabilityIcons[$index]" size="sm" />
                    <div>
                        <p class="text-sm font-semibold text-ink">{{ $capability['title'] }}</p>
                        <p class="mt-1 text-pretty text-sm leading-relaxed text-slate">{{ $capability['body'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-section>
