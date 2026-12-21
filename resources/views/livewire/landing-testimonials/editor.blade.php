@php
    $written = array_values(array_filter($languages, fn ($code) => trim($form->quotes[$code] ?? '') !== ''));
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.(?:quotes|roles)\.([a-z]+)$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$testimonial === null ? __('landing_lists.testimonials.create_title') : __('landing_lists.testimonials.edit_title')" :description="__('landing_lists.testimonials.form_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.select name="form.kind" :label="__('landing_lists.testimonials.fields.kind')" wire:model="form.kind" badge="required">
                    @foreach ($kinds as $kind)
                        <option value="{{ $kind }}">{{ __('landing_lists.testimonials.kinds.'.$kind) }}</option>
                    @endforeach
                </x-dashboard.select>
                <x-dashboard.field name="form.name" :label="__('landing_lists.testimonials.fields.name')" :hint="__('landing_lists.testimonials.hints.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" maxlength="100" />
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-3xl">
            <h2 class="text-xl font-bold">{{ __('landing_lists.testimonials.fields.quote') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('landing_lists.testimonials.hints.texts') }}</p>
            <div class="mt-4 space-y-4">
                <x-dashboard.form.languages :label="__('landing_lists.testimonials.fields.quote')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" />
                @foreach ($languages as $code)
                    <div wire:key="texts-{{ $code }}" @class(['hidden' => $activeLocale !== $code, 'space-y-6'])>
                        <x-dashboard.form.textarea :name="'form.quotes.'.$code" :label="__('landing_lists.testimonials.fields.quote').' ('.config('locales.locales.'.$code.'.name').')'" rows="4" maxlength="500"
                            dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.quotes.{{ $code }}" />
                        <x-dashboard.field :name="'form.roles.'.$code" :label="__('landing_lists.testimonials.fields.role').' ('.config('locales.locales.'.$code.'.name').')'" maxlength="100"
                            dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.roles.{{ $code }}" autocomplete="off" badge="optional" />
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.landing-testimonials.index')" />
    </form>
</div>
