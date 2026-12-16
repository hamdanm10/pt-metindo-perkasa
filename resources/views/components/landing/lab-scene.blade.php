@props(['name', 'still' => 0])

{{-- A piece of the professor's lab, moving as it does in the hero: public/animations/lab-{name}.lottie (scripts/build-ornaments.py), played into a canvas by resources/js/landing/professor.js once it is near the screen. Decorative. --}}
<span {{ $attributes->class(['relative min-h-0 min-w-0 overflow-hidden bg-ink']) }} aria-hidden="true">
    <canvas data-lottie data-still="{{ $still }}" data-src="{{ asset("animations/lab-{$name}.lottie") }}" class="absolute inset-0 size-full opacity-0 transition-opacity duration-500"></canvas>
</span>
