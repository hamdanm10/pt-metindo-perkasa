@php
    $languages = config('locales.landing');
    $isEdit = $processCategory !== null;
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.descriptions\.([a-z]+)$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
    $written = array_values(array_filter($languages, fn ($code) => trim($form->descriptions[$code] ?? '') !== ''));
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$isEdit ? __('process_categories.edit_title') : __('process_categories.create_title')" :description="$isEdit ? __('process_categories.edit_description') : __('process_categories.create_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.field name="form.name" :label="__('process_categories.fields.name')" :hint="__('process_categories.hints.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" />

                <div>
                    <x-dashboard.form.dropzone name="form.image" :label="__('process_categories.fields.image')" :hint="__('process_categories.hints.image')" :badge="$currentImage ? 'optional' : 'required'" :file="$form->image?->getClientOriginalName()" wire:model="form.image" accept="image/jpeg,image/png,image/webp" />
                    @if ($form->image && $form->image->isPreviewable() && ! $errors->has('form.image'))
                        <img src="{{ $form->image->temporaryUrl() }}" alt="" class="mt-4 aspect-[4/3] w-full max-w-sm rounded-lg object-cover">
                    @elseif ($currentImage)
                        <figure class="mt-4">
                            <img src="{{ $currentImage }}" alt="" class="aspect-[4/3] w-full max-w-sm rounded-lg object-cover">
                            <figcaption class="mt-1 text-sm text-muted">{{ __('process_categories.image_current') }}</figcaption>
                        </figure>
                    @endif
                </div>

                <x-dashboard.form.switch wire:model="form.isActive" :label="__('process_categories.fields.active')" :hint="__('process_categories.hints.active')" />
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-3xl">
            <h2 class="text-xl font-bold">{{ __('process_categories.fields.languages') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('process_categories.hints.languages') }}</p>
            <div class="mt-4 space-y-6">
                <x-dashboard.form.languages :label="__('process_categories.fields.languages')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" />
                @error('form.descriptions')
                    <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                @enderror
                @foreach ($languages as $code)
                    <div wire:key="panel-{{ $code }}" @class(['hidden' => $activeLocale !== $code])>
                        <x-dashboard.form.textarea :name="'form.descriptions.'.$code" :label="__('process_categories.fields.description')" rows="6" :badge="$code === config('locales.default') ? 'required' : 'optional'"
                            dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model.live.blur="form.descriptions.{{ $code }}" />
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.process-categories.index')" target="save,form.image" />
    </form>
</div>
