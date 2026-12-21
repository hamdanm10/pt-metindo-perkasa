@php($texts = app(\App\Services\Landing\LandingTexts::class))
@if ($services !== [])
<section data-services class="bg-ink text-white" style="--focus-ring: #ffffff">
    <div class="container-site pb-10 pt-16 lg:pb-[4.5vw] lg:pt-[clamp(4rem,9vw,10rem)]">
        <h2 data-anim="heading" class="text-[clamp(0.8rem,0.85vw,1.05rem)] font-extrabold uppercase">{{ $texts->text('home.services.title') }}</h2>
        <p data-anim="heading" class="mt-5 max-w-[80rem] text-balance text-[clamp(2rem,5.44vw,7.5rem)] font-bold leading-none">{{ $texts->text('home.services.intro') }}</p>
    </div>

    {{-- On wide screens the track is tall and the list below sticks to the screen while the scroll opens the services one by one. Everywhere else every service is simply open. --}}
    <div data-services-track class="relative">
        <div data-services-pin class="bg-ink">
            @foreach ($services as $service)
                <div data-acc-item class="border-t border-white/20">
                    <h3 class="container-site flex min-h-20 items-center text-[clamp(1.5rem,2.11vw,3rem)] font-bold lg:h-[clamp(4.5rem,6.25vw,7rem)]">
                        {{ $service['title'] }}
                    </h3>
                    <div data-acc-panel>
                        <div data-acc-inner class="container-site flex flex-col gap-8 pb-12 lg:flex-row lg:items-start lg:justify-between lg:pb-[3.5vw]">
                            <div class="max-w-[55rem] lg:w-[55%]">
                                <p class="text-[clamp(1rem,1.22vw,1.5rem)] leading-snug text-white/90">{{ $service['description'] ?? $service['summary'] }}</p>
                                <x-landing.button :href="route('landing.services.show', ['service' => $service['slug']])" class="mt-8">{{ __('home.services.more') }}</x-landing.button>
                            </div>

                            <div class="relative aspect-video w-full shrink-0 overflow-hidden rounded-lg bg-white/10 lg:w-[32%]" aria-hidden="true">
                                <x-landing.service-image :service="$service" ratio="aspect-video" class="absolute inset-0 size-full bg-transparent! text-white/80!" />
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
