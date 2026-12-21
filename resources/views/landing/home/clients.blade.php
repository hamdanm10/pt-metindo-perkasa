@php
    $texts = app(\App\Services\Landing\LandingTexts::class);
    $slides = app(\App\Services\Landing\LandingClients::class)->slides();
    // One testimonial for each group (the clients and the partners). Every slide of a group repeats it.
    $quotes = app(\App\Services\Landing\LandingTestimonials::class)->all();
    $hasQuotes = $quotes['clients'] !== null || $quotes['partners'] !== null;
@endphp

@if ($slides)
    <section data-clients data-clients-previous="{{ __('home.clients.previous') }}" class="bg-lavender text-ink">
        <div class="container-site section-y">
            <h2 data-anim="heading" class="text-[clamp(0.8rem,0.85vw,1.05rem)] font-extrabold uppercase">{{ $texts->text('home.clients.eyebrow') }}</h2>

            <div class="mt-[2.8vw] text-[clamp(2.55rem,7.65vw,9.35rem)] font-black uppercase leading-[0.9] tracking-tight">
                {{-- "Our", the word of the current slide (clients or partners, it slides and its width follows), and the trailing word. --}}
                <div class="flex flex-wrap items-baseline gap-x-[0.25em]">
                    @if (__('home.clients.lead') !== '')
                        <span data-anim="grow">{{ __('home.clients.lead') }}</span>
                    @endif
                    <span data-chip class="inline-flex overflow-hidden pb-[0.1em] text-brand-600">
                        <span data-chip-text class="inline-block whitespace-nowrap">{{ $slides[0]['label'] }}</span>
                    </span>
                    @if (__('home.clients.trail') !== '')
                        <span data-anim="grow">{{ __('home.clients.trail') }}</span>
                    @endif
                </div>
            </div>

            <div data-clients-stage class="relative mt-[3vw] lg:px-[3.9vw]">
                <div class="grid gap-5 lg:grid-cols-5 lg:gap-[2.5vw]">
                    <div @class(['lg:col-span-3' => $hasQuotes, 'lg:col-span-5' => ! $hasQuotes])>
                        @foreach ($slides as $slide)
                            <ul data-clients-slide data-label="{{ $slide['label'] }}" @if (! $loop->first) hidden @endif
                                class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:gap-[2.5vw]">
                                @foreach ($slide['items'] as $item)
                                    <li data-client-cell class="relative flex aspect-[218/124] items-center justify-center rounded-lg border border-ink">
                                        @if ($item['src'])
                                            <span class="flex aspect-[3/2] w-1/2 items-center justify-center"><img src="{{ $item['src'] }}" alt="{{ $item['name'] }}" loading="lazy" decoding="async" class="size-full object-contain"></span>
                                        @else
                                            <span class="text-center text-xl font-bold" lang="en" dir="ltr">{{ $item['name'] }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>

                    {{-- One testimonial per slide, and it changes with the slide. A slide whose group has none keeps an empty place so the slides and the testimonials stay in step. --}}
                    @if ($hasQuotes)
                    <div class="lg:col-span-2">
                        @foreach ($slides as $slide)
                            @php($quote = $quotes[$slide['key']])
                            @if ($quote === null)
                                <figure data-clients-testimonial @if (! $loop->first) hidden @endif class="invisible h-full" aria-hidden="true"></figure>
                                @continue
                            @endif
                            <figure data-clients-testimonial @if (! $loop->first) hidden @endif class="flex h-full flex-col justify-between rounded-lg bg-accent-blue/10 px-[clamp(1.25rem,2.22vw,2.75rem)] py-[clamp(1.5rem,2.78vw,3.5rem)]" lang="en" dir="ltr">
                                <div>
                                    <svg class="h-[clamp(0.7rem,0.83vw,1.05rem)] w-auto" viewBox="0 0 30 17" fill="none" aria-hidden="true"><path fill="currentColor" d="M15.0742 0.109896L10.8054 16.6515H0.2668L7.4037 0.109896H15.0742ZM29.5481 0.109896L25.346 16.6515H14.7407L21.8776 0.109896H29.5481Z"/></svg>
                                    <blockquote class="my-[1.39vw] text-[clamp(0.95rem,1.11vw,1.4rem)] leading-[1.42]">{{ $quote['quote'] }}</blockquote>
                                    <svg class="ms-auto h-[clamp(0.7rem,0.83vw,1.05rem)] w-auto" viewBox="0 0 31 18" fill="none" aria-hidden="true"><path fill="currentColor" d="M15.2143 17.312L19.4831 0.770378H30.0217L22.8848 17.312H15.2143ZM0.740402 17.312L4.9425 0.770378H15.5478L8.4109 17.312H0.740402Z"/></svg>
                                </div>
                                <figcaption class="mt-[2.8vw] text-[clamp(0.8125rem,0.9vw,1.1rem)] leading-[1.35]">
                                    <div>
                                        <div class="font-bold">{{ $quote['name'] }}</div>
                                        @if ($quote['role'])
                                            <div>{{ $quote['role'] }}</div>
                                        @endif
                                    </div>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                    @endif
                </div>

                @if (count($slides) > 1)
                    <button type="button" data-clients-prev aria-label="{{ __('home.clients.previous') }}" class="clients-arrow absolute start-0 top-1/2 hidden size-12 -translate-y-1/2 items-center justify-center rounded-lg bg-brand-600 text-white hover:bg-brand-700 lg:flex">
                        <x-landing.arrow class="rotate-180" />
                    </button>
                    <button type="button" data-clients-next aria-label="{{ __('home.clients.next') }}" class="clients-arrow absolute end-0 top-1/2 hidden size-12 -translate-y-1/2 items-center justify-center rounded-lg bg-brand-600 text-white hover:bg-brand-700 lg:flex">
                        <x-landing.arrow />
                    </button>
                @endif

                @if (count($slides) > 1)
                    <div class="mt-6 flex gap-3 lg:hidden">
                        <button type="button" data-clients-prev aria-label="{{ __('home.clients.previous') }}" class="flex size-12 items-center justify-center rounded-lg bg-brand-600 text-white"><x-landing.arrow class="rotate-180" /></button>
                        <button type="button" data-clients-next aria-label="{{ __('home.clients.next') }}" class="flex size-12 items-center justify-center rounded-lg bg-brand-600 text-white"><x-landing.arrow /></button>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
