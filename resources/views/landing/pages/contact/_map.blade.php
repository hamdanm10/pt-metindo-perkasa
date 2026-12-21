{{-- Where to find us: the pins of the group on the map of Indonesia (the locations from the config). --}}
@if ($subsidiaries)
    <section class="bg-ink text-white" style="--focus-ring: #ffffff">
        <div class="container-site section-y">
            <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-5">
                <h2 data-anim="grow" class="text-[clamp(2rem,4.6vw,5.75rem)] font-black uppercase leading-[0.95] tracking-tight">{{ $texts->text('pages.contact.find') }}</h2>
                <p data-anim="heading" class="max-w-[30em] text-[clamp(1rem,1.22vw,1.5rem)] leading-[1.45] text-white/80">{{ $texts->text('pages.about.subsidiaries.intro') }}</p>
            </div>

            <div data-map-stage class="mt-[3vw] max-lg:mt-8">
                <x-landing.indonesia-map :label="__('pages.about.subsidiaries.map')">
                    @foreach ($subsidiaries as $subsidiary)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $subsidiary['lat'] }},{{ $subsidiary['lng'] }}" target="_blank" rel="noopener noreferrer"
                           data-pin="{{ $subsidiary['key'] }}" aria-label="{{ $subsidiary['name'] }}, {{ $subsidiary['city'] }} — {{ __('pages.about.subsidiaries.open_map') }}"
                           style="left: {{ $subsidiary['left'] }}%; top: {{ $subsidiary['top'] }}%"
                           class="map-pin group absolute z-10 -translate-x-1/2 -translate-y-full rounded-full p-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <span class="map-pin__ring" aria-hidden="true"></span>
                            <svg viewBox="0 0 24 24" fill="currentColor" class="map-pin__icon relative size-6 text-brand-500 drop-shadow sm:size-8 lg:size-10" aria-hidden="true">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z"/>
                            </svg>
                            <span class="map-pin__label" lang="en" dir="ltr" aria-hidden="true">{{ $subsidiary['city'] }}</span>
                        </a>
                    @endforeach
                </x-landing.indonesia-map>
            </div>
        </div>
    </section>
@endif
