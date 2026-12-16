@php
    $written = array_values(array_filter($languages, fn ($code) => trim($form->descriptions[$code] ?? '') !== ''));
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.descriptions\.([a-z]+)$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$agent === null ? __('whatsapp_manager.create_title') : __('whatsapp_manager.edit_title')" :description="$agent === null ? __('whatsapp_manager.create_description') : __('whatsapp_manager.edit_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.field name="form.name" :label="__('whatsapp_manager.fields.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" />
                <x-dashboard.field name="form.number" :label="__('whatsapp_manager.fields.number')" wire:model.live.blur="form.number" type="tel" dir="ltr" autocomplete="off" :hint="__('whatsapp_manager.hints.number')" badge="required" />
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-3xl">
            <h2 class="text-xl font-bold">{{ __('whatsapp_manager.fields.description') }}<span class="field-badge">{{ __('forms.optional') }}</span></h2>
            <p class="mt-1 text-sm text-muted">{{ __('whatsapp_manager.hints.description') }}</p>
            <div class="mt-4 space-y-4">
                <x-dashboard.form.languages :label="__('whatsapp_manager.fields.description')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" :required="false" />
                @foreach ($languages as $code)
                    <div wire:key="description-{{ $code }}" @class(['hidden' => $activeLocale !== $code])>
                        <x-dashboard.form.textarea :name="'form.descriptions.'.$code" :label="__('whatsapp_manager.fields.description').' ('.config('locales.locales.'.$code.'.name').')'" rows="4" maxlength="500"
                            dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.descriptions.{{ $code }}" />
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.whatsapp.index')" />
    </form>
</div>
