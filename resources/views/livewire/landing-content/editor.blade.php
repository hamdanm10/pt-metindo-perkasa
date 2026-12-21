@php
    $shared = array_filter($fields, fn ($field) => ! $field['translatable']);
    $perLanguage = array_filter($fields, fn ($field) => $field['translatable']);
    $written = array_values(array_filter($languages, fn ($code) => collect($perLanguage)->contains(fn ($field, $key) => trim($form->values[\App\Livewire\Forms\LandingContentForm::fieldId($key)][$code] ?? '') !== '')));
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.values\.[a-z_-]+\.([a-z]{2})$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
    $texts = app(\App\Services\Landing\LandingTexts::class);
    $labelOf = fn (string $key) => $form->labelOf($key);
    $hintOf = fn (string $key) => \Illuminate\Support\Facades\Lang::has('landing_content.hints.'.str_replace('.', '_', $key)) ? __('landing_content.hints.'.str_replace('.', '_', $key)) : null;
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
                        <x-dashboard.field :name="'form.values.'.$id.'.all'" :label="$labelOf($key)" :hint="$hintOf($key)" :type="$field['type'] === 'email' ? 'email' : 'text'" dir="ltr" maxlength="{{ $field['max'] }}" wire:model="form.values.{{ $id }}.all" autocomplete="off" badge="required" />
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
                            @php($section = null)
                            @foreach ($perLanguage as $key => $field)
                                @php($id = \App\Livewire\Forms\LandingContentForm::fieldId($key))
                                @if (isset($field['section']) && $field['section'] !== $section)
                                    @php($section = $field['section'])
                                    <h3 class="border-t border-ink/15 pt-6 text-lg font-bold first:border-0 first:pt-0">{{ __('landing_content.sections.'.$section) }}</h3>
                                @endif
                                @if ($field['type'] === 'textarea')
                                    <x-dashboard.form.textarea :name="'form.values.'.$id.'.'.$code" :label="$labelOf($key).' ('.config('locales.locales.'.$code.'.name').')'" :hint="$hintOf($key)" rows="3" maxlength="{{ $field['max'] }}"
                                        dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.values.{{ $id }}.{{ $code }}" required />
                                @else
                                    <x-dashboard.field :name="'form.values.'.$id.'.'.$code" :label="$labelOf($key).' ('.config('locales.locales.'.$code.'.name').')'" :hint="$hintOf($key)" maxlength="{{ $field['max'] }}"
                                        dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model="form.values.{{ $id }}.{{ $code }}" autocomplete="off" badge="required" />
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </x-dashboard.card>
        @endif

        @if ($images)
            <x-dashboard.card class="max-w-3xl">
                <div class="space-y-8">
                    @foreach ($images as $key => $field)
                        @php($id = \App\Livewire\Forms\LandingContentForm::fieldId($key))
                        @php($current = $texts->imageUrl($key))
                        <div wire:key="image-{{ $id }}" class="space-y-4">
                            <x-dashboard.form.dropzone :name="'form.uploads.'.$id" :label="$labelOf($key)" :hint="$hintOf($key) ?? __('landing_content.hints.photo')" :badge="$current ? 'optional' : 'required'" :file="($form->uploads[$id] ?? null)?->getClientOriginalName()" wire:model="form.uploads.{{ $id }}" accept="image/jpeg,image/png,image/webp" />
                            @if (($form->uploads[$id] ?? null) && $form->uploads[$id]->isPreviewable() && ! $errors->has('form.uploads.'.$id))
                                <img src="{{ $form->uploads[$id]->temporaryUrl() }}" alt="" class="max-h-56 w-auto max-w-full rounded-lg object-contain">
                            @elseif ($current)
                                <figure>
                                    <img src="{{ $current }}" alt="" class="max-h-56 w-auto max-w-full rounded-lg object-contain">
                                    <figcaption class="mt-1 text-sm text-muted">{{ __('landing_content.photo_current') }}</figcaption>
                                </figure>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-dashboard.card>
        @endif

        <x-dashboard.form.actions :cancel="route('app.dashboard')" target="save,form.uploads" />

        @if ($lists)
            <x-dashboard.card class="max-w-3xl">
                <h2 class="text-xl font-bold">{{ __('landing_content.lists_title') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('landing_content.lists_hint') }}</p>
                <ul class="mt-4 flex flex-wrap gap-3">
                    @foreach ($lists as $route => $label)
                        <li><x-dashboard.button :href="route($route)" variant="secondary">{{ __($label) }}</x-dashboard.button></li>
                    @endforeach
                </ul>
            </x-dashboard.card>
        @endif
    </form>
</div>
