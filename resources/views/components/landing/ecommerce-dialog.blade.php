@php($texts = app(\App\Services\Landing\LandingTexts::class))
{{--
    The dialog of the hero "E-commerce" button, in the look of the landing sections: an ink head with a small label,
    a big uppercase title and a short hint, then a lavender body with one numbered card per online store (icon, name,
    address, "Visit store" with the button arrow). A card turns ink on hover and opens the store in a new tab.
    Opened by ecommerce-dialog.js. Nothing is rendered without stores.
--}}
@props(['id', 'stores' => []])

@if ($stores)
    <dialog id="{{ $id }}" data-ecommerce-dialog aria-labelledby="{{ $id }}-title" class="m-auto max-h-[calc(100svh-2rem)] w-[min(48rem,calc(100vw-2rem))] max-w-none overflow-y-auto overscroll-contain rounded-lg border-2 border-white/30 bg-lavender p-0 text-ink shadow-[0_30px_80px_-20px_rgba(27,31,59,0.6)] backdrop:bg-ink/80" style="--focus-ring: #1b1f3b" data-lenis-prevent>
        <div class="relative overflow-hidden bg-ink px-5 pb-6 pt-5 text-white sm:px-8 sm:pb-8 sm:pt-7" style="--focus-ring: #ffffff">
            <div class="flex items-center justify-between gap-4">
                <p class="text-[0.75rem] font-extrabold uppercase tracking-wide text-brand-300">{{ __('home.hero.ecommerce') }}</p>
                <button type="button" data-ecommerce-close aria-label="{{ __('home.ecommerce.close') }}" class="grid size-11 shrink-0 place-items-center rounded-lg ring-2 ring-inset ring-white/30 transition-colors hover:bg-white hover:text-ink">
                    <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15"/></svg>
                </button>
            </div>
            <h2 id="{{ $id }}-title" class="mt-4 max-w-[14em] text-balance text-[clamp(2rem,5.4vw,3.5rem)] font-black uppercase leading-[0.92] tracking-tight">{{ $texts->text('home.ecommerce.title') }}</h2>
            <p class="mt-5 max-w-md text-base text-white/80">{{ $texts->text('home.ecommerce.hint') }}</p>
        </div>

        <ul class="grid gap-3 p-4 sm:grid-cols-3 sm:p-6">
            @foreach ($stores as $store)
                <li>
                    <a href="{{ $store['url'] }}" target="_blank" rel="noopener noreferrer" data-ecommerce-store="{{ $store['key'] }}" class="group flex h-full items-center gap-4 rounded-lg bg-white p-4 ring-1 ring-inset ring-ink/10 transition-colors duration-300 hover:bg-ink hover:text-white hover:ring-ink sm:flex-col sm:items-stretch sm:p-5">
                        <span class="flex shrink-0 items-start justify-between sm:w-full">
                            <span class="grid size-12 place-items-center rounded-lg text-white" style="background-color: {{ $store['color'] }}" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="size-7">
                                    <path d="M8.5 8V6.5a3.5 3.5 0 0 1 7 0V8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <path d="M5.2 8h13.6l-.9 11.2a1.9 1.9 0 0 1-1.9 1.8H8a1.9 1.9 0 0 1-1.9-1.8Z" fill="currentColor"/>
                                    <text x="12" y="18.2" text-anchor="middle" font-size="9" font-weight="900" fill="{{ $store['color'] }}">{{ mb_substr($store['name'], 0, 1) }}</text>
                                </svg>
                            </span>
                            <span class="hidden h-8 min-w-8 place-items-center rounded-md bg-lavender px-2 text-xs font-extrabold tabular-nums text-ink sm:grid" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        </span>
                        <span class="min-w-0 flex-1 sm:mt-8">
                            <span class="block truncate text-xl font-black uppercase leading-none tracking-tight sm:text-2xl" lang="en" dir="ltr">{{ $store['name'] }}</span>
                            <span class="mt-1.5 block truncate text-sm text-muted transition-colors duration-300 group-hover:text-white/70" dir="ltr">{{ $store['host'] }}</span>
                        </span>
                        <span class="flex shrink-0 items-center justify-between gap-3 text-sm font-bold text-brand-700 transition-colors duration-300 group-hover:text-brand-300 sm:mt-5 sm:border-t sm:border-ink/10 sm:pt-3 sm:group-hover:border-white/20">
                            <span class="sr-only sm:not-sr-only">{{ __('home.ecommerce.visit') }}</span>
                            <svg class="h-3.5 w-4 transition-transform duration-300 group-hover:translate-x-1 rtl:-scale-x-100 rtl:group-hover:-translate-x-1" viewBox="0 0 21 20" fill="none" aria-hidden="true"><path d="M10.0691 2L17.9004 10.1014L10.0691 17.6626" stroke="currentColor" stroke-width="4"/><path d="M0 9.83154H16.7814" stroke="currentColor" stroke-width="4"/></svg>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </dialog>
@endif
