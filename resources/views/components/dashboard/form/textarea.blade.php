@props(['name', 'label', 'rows' => 4, 'hint' => null, 'badge' => null])

@php($id = str_replace('.', '-', $name))

<div class="field-group">
    <label for="{{ $id }}" class="field-label">{{ $label }}@if ($badge)<span class="field-badge {{ $badge === 'required' ? 'field-badge--required' : '' }}">{{ __('forms.'.$badge) }}</span>@endif</label>
    <textarea id="{{ $id }}" rows="{{ $rows }}"
              @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
              {{ $attributes->class('field-input') }}></textarea>
    @if ($hint)
        <p class="mt-2 text-sm text-muted">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
    @enderror
</div>
