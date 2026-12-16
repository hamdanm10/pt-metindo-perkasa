@php
    $languages = config('locales.landing');
    $isEdit = $article !== null;
    $sections = __('forms.article');
    $errored = $this->erroredSections();
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.translations\.([a-z]+)\./', $key, $m) ? $m[1] : null)->filter()->unique()->all();
    $written = $form->activeLocales();
    $published = array_values(array_filter($languages, fn ($code) => (bool) $form->translations[$code]['published']));
    $names = fn (array $codes) => collect($codes)->map(fn ($code) => config('locales.locales.'.$code.'.name'))->implode(', ');
    $editorLabels = __('article_manager.editor');
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$isEdit ? __('article_manager.edit_title') : __('article_manager.create_title')" :description="$isEdit ? __('article_manager.edit_description') : __('article_manager.create_description')" />

    <x-dashboard.flash />

    <x-dashboard.form.stepper :sections="array_column($sections, 0)" :current="$section" :errored="$errored" class="max-w-3xl" />
    <x-dashboard.form.errors class="max-w-3xl" />

    <form wire:submit="{{ $isEdit || $section === 4 ? 'save' : 'nextSection' }}" class="space-y-6" novalidate data-guard>
        <x-dashboard.form.section wire:key="section-1" :number="1" :current="$section" :title="$sections[0][0]" :help="$sections[0][1]">
            <x-dashboard.select name="form.type" :label="__('article_manager.fields.type')" wire:model="form.type" badge="required">
                @foreach (\App\Enums\ArticleType::cases() as $case)
                    <option value="{{ $case->value }}">{{ __('article_manager.types.'.$case->value) }}</option>
                @endforeach
            </x-dashboard.select>

            <div>
                <x-dashboard.form.dropzone name="form.thumbnail" :label="__('article_manager.fields.thumbnail')" :hint="__('article_manager.hints.thumbnail')" :file="$form->thumbnail?->getClientOriginalName()" wire:model="form.thumbnail" accept="image/jpeg,image/png,image/webp" />
                @if ($form->thumbnail && $form->thumbnail->isPreviewable() && ! $errors->has('form.thumbnail'))
                    <img src="{{ $form->thumbnail->temporaryUrl() }}" alt="" class="mt-4 aspect-video w-full max-w-sm rounded-lg object-cover">
                @elseif ($currentThumbnail)
                    <figure class="mt-4">
                        <img src="{{ app(\App\Services\Articles\ThumbnailStore::class)->url($currentThumbnail) }}" alt="" class="aspect-video w-full max-w-sm rounded-lg object-cover">
                        <figcaption class="mt-1 text-sm text-muted">{{ __('article_manager.thumbnail_current') }}</figcaption>
                    </figure>
                @endif
            </div>
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-2" :number="2" :current="$section" :title="$sections[1][0]" :help="$sections[1][1]">
            <p class="text-sm text-muted">{{ __('article_manager.hints.languages') }}</p>
            <x-dashboard.form.languages :label="__('article_manager.fields.languages')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" :required="false" />
            @error('form.translations')
                <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
            @enderror

            @foreach ($languages as $code)
                @php $dir = config("locales.locales.{$code}.dir"); $lang = config("locales.locales.{$code}.html_lang"); @endphp
                <div wire:key="writing-{{ $code }}" @class(['space-y-6', 'hidden' => $activeLocale !== $code])>
                    <x-dashboard.field :name="'form.translations.'.$code.'.title'" :label="__('article_manager.fields.title')" wire:model.live.blur="form.translations.{{ $code }}.title" :placeholder="__('article_manager.placeholders.title')" :dir="$dir" :lang="$lang" />
                    <x-dashboard.field :name="'form.translations.'.$code.'.slug'" :label="__('article_manager.fields.slug')" :hint="__('article_manager.hints.slug')" wire:model="form.translations.{{ $code }}.slug" :placeholder="__('article_manager.placeholders.slug')" dir="ltr" autocapitalize="off" spellcheck="false" />
                    <x-dashboard.form.textarea :name="'form.translations.'.$code.'.excerpt'" :label="__('article_manager.fields.excerpt')" rows="3" :dir="$dir" :lang="$lang" wire:model="form.translations.{{ $code }}.excerpt" :placeholder="__('article_manager.placeholders.excerpt')" />

                    <div>
                        <span id="body-label-{{ $code }}" class="field-label">{{ __('article_manager.fields.body') }}</span>
                        <div wire:ignore data-tiptap data-labelled-by="body-label-{{ $code }}" data-input="body-{{ $code }}"
                             data-dir="{{ $dir }}" data-lang="{{ $lang }}"
                             data-labels="{{ json_encode($editorLabels) }}"
                             data-content="{{ $form->translations[$code]['body'] }}"
                             class="mt-2"></div>
                        <textarea id="body-{{ $code }}" wire:model="form.translations.{{ $code }}.body" class="sr-only" tabindex="-1" aria-hidden="true"></textarea>
                        @error('form.translations.'.$code.'.body')
                            <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            @endforeach
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-3" :number="3" :current="$section" :title="$sections[2][0]" :help="$sections[2][1]">
            <x-dashboard.form.languages :label="__('article_manager.fields.languages')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" :required="false" />

            @foreach ($languages as $code)
                @php $dir = config("locales.locales.{$code}.dir"); @endphp
                <div wire:key="publishing-{{ $code }}" @class(['space-y-6', 'hidden' => $activeLocale !== $code])>
                    <x-dashboard.field :name="'form.translations.'.$code.'.meta_title'" :label="__('article_manager.fields.meta_title')" wire:model="form.translations.{{ $code }}.meta_title" :placeholder="__('article_manager.placeholders.meta_title')" :dir="$dir" />
                    <x-dashboard.field :name="'form.translations.'.$code.'.meta_description'" :label="__('article_manager.fields.meta_description')" :hint="__('article_manager.hints.meta_description')" wire:model="form.translations.{{ $code }}.meta_description" :placeholder="__('article_manager.placeholders.meta_description')" :dir="$dir" />
                    <x-dashboard.field :name="'form.translations.'.$code.'.image_alt'" :label="__('article_manager.fields.image_alt')" wire:model="form.translations.{{ $code }}.image_alt" :placeholder="__('article_manager.placeholders.image_alt')" :dir="$dir" />
                    <x-dashboard.form.switch wire:model="form.translations.{{ $code }}.published" :label="__('article_manager.fields.published').' ('.config('locales.locales.'.$code.'.name').')'" :hint="__('article_manager.hints.published')" />
                </div>
            @endforeach
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-4" :number="4" :current="$section" :title="$sections[3][0]" :help="$sections[3][1]">
            <x-dashboard.form.review :rows="[
                [1, __('article_manager.fields.type'), __('article_manager.types.'.$form->type)],
                [2, __('forms.written'), $names($written)],
                [3, __('article_manager.status.published'), $names($published)],
            ]" />
        </x-dashboard.form.section>

        <x-dashboard.form.actions :cancel="route('app.articles.index')" :section="$section" :total="4" :save-anywhere="$isEdit" target="save,form.thumbnail" />
    </form>
</div>
