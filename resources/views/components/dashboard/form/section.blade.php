@props(['number', 'current', 'title', 'help' => null])

{{-- One section of a stepped form. Every section stays in the page, so nothing typed is lost. --}}
<x-dashboard.card :class="$current === $number ? 'max-w-3xl' : 'hidden'">
    <h2 class="text-2xl font-bold outline-none" tabindex="-1" @if ($current === $number) data-section-heading @endif>{{ $title }}</h2>
    @if ($help)
        <p class="mt-1 text-muted">{{ $help }}</p>
    @endif
    <div class="mt-6 space-y-6">
        {{ $slot }}
    </div>
</x-dashboard.card>
