@props(['sections', 'current', 'errored' => []])

{{-- The numbered sections of a long form. Any of them can be opened; a red mark shows where a mistake is. --}}
<nav aria-label="{{ __('forms.sections') }}" data-form-stepper {{ $attributes->class('rounded-lg border border-ink/10 bg-white p-2') }}>
    <p class="px-2 py-1 text-sm font-semibold text-muted sm:hidden">{{ __('forms.section_of', ['current' => $current, 'total' => count($sections)]) }}: <span class="text-ink">{{ $sections[$current - 1] }}</span></p>
    <ol class="flex gap-1 sm:gap-2">
        @foreach ($sections as $index => $label)
            @php($number = $index + 1)
            <li class="min-w-0 flex-1">
                <button type="button" wire:click="goToSection({{ $number }})" @if ($number === $current) aria-current="step" @endif
                        class="flex min-h-14 w-full items-center justify-center gap-2.5 rounded-lg px-2 text-start font-semibold transition-colors sm:justify-start sm:px-3 {{ $number === $current ? 'bg-ink text-white' : 'text-ink hover:bg-lavender' }}">
                    <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full text-sm font-extrabold {{ in_array($number, $errored, true) ? 'bg-brand-600 text-white' : ($number === $current ? 'bg-white text-ink' : 'bg-lavender text-ink') }}" aria-hidden="true">{{ in_array($number, $errored, true) ? '!' : $number }}</span>
                    <span class="sr-only leading-tight sm:not-sr-only">{{ $label }}</span>
                    @if (in_array($number, $errored, true))
                        <span class="sr-only">({{ __('forms.has_error') }})</span>
                    @endif
                </button>
            </li>
        @endforeach
    </ol>
</nav>
