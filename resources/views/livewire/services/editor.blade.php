@php
    $languages = config('locales.landing');
    $isEdit = $service !== null;
    $sections = __('forms.service');
    $errored = $this->erroredSections();
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.translations\.([a-z]+)\./', $key, $m) ? $m[1] : null)->filter()->unique()->all();
    $written = $form->activeLocales();
    $textareas = ['summary' => 3, 'description' => 6, 'included' => 6, 'fit' => 3];
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$isEdit ? __('services.edit_title') : __('services.create_title')" :description="$isEdit ? __('services.edit_description') : __('services.create_description')" />

    <x-dashboard.form.stepper :sections="array_column($sections, 0)" :current="$section" :errored="$errored" class="max-w-3xl" />
    <x-dashboard.form.errors class="max-w-3xl" />

    <form wire:submit="{{ $isEdit || $section === 3 ? 'save' : 'nextSection' }}" class="space-y-6" novalidate data-guard>
        <x-dashboard.form.section wire:key="section-1" :number="1" :current="$section" :title="$sections[0][0]" :help="$sections[0][1]">
            <x-dashboard.field name="form.name" :label="__('services.fields.name')" :hint="__('services.hints.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" />

            <div>
                <x-dashboard.form.dropzone name="form.image" :label="__('services.fields.image')" :hint="__('services.hints.image')" :badge="$currentImage ? 'optional' : 'required'" :file="$form->image?->getClientOriginalName()" wire:model="form.image" accept="image/jpeg,image/png,image/webp" />
                @if ($form->image && $form->image->isPreviewable() && ! $errors->has('form.image'))
                    <img src="{{ $form->image->temporaryUrl() }}" alt="" class="mt-4 aspect-[4/3] w-full max-w-sm rounded-lg object-cover">
                @elseif ($currentImage)
                    <figure class="mt-4">
                        <img src="{{ $currentImage }}" alt="" class="aspect-[4/3] w-full max-w-sm rounded-lg object-cover">
                        <figcaption class="mt-1 text-sm text-muted">{{ __('services.image_current') }}</figcaption>
                    </figure>
                @endif
            </div>

            <x-dashboard.form.switch wire:model="form.isActive" :label="__('services.fields.active')" :hint="__('services.hints.active')" />
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-2" :number="2" :current="$section" :title="$sections[1][0]" :help="$sections[1][1]">
            <p class="text-sm text-muted">{{ __('services.hints.languages') }}</p>
            <x-dashboard.form.languages :label="__('services.fields.languages')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" />
            @error('form.translations')
                <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
            @enderror

            @foreach ($languages as $code)
                @php $dir = config("locales.locales.{$code}.dir"); $lang = config("locales.locales.{$code}.html_lang"); @endphp
                <div wire:key="panel-{{ $code }}" @class(['space-y-6', 'hidden' => $activeLocale !== $code])>
                    <x-dashboard.field :name="'form.translations.'.$code.'.title'" :label="__('services.fields.title')" wire:model.live.blur="form.translations.{{ $code }}.title" :dir="$dir" :lang="$lang" />
                    @foreach ($textareas as $field => $rows)
                        <x-dashboard.form.textarea :name="'form.translations.'.$code.'.'.$field" :label="__('services.fields.'.$field)" :rows="$rows" :hint="\Illuminate\Support\Facades\Lang::has('services.hints.'.$field) ? __('services.hints.'.$field) : null" :dir="$dir" :lang="$lang" wire:model="form.translations.{{ $code }}.{{ $field }}" />
                    @endforeach
                </div>
            @endforeach
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-3" :number="3" :current="$section" :title="$sections[2][0]" :help="$sections[2][1]">
            <x-dashboard.form.review :rows="[
                [1, __('services.fields.name'), $form->name],
                [1, __('services.fields.active'), $form->isActive ? __('forms.yes') : __('forms.no')],
                [2, __('forms.written'), collect($written)->map(fn ($code) => config('locales.locales.'.$code.'.name'))->implode(', ')],
            ]" />
        </x-dashboard.form.section>

        <x-dashboard.form.actions :cancel="route('app.services.index')" :section="$section" :total="3" :save-anywhere="$isEdit" target="save,form.image" />
    </form>
</div>
