@php
    $languages = config('locales.landing');
    $isEdit = $product !== null;
    $sections = __('forms.product');
    $errored = $this->erroredSections();
    $erroredLocales = collect($errors->keys())->map(fn ($key) => preg_match('/^form\.descriptions\.([a-z]+)$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
    $written = array_values(array_filter($languages, fn ($code) => trim($form->descriptions[$code] ?? '') !== ''));
    $sources = ['' => __('products.sources.none'), 'file' => __('products.sources.file'), 'url' => __('products.sources.url')];
    $on = count(array_filter($form->documentSources)) + ($form->videoSource !== '' ? 1 : 0);
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$isEdit ? __('products.edit_title') : __('products.create_title')" :description="$isEdit ? __('products.edit_description') : __('products.create_description')" />

    <x-dashboard.form.stepper :sections="array_column($sections, 0)" :current="$section" :errored="$errored" class="max-w-3xl" />
    <x-dashboard.form.errors class="max-w-3xl" />

    <form wire:submit="{{ $isEdit || $section === 5 ? 'save' : 'nextSection' }}" class="space-y-6" novalidate data-guard>
        <x-dashboard.form.section wire:key="section-1" :number="1" :current="$section" :title="$sections[0][0]" :help="$sections[0][1]">
            <x-dashboard.field name="form.name" :label="__('products.fields.name')" :hint="__('products.hints.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" />
            <x-dashboard.field name="form.price" :label="__('products.fields.price')" :hint="__('products.hints.price')" inputmode="numeric" wire:model="form.price" autocomplete="off" badge="optional" />
            <x-dashboard.form.switch wire:model="form.priceRequest" :label="__('products.fields.request_price')" :hint="__('products.hints.request_price')" />

            <div>
                <x-dashboard.form.dropzone name="form.image" :label="__('products.fields.image')" :hint="__('products.hints.image')" badge="optional" :file="$form->image?->getClientOriginalName()" wire:model="form.image" accept="image/jpeg,image/png,image/webp" />
                @if ($form->image && $form->image->isPreviewable() && ! $errors->has('form.image'))
                    <img src="{{ $form->image->temporaryUrl() }}" alt="" class="mt-4 max-h-56 w-auto max-w-full rounded-lg object-contain">
                @elseif ($currentImage)
                    <figure class="mt-4">
                        <img src="{{ $currentImage }}" alt="" class="max-h-56 w-auto max-w-full rounded-lg object-contain">
                        <figcaption class="mt-1 text-sm text-muted">{{ __('products.image_current') }}</figcaption>
                    </figure>
                    <label class="mt-1 inline-flex min-h-11 items-center gap-3 text-sm font-semibold">
                        <input type="checkbox" wire:model="form.removeImage" class="size-5 rounded border-ink/50 accent-brand-600">
                        {{ __('products.image_remove') }}
                    </label>
                @endif
            </div>

            <x-dashboard.form.switch wire:model="form.isActive" :label="__('products.fields.active')" :hint="__('products.hints.active')" />
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-2" :number="2" :current="$section" :title="$sections[1][0]" :help="$sections[1][1]">
            <p class="text-sm text-muted">{{ __('products.hints.languages') }}</p>
            <x-dashboard.form.languages :label="__('products.fields.languages')" :active="$activeLocale" :written="$written" :errored="$erroredLocales" />
            @error('form.descriptions')
                <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
            @enderror
            @foreach ($languages as $code)
                <div wire:key="panel-{{ $code }}" @class(['hidden' => $activeLocale !== $code])>
                    <x-dashboard.form.textarea :name="'form.descriptions.'.$code" :label="__('products.fields.description')" rows="6" :badge="$code === config('locales.default') ? 'required' : 'optional'"
                        dir="{{ config('locales.locales.'.$code.'.dir') }}" lang="{{ config('locales.locales.'.$code.'.html_lang') }}" wire:model.live.blur="form.descriptions.{{ $code }}" />
                </div>
            @endforeach
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-3" :number="3" :current="$section" :title="$sections[2][0]" :help="$sections[2][1]">
            <p class="text-sm text-muted">{{ __('products.hints.documents') }}</p>
            @foreach (\App\Models\Product::DOCUMENTS as $kind)
                <div wire:key="document-{{ $kind }}" class="space-y-4 rounded-lg border border-ink/15 p-4">
                    <x-dashboard.form.choice :name="'source-'.$kind" :legend="__('products.documents.'.$kind)" :options="$sources" :model="'form.documentSources.'.$kind" />
                    <x-dashboard.form.switch wire:model="form.documentRequests.{{ $kind }}" :label="__('products.fields.request')" :hint="__('products.hints.request')" />

                    @if ($form->documentSources[$kind] === 'file')
                        <x-dashboard.form.dropzone :name="'form.documentFiles.'.$kind" :label="__('products.fields.document_file')" :hint="__('products.hints.document_file')" :file="($form->documentFiles[$kind] ?? null)?->getClientOriginalName()" wire:model="form.documentFiles.{{ $kind }}" accept="application/pdf" />
                        @if ($current[$kind])
                            <p><a href="{{ $current[$kind] }}" target="_blank" rel="noopener noreferrer" class="font-semibold underline underline-offset-4">{{ __('products.file_current') }}</a></p>
                        @endif
                    @elseif ($form->documentSources[$kind] === 'url')
                        <x-dashboard.field :name="'form.documentUrls.'.$kind" :label="__('products.fields.document_url')" :hint="__('products.hints.url')" type="url" wire:model="form.documentUrls.{{ $kind }}" autocomplete="off" placeholder="https://" badge="required" />
                    @endif
                </div>
            @endforeach

            <div class="space-y-4 rounded-lg border border-ink/15 p-4">
                <p class="text-sm text-muted">{{ __('products.hints.video') }}</p>
                <x-dashboard.form.choice name="source-video" :legend="__('products.fields.video')" :options="$sources" model="form.videoSource" />
                @if ($form->videoSource === 'file')
                    <x-dashboard.form.dropzone name="form.video" :label="__('products.fields.video_file')" :hint="__('products.hints.video_file')" :file="$form->video?->getClientOriginalName()" wire:model="form.video" accept="video/mp4,video/webm" />
                    @if ($current['video'])
                        <p><a href="{{ $current['video'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold underline underline-offset-4">{{ __('products.video_current') }}</a></p>
                    @endif
                @elseif ($form->videoSource === 'url')
                    <x-dashboard.field name="form.videoUrl" :label="__('products.fields.video_url')" :hint="__('products.hints.video_url')" type="url" wire:model="form.videoUrl" autocomplete="off" placeholder="https://" badge="required" />
                @endif
            </div>
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-4" :number="4" :current="$section" :title="$sections[3][0]" :help="$sections[3][1]">
            <p class="text-sm text-muted">{{ __('products.hints.links') }}</p>
            @error('form.links')
                <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
            @enderror
            <ul class="space-y-3">
                @foreach ($form->links as $index => $link)
                    <li wire:key="link-{{ $index }}" class="space-y-4 rounded-lg border-2 border-ink/15 p-4">
                        <div class="grid gap-4 sm:grid-cols-[1fr_2fr]">
                            <x-dashboard.field :name="'form.links.'.$index.'.label'" :label="__('products.fields.link_label')" wire:model="form.links.{{ $index }}.label" autocomplete="off" />
                            <x-dashboard.field :name="'form.links.'.$index.'.url'" :label="__('products.fields.link_url')" type="url" wire:model="form.links.{{ $index }}.url" autocomplete="off" placeholder="https://" />
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="inline-flex min-h-11 items-center gap-3 font-semibold">
                                <input type="checkbox" role="switch" wire:model="form.links.{{ $index }}.active" class="switch">
                                {{ __('products.fields.link_active') }}<span class="sr-only"> {{ $index + 1 }}</span>
                            </label>
                            <button type="button" wire:click="removeLink({{ $index }})" class="row-action row-action--danger">{{ __('products.link_remove') }}<span class="sr-only"> {{ $index + 1 }}</span></button>
                        </div>
                    </li>
                @endforeach
            </ul>
            <button type="button" wire:click="addLink" class="add-row"><span class="text-xl" aria-hidden="true">+</span> {{ __('products.link_add') }}</button>
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-5" :number="5" :current="$section" :title="$sections[4][0]" :help="$sections[4][1]">
            <x-dashboard.form.review :rows="[
                [1, __('products.fields.name'), $form->name],
                [1, __('products.fields.price'), $form->price],
                [1, __('products.fields.active'), $form->isActive ? __('forms.yes') : __('forms.no')],
                [2, __('forms.written'), collect($written)->map(fn ($code) => config('locales.locales.'.$code.'.name'))->implode(', ')],
                [3, $sections[2][0], __('forms.attachments', ['count' => $on])],
                [4, __('products.fields.links'), collect($form->links)->pluck('label')->filter()->implode(', ')],
            ]" />
        </x-dashboard.form.section>

        <x-dashboard.form.actions :cancel="route('app.products.index')" :section="$section" :total="5" :save-anywhere="$isEdit" target="save,form.image,form.documentFiles,form.video" />
    </form>
</div>
