@php
    $code = app()->getLocale();
    $locale = config("locales.locales.{$code}");
    $route = request()->route();
    $alternates = $alternateUrls ?? null;
    $urlFor = fn (string $target, array $query = []) => $alternates[$target] ?? route($route->getName(), array_merge($route->parameters(), ['locale' => $target], $query));
    $targets = $alternates === null ? config('locales.landing') : array_keys($alternates);
    $default = in_array(config('locales.default'), $targets, true) ? config('locales.default') : ($targets[0] ?? $code);
    $assets = ['resources/css/landing.css', 'resources/css/fonts/landing.css', 'resources/js/landing.js'];

    if (in_array($code, ['zh', 'ja', 'ar'], true)) {
        $assets[] = "resources/css/fonts/{$code}.css";
    }
@endphp
<!DOCTYPE html>
<html lang="{{ $locale['html_lang'] }}" dir="{{ $locale['dir'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php($seo = app(\App\Services\Landing\LandingSeo::class)->forRoute(request()->route()?->getName()))
    {{-- The admin's title for the page wins, except on a search of the articles. yieldContent returns text that @section already escaped once. --}}
    @if ($seo['title'] && ($pageQuery ?? []) === [])
        <title>{{ $seo['title'] }}</title>
    @else
        <title>{!! $__env->hasSection('title') ? trim($__env->yieldContent('title')).' | PT Metindo Perkasa' : 'PT Metindo Perkasa' !!}</title>
    @endif
    @if ($seo['description'])
        <meta name="description" content="{{ $seo['description'] }}">
        <meta property="og:description" content="{{ $seo['description'] }}">
    @endif
    <link rel="canonical" href="{{ $urlFor($code, $pageQuery ?? []) }}">
    @foreach ($targets as $target)
        <link rel="alternate" hreflang="{{ config("locales.locales.{$target}.html_lang") }}" href="{{ $urlFor($target) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $urlFor($default) }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <script>
        try {
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                document.documentElement.classList.add('anim-hide');
                setTimeout(function () {
                    if (!window.__animReady) document.documentElement.classList.remove('anim-hide');
                }, 3500);
            }
        } catch (e) {}
    </script>
    @vite($assets)
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-ink antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2 focus:text-ink focus:ring-2 focus:ring-accent-blue">
        {{ __('landing.skip_to_content') }}
    </a>

    <div data-header-sentinel class="absolute left-0 top-16 h-px w-px" aria-hidden="true"></div>
    <x-landing.header :alternates="$alternates" />

    <main id="main" class="flex-1 overflow-x-clip">
        @yield('content')
    </main>

    <x-landing.footer />

    <x-landing.floating-contact />
</body>
</html>
