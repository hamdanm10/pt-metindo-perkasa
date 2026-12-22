@php
    $written = array_values(array_filter($languages, fn ($code) => trim($form->descriptions[$code] ?? '') !== ''));
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.descriptions\.([a-z]+)$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$heading" :description="__('process_animations.form_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="flex aspect-[4/3] w-56 items-center justify-center overflow-hidden rounded-lg bg-lavender">
                <x-process.step-animation :name="$animation" class="size-full" />
                <span class="sr-only">{{ __('processes.animations.preview') }}</span>
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-3xl">
            <h2 class="text-xl font-bold">{{ __('process_animations.fields.title') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('process_animations.hints.title') }}</p>
            <div class="mt-4 grid gap-6 sm:grid-cols-2">
                @foreach (\App\Livewire\Forms\StepAnimationForm::TITLE_LOCALES as $code)
                    <x-dashboard.field :name="'form.titles.'.$code" :label="__('process_animations.fields.title').' ('.config('locales.locales.'.$code.'.name').')'" maxlength="{{ \App\Livewire\Forms\StepAnimationForm::MAX_TITLE }}"
                        wire:model="form.titles.{{ $code }}" autocomplete="off" :badge="$code === config('locales.default') ? 'required' : 'optional'" />
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-3xl">
            <h2 class="text-xl font-bold">{{ __('process_animations.fields.description') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('process_animations.hints.description') }}</p>
            <div class="mt-4 space-y-4">
                <x-dashboard.form.languages :label="__('process_animations.fields.description')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" />
                @foreach ($languages as $code)
                    <div wire:key="texts-{{ $code }}" @class(['hidden' => $activeLocale !== $code])>
                        <x-dashboard.field :name="'form.descriptions.'.$code" :label="__('process_animations.fields.description').' ('.config('locales.locales.'.$code.'.name').')'" maxlength="{{ \App\Livewire\Forms\StepAnimationForm::MAX }}"
                            dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.descriptions.{{ $code }}" autocomplete="off" :badge="$code === config('locales.default') ? 'required' : 'optional'" />
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.process-animations.index')" />
    </form>
</div>
