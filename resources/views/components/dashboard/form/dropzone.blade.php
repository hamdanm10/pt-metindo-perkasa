@props(['name', 'label', 'hint', 'file' => null, 'badge' => null, 'alsoErrors' => []])

@php
    $id = str_replace('.', '-', $name);
    $messages = [...$errors->get($name), ...\Illuminate\Support\Arr::flatten(array_map(fn (string $key): array => $errors->get($key), $alsoErrors))];
@endphp

{{-- A large upload area. The file input covers it, so a click and a drag and drop both work without any script. --}}
<div>
    <p class="field-label">{{ $label }}@if ($badge)<span class="field-badge {{ $badge === 'required' ? 'field-badge--required' : '' }}">{{ __('forms.'.$badge) }}</span>@endif</p>
    <div class="dropzone">
        <input id="{{ $id }}" type="file" aria-label="{{ $label }}" @if ($badge === 'required') aria-required="true" @endif
               @if ($messages !== []) aria-invalid="true" aria-describedby="{{ $id }}-error" @else aria-describedby="{{ $id }}-hint" @endif
               {{ $attributes->class('absolute inset-0 size-full cursor-pointer opacity-0') }}>
        <svg viewBox="0 0 24 24" class="size-9 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V5m0 0L7.500 9.500M12 5l4.500 4.500M5 19h14"/></svg>
        @if ($file)
            <p class="font-bold">{{ __('forms.file_chosen') }} {{ $file }}</p>
            <p class="text-sm text-muted">{{ __('forms.file_replace') }}</p>
        @else
            <p class="font-bold">{{ __('forms.file_drop') }}</p>
        @endif
    </div>
    <p id="{{ $id }}-hint" class="mt-2 text-sm text-muted">{{ $hint }}</p>
    <p wire:loading wire:target="{{ $attributes->wire('model')->value() }}" class="mt-2 font-semibold">{{ __('forms.uploading') }}</p>
    @if ($messages !== [])
        <div id="{{ $id }}-error" role="alert">
            @foreach ($messages as $message)
                <p class="mt-2 text-sm font-bold text-brand-700">{{ $message }}</p>
            @endforeach
        </div>
    @endif
</div>
