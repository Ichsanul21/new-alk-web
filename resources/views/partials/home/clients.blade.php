@if ($clients->isNotEmpty())
    <section class="client-strip relative overflow-hidden" data-sheet data-stack data-stack-compact aria-labelledby="clients-strip-heading">
        <div class="site-shell pt-10 pb-4 sm:pt-12">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="clients-strip-heading" class="eyebrow">
                    <x-icon-tile name="trust" size="sm" />
                    {{ __('site.clients.heading') }}
                </h2>

                <a href="{{ lroute('clients') }}" class="inline-flex min-h-11 shrink-0 items-center text-xs font-semibold text-primary underline-offset-4 hover:underline">
                    {{ __('site.clients.cta') }}
                </a>
            </div>
        </div>

        <div class="marquee relative mt-10 overflow-hidden">
            <div class="marquee-track">
                <div class="marquee-group py-2">
                    @foreach ($clients as $client)
                        <div class="flex h-[100px] w-[180px] shrink-0 flex-col items-center justify-between sm:h-[112px] sm:w-[220px]">
                            <div class="flex h-10 w-full items-center justify-center sm:h-12">
                                <x-client-logo :client="$client" />
                            </div>
                            <p class="h-[45px] w-full text-balance text-center text-xs font-semibold leading-[1.35] text-slate sm:h-[49px] sm:text-sm">{{ $client->name }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="marquee-group marquee-clone py-2" aria-hidden="true">
                    @foreach ($clients as $client)
                        <div class="flex h-[100px] w-[180px] shrink-0 flex-col items-center justify-between sm:h-[112px] sm:w-[220px]">
                            <div class="flex h-10 w-full items-center justify-center sm:h-12">
                                <x-client-logo :client="$client" :clone="true" />
                            </div>
                            <p class="h-[45px] w-full text-balance text-center text-xs font-semibold leading-[1.35] text-slate sm:h-[49px] sm:text-sm">{{ $client->name }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
