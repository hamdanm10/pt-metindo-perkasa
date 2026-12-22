@extends('landing.layouts.app')

@section('title', __('landing.nav.contact'))

@section('content')
    @php
        // Each contact gets its own accent from the brand palette, in turn, so the choices are easy to tell apart.
        $accents = [['bar' => 'bg-brand-600', 'glow' => 'bg-brand-600/30'], ['bar' => 'bg-accent-blue', 'glow' => 'bg-accent-blue/50'], ['bar' => 'bg-accent-indigo', 'glow' => 'bg-accent-indigo/45']];
        $steps = ['choose', 'write', 'reply'];
    @endphp

    {{-- Opening: the headline, the intro, and the shared ways to reach us in one line. --}}
    <section class="relative overflow-hidden bg-ink text-white" style="--focus-ring: #ffffff">
        <span class="pointer-events-none absolute -end-[10vw] -top-[14vw] size-[44vw] rounded-full bg-brand-600/25 blur-3xl" aria-hidden="true"></span>
        <div class="container-site relative pb-[clamp(3rem,6.67vw,8rem)] pt-[clamp(2.5rem,6vw,7.5rem)]">
            <h1 data-anim="hero-title" class="max-w-[12em] text-balance text-[clamp(2.34rem,6.12vw,7.65rem)] font-black uppercase leading-[0.92] tracking-tight">{{ $texts->text('pages.contact.title') }}</h1>
            <div class="mt-[3vw] grid items-end gap-8 max-lg:mt-8 lg:grid-cols-[1fr_auto]">
                <p data-anim="hero-item" class="max-w-[34em] text-[clamp(1.05rem,1.5vw,1.9rem)] leading-[1.4] text-white/85">{{ $texts->text('pages.contact.intro') }}</p>
                @if (isset($contact['email']) || isset($contact['hours']))
                    <dl data-anim="hero-item" class="flex flex-wrap gap-x-[clamp(1.5rem,3vw,4rem)] gap-y-4 border-t border-white/20 pt-5 lg:min-w-[22vw]">
                        @isset($contact['email'])
                            <div>
                                <dt class="text-[clamp(0.8rem,0.85vw,1.05rem)] font-extrabold uppercase tracking-wide text-brand-300">{{ __('pages.contact.email') }}</dt>
                                <dd class="mt-1"><a href="mailto:{{ $contact['email'] }}" class="uline text-[clamp(1rem,1.25vw,1.6rem)] font-bold" dir="ltr">{{ $contact['email'] }}</a></dd>
                            </div>
                        @endisset
                        @isset($contact['hours'])
                            <div>
                                <dt class="text-[clamp(0.8rem,0.85vw,1.05rem)] font-extrabold uppercase tracking-wide text-brand-300">{{ __('pages.contact.hours') }}</dt>
                                <dd class="mt-1 text-[clamp(1rem,1.25vw,1.6rem)] font-bold" dir="auto">{{ $contact['hours'] }}</dd>
                            </div>
                        @endisset
                    </dl>
                @endif
            </div>
        </div>
    </section>

    <section class="bg-lavender text-ink">
        <div class="container-site section-y">
            @if ($agents)
                {{-- One card per contact the admin set up; the whole card is the link to the page of that contact. --}}
                <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                    <h2 class="text-[clamp(1.5rem,2.6vw,3.25rem)] font-black uppercase leading-[0.98] tracking-tight">{{ $texts->text('pages.contact.choose') }}</h2>
                    <p class="max-w-[28em] text-[clamp(0.95rem,1.1vw,1.4rem)] leading-snug text-ink/70">{{ $texts->text('pages.contact.choose_hint') }}</p>
                </div>
                <ul class="mt-[2vw] grid gap-[1.2vw] max-lg:mt-6 max-lg:gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($agents as $agent)
                        @php($accent = $accents[$loop->index % count($accents)])
                        {{-- `isolate` and the negative layers keep the decoration behind the text; the link's `before` covers the card above everything. --}}
                        <li data-contact-choice class="group relative isolate flex min-h-[clamp(15rem,19vw,26rem)] flex-col justify-between overflow-hidden rounded-lg bg-ink p-[clamp(1.4rem,2.2vw,2.75rem)] text-white transition-transform duration-500 hover:-translate-y-1 focus-within:-translate-y-1 [&:has(a:focus-visible)]:outline [&:has(a:focus-visible)]:outline-2 [&:has(a:focus-visible)]:outline-offset-4 [&:has(a:focus-visible)]:outline-ink" style="--focus-ring: #ffffff">
                            <span class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-1.5 {{ $accent['bar'] }}" aria-hidden="true"></span>
                            <span class="pointer-events-none absolute -end-16 -top-16 -z-10 size-56 rounded-full blur-3xl transition-transform duration-700 group-hover:scale-150 {{ $accent['glow'] }}" aria-hidden="true"></span>
                            <span class="pointer-events-none absolute inset-0 -z-10 translate-y-full bg-brand-600 transition-transform duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:translate-y-0 group-focus-within:translate-y-0" aria-hidden="true"></span>
                            <span class="pointer-events-none absolute -bottom-[0.18em] -end-[0.04em] -z-10 select-none text-[clamp(6.8rem,11.05vw,14.45rem)] font-black leading-none text-transparent transition-[-webkit-text-stroke-color] duration-500 [-webkit-text-stroke:1.5px_rgb(255_255_255/0.16)] group-hover:[-webkit-text-stroke-color:rgb(255_255_255/0.35)]" aria-hidden="true" dir="ltr">{{ sprintf('%02d', $loop->iteration) }}</span>

                            <p class="text-[clamp(0.8rem,0.85vw,1.05rem)] font-extrabold uppercase tracking-wide text-white/70" dir="ltr">{{ sprintf('%02d', $loop->iteration) }} / {{ sprintf('%02d', $loop->count) }}</p>

                            <div class="flex items-end justify-between gap-4">
                                <h3 class="text-[clamp(1.75rem,2.7vw,3.4rem)] font-black uppercase leading-[0.95] tracking-tight [overflow-wrap:anywhere]"><a href="{{ route('landing.contact.show', $agent['slug']) }}" class="before:absolute before:inset-0 before:z-10">{{ $agent['name'] }}</a></h3>
                                <span class="grid size-[clamp(2.75rem,3.4vw,4.25rem)] shrink-0 place-items-center rounded-full border border-white/40 transition-colors duration-500 group-hover:border-white group-hover:bg-white group-hover:text-brand-700 group-focus-within:bg-white group-focus-within:text-brand-700" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-1/2 transition-transform duration-500 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 rtl:-scale-x-100 rtl:group-hover:-translate-x-0.5"><path d="M7 17 17 7M8 7h9v9"/></svg>
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @elseif ($contact !== [])
                {{-- No contact set up yet: the shared details are all there is. --}}
                <div class="max-w-xl">@include('landing.pages.contact._tiles')</div>
            @else
                <p class="text-xl text-ink/70">{{ $texts->text('pages.contact.empty') }}</p>
            @endif
        </div>
    </section>

    @if ($agents)
        {{-- How a message gets to us, in three steps. --}}
        <section class="bg-white text-ink">
            <div class="container-site section-y">
                <h2 class="text-[clamp(1.5rem,2.6vw,3.25rem)] font-black uppercase leading-[0.98] tracking-tight">{{ $texts->text('pages.contact.steps.title') }}</h2>
                <ol class="mt-[2.5vw] grid gap-[1.2vw] max-lg:mt-8 max-lg:gap-6 md:grid-cols-3">
                    @foreach ($steps as $step)
                        <li data-contact-step class="border-t-2 border-ink pt-5">
                            <span class="text-[clamp(2.5rem,4.5vw,5.5rem)] font-black leading-none text-brand-600" aria-hidden="true" dir="ltr">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <h3 class="mt-3 text-[clamp(1.2rem,1.7vw,2.1rem)] font-black uppercase leading-tight tracking-tight">{{ $texts->text("pages.contact.steps.{$step}.title") }}</h3>
                            <p class="mt-2 max-w-[26em] text-[clamp(0.95rem,1.1vw,1.4rem)] leading-snug text-ink/70">{{ $texts->text("pages.contact.steps.{$step}.text") }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        @if ($contact !== [])
            {{-- The details every contact shares. --}}
            <section class="bg-lavender text-ink">
                <div class="container-site section-y">
                    <h2 class="mb-[2vw] text-[clamp(1.5rem,2.6vw,3.25rem)] font-black uppercase leading-[0.98] tracking-tight max-lg:mb-6">{{ $texts->text('pages.contact.direct') }}</h2>
                    @include('landing.pages.contact._tiles', ['grid' => 'md:grid-cols-3'])
                </div>
            </section>
        @endif
    @endif

    @if ($socialLinks !== [])
        {{-- The company's social media accounts the admin set up: dark cards like the contact choices (two to a row on a phone), the whole card is the link, and it fills with the brand color on hover. --}}
        <section class="bg-white text-ink">
            <div class="container-site section-y">
                <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-3">
                    <h2 data-anim="heading" class="text-[clamp(1.5rem,2.6vw,3.25rem)] font-black uppercase leading-[0.98] tracking-tight">{{ $texts->text('pages.contact.social.title') }}</h2>
                    <p data-anim="heading" class="max-w-[28em] text-[clamp(0.95rem,1.1vw,1.4rem)] leading-snug text-ink/70">{{ $texts->text('pages.contact.social.hint') }}</p>
                </div>
                {{-- The cards share a row and the last row stretches, so any number of accounts looks complete. --}}
                <ul data-social-links class="mt-[2vw] flex flex-wrap gap-[1.2vw] max-lg:mt-6 max-lg:gap-4">
                    @foreach ($socialLinks as $social)
                        <li class="group relative isolate flex min-h-[clamp(8.5rem,11vw,14rem)] flex-[1_1_clamp(9.5rem,24vw,30rem)] flex-col justify-between overflow-hidden rounded-lg bg-ink p-[clamp(1rem,1.9vw,2.4rem)] text-white transition-transform duration-500 hover:-translate-y-1 focus-within:-translate-y-1 [&:has(a:focus-visible)]:outline [&:has(a:focus-visible)]:outline-2 [&:has(a:focus-visible)]:outline-offset-2 [&:has(a:focus-visible)]:outline-ink" style="--focus-ring: #ffffff">
                            <span class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-1.5 bg-brand-600 transition-opacity duration-500 group-hover:opacity-0 group-focus-within:opacity-0" aria-hidden="true"></span>
                            <span class="pointer-events-none absolute inset-0 -z-10 translate-y-full bg-brand-600 transition-transform duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:translate-y-0 group-focus-within:translate-y-0" aria-hidden="true"></span>
                            <span class="pointer-events-none absolute -bottom-[18%] -end-[8%] -z-10 size-[55%] opacity-[0.07] transition-opacity duration-500 group-hover:opacity-20 group-focus-within:opacity-20" aria-hidden="true"><x-landing.social-icon :platform="$social['platform']" class="size-full" :stroke="1" /></span>

                            <div class="flex items-start justify-between gap-4">
                                <span class="grid size-[clamp(2.75rem,3.4vw,4.25rem)] shrink-0 place-items-center rounded-full bg-white/10 text-white transition-colors duration-500 group-hover:bg-white group-hover:text-brand-600 group-focus-within:bg-white group-focus-within:text-brand-600">
                                    <x-landing.social-icon :platform="$social['platform']" class="size-1/2" />
                                </span>
                                <span class="grid size-[clamp(2.25rem,2.8vw,3.5rem)] shrink-0 place-items-center rounded-full border border-white/40 transition-colors duration-500 group-hover:border-white group-focus-within:border-white" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-1/2 transition-transform duration-500 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 rtl:-scale-x-100 rtl:group-hover:-translate-x-0.5"><path d="M7 17 17 7M8 7h9v9"/></svg>
                                </span>
                            </div>

                            <div class="mt-5 min-w-0">
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="block text-[clamp(1.1rem,2.2vw,2.8rem)] font-black uppercase leading-[0.95] tracking-tight [overflow-wrap:anywhere] before:absolute before:inset-0 before:z-10">{{ $social['name'] }}<span class="sr-only"> ({{ $social['handle'] }})</span></a>
                                <p class="mt-2 truncate text-[clamp(0.85rem,0.95vw,1.2rem)] font-bold text-white/70 transition-colors duration-500 group-hover:text-white group-focus-within:text-white" dir="ltr" aria-hidden="true">{{ $social['handle'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @include('landing.pages.contact._map')
@endsection
