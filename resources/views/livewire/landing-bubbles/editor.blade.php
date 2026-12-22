@php
    $written = array_values(array_filter($languages, fn ($code) => trim($form->texts[$code] ?? '') !== ''));
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.texts\.([a-z]+)$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$bubble === null ? __('landing_lists.bubbles.create_title') : __('landing_lists.bubbles.edit_title')" :description="__('landing_lists.bubbles.form_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <h2 class="text-xl font-bold">{{ __('landing_lists.bubbles.fields.text') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('landing_lists.bubbles.hints.texts') }}</p>
            <div class="mt-4 space-y-4">
                <x-dashboard.form.languages :label="__('landing_lists.bubbles.fields.text')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" />
                @foreach ($languages as $code)
                    <div wire:key="texts-{{ $code }}" @class(['hidden' => $activeLocale !== $code])>
                        <x-dashboard.field :name="'form.texts.'.$code" :label="__('landing_lists.bubbles.fields.text').' ('.config('locales.locales.'.$code.'.name').')'" maxlength="{{ \App\Livewire\Forms\LandingBubbleForm::MAX_TEXT }}"
                            dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.texts.{{ $code }}" autocomplete="off" :badge="$code === config('locales.default') ? 'required' : 'optional'" />
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-3xl">
            <x-dashboard.form.dropzone name="form.image" :label="__('landing_lists.bubbles.fields.image')" :hint="__('landing_lists.bubbles.hints.image')" badge="optional" :file="$form->image?->getClientOriginalName()" wire:model="form.image" accept="image/jpeg,image/png,image/webp,image/svg+xml" />
            @if ($form->image && $form->image->isPreviewable() && ! $errors->has('form.image'))
                <img src="{{ $form->image->temporaryUrl() }}" alt="" class="mt-4 size-16 rounded-lg border border-ink/10 bg-lavender object-contain p-2">
            @elseif ($currentImage && ! $form->removeImage)
                <figure class="mt-4">
                    <img src="{{ $currentImage }}" alt="" class="size-16 rounded-lg border border-ink/10 bg-lavender object-contain p-2">
                    <figcaption class="mt-1 text-sm text-muted">{{ __('landing_lists.bubbles.image_current') }}</figcaption>
                </figure>
            @endif
            @if ($currentImage)
                <div class="mt-4">
                    <x-dashboard.form.switch :label="__('landing_lists.bubbles.fields.remove_image')" :hint="__('landing_lists.bubbles.hints.remove_image')" wire:model.live="form.removeImage" />
                </div>
            @endif
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.landing-bubbles.index')" target="save,form.image" />
    </form>
</div>
