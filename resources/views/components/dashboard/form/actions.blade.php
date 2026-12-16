@props(['cancel', 'cancelLabel' => null, 'section' => null, 'total' => null, 'saveAnywhere' => false, 'target' => 'save', 'saveLabel' => null])

@php
    $stepped = $section !== null;
    $isLast = ! $stepped || $section === $total;
@endphp

{{-- The buttons of a form, always in reach at the foot of the screen. A stepped form saves on its last section; while changing a saved record it can save from any section, and a phone then shows only Cancel and Save (the numbers at the top move between sections). --}}
<div class="sticky bottom-0 z-20 flex max-w-3xl items-center gap-2 rounded-t-lg border border-b-0 border-ink/10 bg-white p-3 shadow-[0_-8px_24px_-16px_rgb(27_31_59/0.35)] sm:gap-3 sm:p-4">
    <a href="{{ $cancel }}" class="inline-flex min-h-12 items-center px-2 font-bold underline underline-offset-4 hover:text-brand-700">{{ $cancelLabel ?? __('forms.cancel') }}</a>
    <span class="flex-1"></span>
    @if ($stepped && $section > 1)
        <x-dashboard.button variant="secondary" wire:click="previousSection" :class="'px-4! sm:px-7! '.($saveAnywhere ? 'max-sm:hidden!' : '')">{{ __('forms.back') }}</x-dashboard.button>
    @endif
    @if (! $isLast)
        <x-dashboard.button :variant="$saveAnywhere ? 'secondary' : 'primary'" wire:click="nextSection" wire:loading.attr="disabled" :class="'px-4! sm:px-7! '.($saveAnywhere ? 'max-sm:hidden!' : '')">{{ __('forms.next') }}</x-dashboard.button>
    @endif
    @if ($saveAnywhere || $isLast)
        <x-dashboard.button type="submit" wire:loading.attr="disabled" :wire:target="$target" class="px-4! sm:px-7!">{{ $saveLabel ?? __('forms.save') }}</x-dashboard.button>
    @endif
</div>
