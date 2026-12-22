@php($texts = app(\App\Services\Landing\LandingTexts::class))
<section data-hero class="flex min-h-svh flex-col justify-center bg-ink text-white" style="--focus-ring: #ffffff">
    <div class="container-site grid w-full items-center gap-12 pb-16 pt-10 sm:pt-14 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.12fr)] lg:gap-[2.4vw] lg:py-4">
        <div>
            <h1 data-anim="hero-title" class="text-balance text-[clamp(2.55rem,6.12vw,8.5rem)] font-black uppercase leading-[0.9] tracking-tight">
                {{ $texts->text('home.hero.title') }}
            </h1>
            <p data-anim="hero-item" class="mt-8 max-w-xl text-lg text-white/85 sm:text-xl">
                {{ $texts->text('home.hero.text') }}
            </p>
            <div data-anim="hero-item" class="mt-10 flex flex-wrap gap-4">
                <x-landing.button href="#catalog">{{ __('home.hero.explore') }}</x-landing.button>
                @if ($marketplaces !== [])
                    <x-landing.button as="button" type="button" variant="outline" data-ecommerce-open="ecommerce-dialog" aria-haspopup="dialog">{{ __('home.hero.ecommerce') }}</x-landing.button>
                @endif
            </div>
        </div>

        <div data-anim="hero-item" data-hero-panel class="relative aspect-[1200/1410] w-full max-w-[40rem] justify-self-center lg:w-[min(100%,calc((100svh_-_var(--header-h)_-_6rem)_*_0.851))] lg:max-w-none lg:justify-self-center @container" aria-hidden="true">
            <x-landing.professor-scene class="size-full" />
            @if ($professorMessages !== [])
                {{-- What the professor says, to the right of his head, each line with its small picture, when it has one (stacked on a narrow panel). The bubble fits the line it shows (up to 38% of the panel); motion/professor-bubble.js shows the lines in turn and resizes it, otherwise only the first shows. His hair ends at 60% of the panel; the bubble stays above the shelf of bottles. --}}
                <div data-professor-bubble class="absolute bottom-[77%] left-[62%] w-max max-w-[38%] origin-bottom-left rounded-[1.25em] bg-white p-[0.6em] @md:pe-[1em] text-[clamp(0.75rem,3cqi,1.2rem)] font-bold leading-snug text-ink shadow-[0_0.6em_1.6em_-0.6em_rgb(0_0_0/0.45)]">
                    <p>
                        @foreach ($professorMessages as $message)
                            <span data-bubble-message @class(['block', 'hidden' => ! $loop->first])><span class="flex flex-col items-start gap-[0.5em] @md:flex-row @md:items-center @md:gap-[0.7em]">@if ($message['image'])<img src="{{ $message['image'] }}" alt="" width="64" height="64" class="size-[2.4em] shrink-0 object-contain">@endif<span>{{ $message['text'] }}</span></span></span>
                        @endforeach
                    </p>
                    <svg viewBox="0 0 20 24" class="absolute bottom-[0.8em] right-full -mr-px h-[1.2em] w-[1em] fill-white"><path d="M20 0v24C16 17 9 14 0 18 8 12 14 7 20 0Z"/></svg>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- Outside the hero section: the dialog shows in the top layer, wherever it sits. --}}
<x-landing.ecommerce-dialog id="ecommerce-dialog" :stores="$marketplaces" />
