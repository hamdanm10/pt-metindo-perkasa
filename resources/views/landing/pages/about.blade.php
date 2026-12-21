@extends('landing.layouts.app')

@section('title', __('landing.nav.about'))

@section('content')
    {{-- Opening: a large headline, the intro, and two ways on. --}}
    <section class="bg-ink text-white" style="--focus-ring: #ffffff">
        <div class="container-site pb-[clamp(3rem,6.67vw,8rem)] pt-[clamp(2.5rem,6vw,7.5rem)]">
            <h1 data-anim="hero-title" class="max-w-[14em] text-balance text-[clamp(2.34rem,6.12vw,7.65rem)] font-black uppercase leading-[0.92] tracking-tight">{{ $texts->text('pages.about.title') }}</h1>
            <div class="mt-[3vw] grid items-end gap-8 max-lg:mt-8 lg:grid-cols-[1fr_auto]">
                <p data-anim="hero-item" class="max-w-[38.9vw] text-[clamp(1.05rem,1.5vw,1.9rem)] leading-[1.4] text-white/85 max-lg:max-w-2xl">{{ $texts->text('pages.about.intro') }}</p>
                <div data-anim="hero-item" class="flex flex-wrap gap-4">
                    <x-landing.button :href="route('landing.processes.index')">{{ __('landing.nav.processes') }}</x-landing.button>
                    <x-landing.button :href="route('landing.services.index')" variant="outline">{{ __('landing.nav.services') }}</x-landing.button>
                </div>
            </div>

            <dl data-about-stats class="mt-[5vw] grid grid-cols-3 gap-[2vw] border-t border-white/20 pt-[2.5vw] max-lg:mt-12 max-lg:gap-4 max-lg:pt-8">
                @foreach (['categories', 'processes', 'languages'] as $figure)
                    <div data-anim="hero-item" class="flex flex-col-reverse justify-end">
                        <dt class="mt-[0.8vw] text-[clamp(0.8rem,0.85vw,1.05rem)] font-extrabold uppercase tracking-wide text-white/80 max-lg:mt-2">{{ __("pages.about.figures.{$figure}") }}</dt>
                        <dd data-stat="{{ $figures[$figure] }}" class="text-[clamp(2.25rem,6vw,7.5rem)] font-black leading-[0.9] tabular-nums text-brand-300">{{ $figures[$figure] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Approach: the heading stays beside the text while it is read. --}}
    <section class="bg-lavender text-ink" aria-labelledby="about-approach">
        <div class="container-site section-y grid gap-10 lg:grid-cols-[5fr_7fr] lg:gap-[5vw]">
            <div class="lg:sticky lg:top-[calc(var(--header-h)+2rem)] lg:self-start">
                <h2 id="about-approach" data-anim="grow" class="text-balance text-[clamp(2rem,4.6vw,5.75rem)] font-black uppercase leading-[0.95] tracking-tight">{{ $texts->text('pages.about.approach.title') }}</h2>
            </div>
            <div>
                <div class="space-y-[1.6vw] text-[clamp(1.05rem,1.5vw,1.9rem)] leading-[1.45] max-lg:space-y-5">
                    <p data-anim="heading">{{ $texts->text('pages.about.approach.first') }}</p>
                    <p data-anim="heading" class="text-ink/75">{{ $texts->text('pages.about.approach.second') }}</p>
                </div>
                <x-landing.photo name="about-company" fallback="gallery-teamwork" ratio="aspect-[16/10]" class="mt-[3vw] rounded-lg max-lg:mt-8" />
            </div>
        </div>
    </section>

    {{-- Vision and mission: two large numbered cards. --}}
    <section class="bg-lavender pb-[clamp(3rem,6.67vw,8rem)] text-white" aria-label="{{ $texts->text('pages.about.vision.title') }} / {{ $texts->text('pages.about.mission.title') }}">
        <div class="container-site grid gap-[1.5vw] max-lg:gap-5 lg:grid-cols-2">
            <article data-anim="card" class="group flex min-h-[clamp(18rem,26vw,34rem)] flex-col justify-between rounded-lg bg-brand-600 p-[clamp(1.5rem,3.33vw,4rem)] transition-transform duration-700 [transition-timing-function:var(--header-ease)] hover:-translate-y-1" style="--focus-ring: #ffffff">
                <span class="text-[clamp(2.55rem,5.95vw,7.65rem)] font-black leading-none text-white/25 transition-colors duration-500 group-hover:text-white/45" aria-hidden="true">01</span>
                <div>
                    <h2 class="text-[clamp(1.5rem,2.6vw,3.25rem)] font-black uppercase tracking-tight">{{ $texts->text('pages.about.vision.title') }}</h2>
                    <p class="mt-[1vw] max-w-[28em] text-[clamp(1.05rem,1.4vw,1.75rem)] leading-[1.4] max-lg:mt-4">{{ $texts->text('pages.about.vision.text') }}</p>
                </div>
            </article>
            <article data-anim="card" class="group flex min-h-[clamp(18rem,26vw,34rem)] flex-col justify-between rounded-lg bg-ink p-[clamp(1.5rem,3.33vw,4rem)] transition-transform duration-700 [transition-timing-function:var(--header-ease)] hover:-translate-y-1" style="--focus-ring: #ffffff">
                <span class="text-[clamp(2.55rem,5.95vw,7.65rem)] font-black leading-none text-white/20 transition-colors duration-500 group-hover:text-white/40" aria-hidden="true">02</span>
                <div>
                    <h2 class="text-[clamp(1.5rem,2.6vw,3.25rem)] font-black uppercase tracking-tight">{{ $texts->text('pages.about.mission.title') }}</h2>
                    <p class="mt-[1vw] text-[clamp(1.05rem,1.4vw,1.75rem)] leading-[1.4] max-lg:mt-4">{{ $texts->text('pages.about.mission.text') }}</p>
                </div>
            </article>
        </div>
    </section>

    {{-- Facilities --}}
    <section class="bg-white text-ink" aria-labelledby="about-facilities">
        <div class="container-site section-y">
        <div class="grid items-center gap-10 lg:grid-cols-[7fr_5fr] lg:gap-[5vw]">
            <x-landing.photo name="about-facilities" fallback="service-electroplating" ratio="aspect-video" class="rounded-lg max-lg:order-2" />
            <div>
                <h2 id="about-facilities" data-anim="grow" class="text-balance text-[clamp(2rem,4.6vw,5.75rem)] font-black uppercase leading-[0.95] tracking-tight">{{ $texts->text('pages.about.facilities.title') }}</h2>
                <p data-anim="heading" class="mt-[2vw] text-[clamp(1.05rem,1.5vw,1.9rem)] leading-[1.45] text-ink/75 max-lg:mt-6">{{ $texts->text('pages.about.facilities.text') }}</p>
            </div>
        </div>

        {{-- Principles: three habits behind the approach, written from the approach text above. --}}
        <div class="mt-[6vw] border-t border-ink/15 pt-[4vw] max-lg:mt-14 max-lg:pt-10">
            <h2 id="about-principles" data-anim="heading" class="text-[clamp(1.5rem,2.6vw,3.25rem)] font-black uppercase tracking-tight">{{ $texts->text('pages.about.principles.title') }}</h2>
            <ol data-anim="rows" class="mt-[2.5vw] grid gap-[1.5vw] max-lg:mt-6 max-lg:gap-4 md:grid-cols-3">
                @foreach (['document', 'repeat', 'verify'] as $principle)
                    <li class="rounded-lg bg-lavender p-[clamp(1.25rem,2.2vw,2.75rem)]">
                        <span class="text-[clamp(0.8125rem,0.9vw,1.1rem)] font-extrabold text-brand-600" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-[0.8vw] text-[clamp(1.1rem,1.5vw,1.9rem)] font-black max-lg:mt-3">{{ $texts->text("pages.about.principles.items.{$principle}.title") }}</h3>
                        <p class="mt-[0.5vw] text-[clamp(0.95rem,1.1vw,1.4rem)] leading-[1.5] text-ink/75 max-lg:mt-2">{{ $texts->text("pages.about.principles.items.{$principle}.text") }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
        </div>
    </section>

    {{-- Subsidiaries: the pins on the map and the cards below answer each other when one is hovered or focused. --}}
    @if ($subsidiaries)
        <section class="bg-ink text-white" style="--focus-ring: #ffffff" aria-labelledby="about-subsidiaries">
            <div class="container-site section-y">
                <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-5">
                    <h2 id="about-subsidiaries" data-anim="grow" class="text-[clamp(2rem,4.6vw,5.75rem)] font-black uppercase leading-[0.95] tracking-tight">{{ $texts->text('pages.about.subsidiaries.title') }}</h2>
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

                    <ul class="mt-[3vw] grid gap-[1.5vw] max-lg:mt-8 max-lg:gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($subsidiaries as $subsidiary)
                            <li data-sub="{{ $subsidiary['key'] }}" class="map-card rounded-lg border border-white/20 p-[clamp(1.25rem,1.8vw,2.25rem)]">
                                <span class="text-[clamp(0.8125rem,0.9vw,1.1rem)] font-extrabold text-brand-300" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="mt-[0.8vw] text-[clamp(1.1rem,1.5vw,1.9rem)] font-bold leading-snug max-lg:mt-3" lang="en" dir="ltr">{{ $subsidiary['name'] }}</h3>
                                @if ($subsidiary['description'])
                                    <p class="mt-[0.4vw] text-[clamp(0.875rem,1vw,1.25rem)] text-white/70 max-lg:mt-2">{{ $subsidiary['description'] }}</p>
                                @endif
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $subsidiary['lat'] }},{{ $subsidiary['lng'] }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-[1.2vw] inline-flex min-h-11 items-center text-[clamp(0.875rem,1vw,1.25rem)] font-bold max-lg:mt-4"><span class="uline">{{ __('pages.about.subsidiaries.open_map') }}</span><span aria-hidden="true" class="ms-2 rtl:-scale-x-100">↗</span></a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
    @endif

    <x-landing.cta />
@endsection
