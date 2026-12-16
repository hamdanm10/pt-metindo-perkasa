@props(['rows'])

{{-- What is about to be saved, each row leading back to its section. A row is [section, label, value]. --}}
<dl class="divide-y divide-ink/10">
    @foreach ($rows as [$target, $label, $value])
        <div class="grid gap-1 py-3 sm:grid-cols-[12rem_1fr_auto] sm:items-center sm:gap-4">
            <dt class="text-sm font-bold text-muted">{{ $label }}</dt>
            <dd class="min-w-0 whitespace-pre-line break-words font-semibold">{{ filled($value) ? \Illuminate\Support\Str::limit((string) $value, 300) : __('forms.empty') }}</dd>
            <dd><button type="button" wire:click="goToSection({{ $target }})" class="row-action">{{ __('forms.change') }}<span class="sr-only"> {{ $label }}</span></button></dd>
        </div>
    @endforeach
</dl>
