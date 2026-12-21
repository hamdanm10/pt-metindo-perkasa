@php($texts = app(\App\Services\Landing\LandingTexts::class))
{{-- Hidden by CSS until a script in <head> marks this session as new. The home page is already in the HTML behind it. --}}
<div id="intro" role="dialog" aria-modal="true" aria-label="PT Metindo Perkasa" tabindex="-1"
     class="intro-stage fixed inset-0 z-[80] flex-col overflow-x-hidden overflow-y-auto bg-ink text-white outline-none" style="--focus-ring: #ffffff">
    {{-- Top: the company name and the languages, each in its own script. --}}
    <div class="container-site flex flex-col items-center justify-between gap-x-6 pt-[clamp(0.5rem,2svh,1.75rem)] sm:flex-row">
        <p data-intro-item class="text-[0.8125rem] font-bold tracking-[0.2em] text-white/80" lang="en" dir="ltr">PT METINDO PERKASA</p>
        <nav data-intro-item aria-label="{{ __('landing.language') }}">
            <ul class="flex flex-wrap items-center justify-center gap-x-5 text-[0.8125rem] sm:gap-x-7">
                @foreach (config('locales.landing') as $code)
                    @php($locale = config("locales.locales.{$code}"))
                    <li>
                        <a href="{{ route('landing.home', ['locale' => $code]) }}" lang="{{ $locale['html_lang'] }}" hreflang="{{ $locale['html_lang'] }}" @if ($code === app()->getLocale()) aria-current="true" @endif
                           class="inline-flex min-h-11 items-center {{ $code === app()->getLocale() ? 'font-bold text-white' : 'text-white/65 hover:text-white' }}"><span class="uline">{{ $locale['name'] }}</span></a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>

    <div class="container-site flex flex-col items-center pt-[clamp(0.5rem,4.5svh,3.5rem)] text-center max-sm:portrait:pt-[10svh]">
        <p data-intro-item class="text-balance text-[clamp(1.625rem,min(3.6vw,6.4svh),3.5rem)] font-semibold leading-tight tracking-tight">{{ $texts->text('home.hero.title') }}</p>
        <button type="button" data-intro-close data-intro-item
                class="mt-[clamp(0.75rem,3svh,2rem)] inline-flex min-h-12 items-center rounded-full bg-lavender px-9 text-[0.9375rem] font-bold text-ink transition-colors duration-300 hover:bg-white">
            {{ __('home.intro.begin') }}
        </button>
    </div>

    {{-- The plating line. The monogram is the part on the hoist: raw, into the bath, out plated. --}}
    <div class="intro-floor mt-2 flex-1" dir="ltr" aria-hidden="true">
        <div data-intro-item data-intro-scene class="intro-scene">
            @include('landing.home.intro-scene')

            <div data-intro-well class="intro-well">
                <div data-intro-hoist class="absolute inset-0">
                    <span data-intro-chain class="intro-chain" style="left: 45.5%"></span>
                    <span data-intro-chain class="intro-chain" style="left: 58.3%"></span>
                    <div data-intro-mark class="intro-mark" style="--intro-logo: url('{{ asset('images/brand/logo-white.svg') }}')">
                        <span data-intro-raw class="intro-layer intro-raw"></span>
                        <span data-intro-plate class="intro-layer intro-plate"></span>
                        <span data-intro-flat class="intro-layer intro-flat"></span>
                    </div>
                </div>
                @foreach ([41, 50, 59] as $left)
                    <span data-intro-drip class="intro-drip" style="left: {{ $left }}%"></span>
                @endforeach
            </div>
        </div>
    </div>
</div>
