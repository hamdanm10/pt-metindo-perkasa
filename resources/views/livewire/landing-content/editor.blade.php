@php
    $shared = array_filter($fields, fn ($field) => ! $field['translatable']);
    $perLanguage = array_filter($fields, fn ($field) => $field['translatable']);
    $written = array_values(array_filter($languages, fn ($code) => collect($perLanguage)->contains(fn ($field, $key) => trim($form->values[\App\Livewire\Forms\LandingContentForm::fieldId($key)][$code] ?? '') !== '')));
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.values\.[a-z_-]+\.([a-z]{2})$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
    $labelOf = fn (string $key) => __('landing_content.fields.'.str_replace('.', '_', $key));
    $hintOf = fn (string $key) => __('landing_content.hints.'.str_replace('.', '_', $key));
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="__('landing_content.pages.'.$page.'.title')" :description="__('landing_content.pages.'.$page.'.description')" />

    <x-dashboard.flash />
    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        @if ($shared)
            <x-dashboard.card class="max-w-3xl">
                <div class="space-y-6">
                    @foreach ($shared as $key => $field)
                        @php($id = \App\Livewire\Forms\LandingContentForm::fieldId($key))
                        <x-dashboard.field :name="'form.values.'.$id.'.all'" :label="$labelOf($key)" :hint="$hintOf($key)" :type="$field['type'] === 'email' ? 'email' : 'text'" dir="ltr" maxlength="{{ $field['max'] }}" wire:model="form.values.{{ $id }}.all" autocomplete="off" badge="optional" />
                    @endforeach
                </div>
            </x-dashboard.card>
        @endif

        @if ($perLanguage)
            <x-dashboard.card class="max-w-3xl">
                <h2 class="text-xl font-bold">{{ __('landing_content.per_language') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('landing_content.hints.per_language') }}</p>
                <div class="mt-4 space-y-4">
                    <x-dashboard.form.languages :label="__('landing_content.per_language')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" :required="false" />
                    @foreach ($languages as $code)
                        <div wire:key="language-{{ $code }}" @class(['hidden' => $activeLocale !== $code, 'space-y-6'])>
                            @foreach ($perLanguage as $key => $field)
                                @php($id = \App\Livewire\Forms\LandingContentForm::fieldId($key))
                                @if ($field['type'] === 'textarea')
                                    <x-dashboard.form.textarea :name="'form.values.'.$id.'.'.$code" :label="$labelOf($key).' ('.config('locales.locales.'.$code.'.name').')'" :hint="$hintOf($key)" rows="3" maxlength="{{ $field['max'] }}"
                                        dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.values.{{ $id }}.{{ $code }}" />
                                @else
                                    <x-dashboard.field :name="'form.values.'.$id.'.'.$code" :label="$labelOf($key).' ('.config('locales.locales.'.$code.'.name').')'" :hint="$hintOf($key)" maxlength="{{ $field['max'] }}"
                                        dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.values.{{ $id }}.{{ $code }}" autocomplete="off" badge="optional" />
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </x-dashboard.card>
        @endif

        <x-dashboard.form.actions :cancel="route('app.dashboard')" />
    </form>
</div>
