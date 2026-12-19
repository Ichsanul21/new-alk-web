@if ($clients->isNotEmpty())
    <section class="client-strip relative overflow-hidden" data-sheet data-stack data-stack-compact aria-labelledby="clients-strip-heading">
        <div class="site-shell pt-10 pb-4 sm:pt-12">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="clients-strip-heading" class="eyebrow">
                    <x-icon-tile name="trust" size="sm" />
                    {{ __('site.clients.heading') }}
                </h2>

                <a href="{{ lroute('clients') }}" class="shrink-0 text-xs font-semibold text-primary underline-offset-4 hover:underline">
                    {{ __('site.clients.cta') }}
                </a>
            </div>
        </div>

        <div class="marquee relative overflow-hidden">
            <div class="marquee-track">
                <div class="marquee-group py-2">
                    @foreach ($clients as $client)
                        <img
                            src="{{ media_url($client->logo_path) }}"
                            alt="{{ $client->logo_alt ?: $client->name }}"
                            class="client-logo h-10 w-auto max-w-[180px] sm:h-12 sm:max-w-[220px]"
                            width="220"
                            height="48"
                        >
                    @endforeach
                </div>

                <div class="marquee-group marquee-clone py-2" aria-hidden="true">
                    @foreach ($clients as $client)
                        <img
                            src="{{ media_url($client->logo_path) }}"
                            alt=""
                            class="client-logo h-10 w-auto max-w-[180px] sm:h-12 sm:max-w-[220px]"
                            width="220"
                            height="48"
                        >
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
