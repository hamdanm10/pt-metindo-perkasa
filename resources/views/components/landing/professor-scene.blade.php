@props(['class' => ''])

{{-- Decorative hero scene: the professor watches an automated plating line. Transparent, drawn for the dark hero; resources/js/landing/professor.js plays public/animations/professor.lottie in the canvas (a still first frame with reduced motion). --}}
<div data-professor-scene class="{{ $class }}" aria-hidden="true">
    <canvas data-professor-canvas data-src="{{ asset('animations/professor.lottie') }}" class="size-full opacity-0 transition-opacity duration-500"></canvas>
</div>
