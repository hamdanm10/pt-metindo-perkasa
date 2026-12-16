@props(['name', 'legend', 'options', 'model'])

{{-- A few large radio cards, for example: no file, upload a file, or a link. --}}
<fieldset>
    <legend class="field-label">{{ $legend }}</legend>
    <div class="mt-2 grid gap-3 sm:grid-cols-3">
        @foreach ($options as $value => $label)
            <label class="flex min-h-14 cursor-pointer items-center gap-3 rounded-lg border-2 border-ink/20 px-4 font-bold has-checked:border-brand-600 has-checked:bg-brand-50">
                <input type="radio" name="{{ $name }}" value="{{ $value }}" wire:model.live="{{ $model }}" class="size-5 shrink-0 accent-brand-600">
                {{ $label }}
            </label>
        @endforeach
    </div>
</fieldset>
