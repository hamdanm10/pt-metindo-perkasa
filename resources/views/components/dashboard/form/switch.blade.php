@props(['label', 'hint' => null])

{{-- An on/off switch: a real checkbox drawn as a switch. --}}
<label class="flex cursor-pointer items-start gap-4 rounded-lg border border-ink/15 p-4 hover:border-ink/40">
    <input type="checkbox" role="switch" {{ $attributes->class('switch mt-0.5 shrink-0') }}>
    <span>
        <span class="block font-bold">{{ $label }}</span>
        @if ($hint)
            <span class="block text-sm text-muted">{{ $hint }}</span>
        @endif
    </span>
</label>
