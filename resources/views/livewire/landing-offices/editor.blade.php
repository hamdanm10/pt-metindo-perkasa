@php
    $written = array_values(array_filter($languages, fn ($code) => trim($form->descriptions[$code] ?? '') !== ''));
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.descriptions\.([a-z]+)$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$office === null ? __('landing_lists.offices.create_title') : __('landing_lists.offices.edit_title')" :description="__('landing_lists.offices.form_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.field name="form.city" :label="__('landing_lists.offices.fields.city')" :hint="__('landing_lists.offices.hints.city')" wire:model.live.blur="form.city" autocomplete="off" badge="required" maxlength="100" />
                <x-dashboard.field name="form.name" :label="__('landing_lists.offices.fields.name')" :hint="__('landing_lists.offices.hints.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" maxlength="150" />
                <div class="grid gap-6 sm:grid-cols-2">
                    <x-dashboard.field name="form.latitude" :label="__('landing_lists.offices.fields.latitude')" :hint="__('landing_lists.offices.hints.latitude')" inputmode="decimal" dir="ltr" wire:model.live.blur="form.latitude" autocomplete="off" badge="required" />
                    <x-dashboard.field name="form.longitude" :label="__('landing_lists.offices.fields.longitude')" :hint="__('landing_lists.offices.hints.longitude')" inputmode="decimal" dir="ltr" wire:model.live.blur="form.longitude" autocomplete="off" badge="required" />
                </div>
                <p class="text-sm text-muted">{{ __('landing_lists.offices.hints.coordinates') }}</p>
                <x-dashboard.select name="form.timezone" :label="__('landing_lists.offices.fields.timezone')" wire:model="form.timezone" badge="required">
                    @foreach ($timezones as $zone)
                        <option value="{{ $zone }}">{{ __('landing_lists.offices.timezones.'.$zone) }}</option>
                    @endforeach
                </x-dashboard.select>
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-3xl">
            <h2 class="text-xl font-bold">{{ __('landing_lists.offices.fields.description') }}<span class="field-badge">{{ __('forms.optional') }}</span></h2>
            <p class="mt-1 text-sm text-muted">{{ __('landing_lists.offices.hints.description') }}</p>
            <div class="mt-4 space-y-4">
                <x-dashboard.form.languages :label="__('landing_lists.offices.fields.description')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" :required="false" />
                @foreach ($languages as $code)
                    <div wire:key="description-{{ $code }}" @class(['hidden' => $activeLocale !== $code])>
                        <x-dashboard.field :name="'form.descriptions.'.$code" :label="__('landing_lists.offices.fields.description').' ('.config('locales.locales.'.$code.'.name').')'" maxlength="200"
                            dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.descriptions.{{ $code }}" autocomplete="off" />
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.landing-offices.index')" />
    </form>
</div>
