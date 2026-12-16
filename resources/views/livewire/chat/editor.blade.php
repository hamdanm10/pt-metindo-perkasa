@php
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.translations\.([a-z]+)\./', $key, $m) ? $m[1] : null)->filter()->unique()->all();
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$entry === null ? __('chat_manager.create_title') : __('chat_manager.edit_title')" :description="$entry === null ? __('chat_manager.create_description') : __('chat_manager.edit_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            @if ($parentLabel !== null)
                <p class="mb-6 rounded-lg bg-lavender px-4 py-3 text-sm"><span class="font-bold text-muted">{{ __('chat_manager.follows') }}</span> <span class="font-semibold">{{ $parentLabel }}</span></p>
            @endif

            <h2 class="text-xl font-bold">{{ __('chat_manager.fields.languages') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('chat_manager.hints.languages') }}</p>
            <div class="mt-4 space-y-6">
                <x-dashboard.form.languages :label="__('chat_manager.fields.languages')" :active="$activeLocale" :written="$form->activeLocales()" :errored="$erroredLocales" :required="false" />
                @error('form.translations')
                    <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                @enderror

                @foreach ($languages as $code)
                    @php $dir = config("locales.locales.{$code}.dir"); $lang = config("locales.locales.{$code}.html_lang"); @endphp
                    <div wire:key="panel-{{ $code }}" @class(['space-y-6', 'hidden' => $activeLocale !== $code])>
                        <x-dashboard.field :name="'form.translations.'.$code.'.question'" :label="__('chat_manager.fields.question')" wire:model.live.blur="form.translations.{{ $code }}.question" :dir="$dir" :lang="$lang" autocomplete="off" />
                        <x-dashboard.form.textarea :name="'form.translations.'.$code.'.answer'" :label="__('chat_manager.fields.answer')" rows="5" :dir="$dir" :lang="$lang" wire:model="form.translations.{{ $code }}.answer" />
                        <div class="grid gap-6 sm:grid-cols-2">
                            <x-dashboard.field :name="'form.translations.'.$code.'.link_label'" :label="__('chat_manager.fields.link_label')" wire:model="form.translations.{{ $code }}.link_label" :dir="$dir" :lang="$lang" autocomplete="off" badge="optional" />
                            <x-dashboard.field :name="'form.translations.'.$code.'.link_url'" :label="__('chat_manager.fields.link_url')" wire:model="form.translations.{{ $code }}.link_url" dir="ltr" autocomplete="off" :hint="__('chat_manager.hints.link_url')" badge="optional" />
                        </div>
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.chat.index')" />
    </form>
</div>
