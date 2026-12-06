@php
    $languages = config('locales.landing');
    $erroredLocales = collect($errors->keys())
        ->map(fn ($key) => preg_match('/^form\.descriptions\.([a-z]+)$/', $key, $m) ? $m[1] : null)
        ->filter()->unique()->all();
@endphp

<div class="space-y-8">
    <x-dashboard.page-header :title="$product === null ? __('products.create_title') : __('products.edit_title')" :description="$product === null ? __('products.create_description') : __('products.edit_description')" />

    <form wire:submit="save" class="space-y-8" novalidate>
        <x-dashboard.card class="max-w-2xl">
            <div class="space-y-6">
                <x-dashboard.field name="form.name" :label="__('products.fields.name')" :hint="__('products.hints.name')" wire:model="form.name" autocomplete="off" required />

                <div>
                    <label class="inline-flex min-h-11 items-center gap-3 font-semibold">
                        <input type="checkbox" wire:model="form.isActive" class="size-5 rounded border-ink/50 accent-brand-600">
                        {{ __('products.fields.active') }}
                    </label>
                    <p class="text-sm text-muted">{{ __('products.hints.active') }}</p>
                </div>

                <div>
                    <label for="form-image" class="field-label">{{ __('products.fields.image') }}</label>
                    <input id="form-image" type="file" wire:model="form.image" accept="image/jpeg,image/png,image/webp"
                           @error('form.image') aria-invalid="true" aria-describedby="form-image-error" @else aria-describedby="form-image-hint" @enderror
                           class="mt-3 block w-full rounded-lg border-2 border-dashed border-ink/25 bg-white p-3 text-base file:me-4 file:min-h-10 file:cursor-pointer file:rounded-md file:border-0 file:bg-brand-600 file:px-4 file:font-bold file:text-white hover:file:bg-brand-700">
                    <p id="form-image-hint" class="mt-2 text-sm text-muted">{{ __('products.hints.image') }}</p>
                    @error('form.image')
                        <p id="form-image-error" class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                    @enderror
                    <div wire:loading wire:target="form.image" class="mt-2 text-sm text-muted">{{ __('products.uploading') }}</div>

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

                <x-dashboard.field name="form.price" :label="__('products.fields.price')" :hint="__('products.hints.price')" inputmode="numeric" wire:model="form.price" autocomplete="off" />
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-2xl">
            <h2 class="text-xl font-bold">{{ __('products.fields.documents') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('products.hints.documents') }}</p>

            <div class="mt-4 space-y-6">
                @foreach (\App\Models\Product::DOCUMENTS as $kind)
                    <fieldset wire:key="document-{{ $kind }}" class="rounded-lg border border-ink/15 p-4">
                        <legend class="px-1 text-base font-bold">{{ __("products.documents.{$kind}") }}</legend>
                        <div class="flex flex-wrap gap-x-6">
                            @foreach (['' => 'none', 'file' => 'file', 'url' => 'url'] as $value => $label)
                                <label class="inline-flex min-h-11 items-center gap-3 font-semibold">
                                    <input type="radio" name="source-{{ $kind }}" value="{{ $value }}" wire:model.live="form.documentSources.{{ $kind }}" class="size-5 border-ink/50 accent-brand-600">
                                    {{ __('products.sources.'.$label) }}
                                </label>
                            @endforeach
                        </div>

                        @if ($form->documentSources[$kind] === 'file')
                            <div class="mt-3">
                                <label for="form-file-{{ $kind }}" class="field-label">{{ __('products.fields.document_file') }}</label>
                                <input id="form-file-{{ $kind }}" type="file" wire:model="form.documentFiles.{{ $kind }}" accept="application/pdf"
                                       @error('form.documentFiles.'.$kind) aria-invalid="true" aria-describedby="form-file-{{ $kind }}-error" @else aria-describedby="form-file-{{ $kind }}-hint" @enderror
                                       class="mt-3 block w-full rounded-lg border-2 border-dashed border-ink/25 bg-white p-3 text-base file:me-4 file:min-h-10 file:cursor-pointer file:rounded-md file:border-0 file:bg-brand-600 file:px-4 file:font-bold file:text-white hover:file:bg-brand-700">
                                <p id="form-file-{{ $kind }}-hint" class="mt-2 text-sm text-muted">{{ __('products.hints.document_file') }}</p>
                                @error('form.documentFiles.'.$kind)
                                    <p id="form-file-{{ $kind }}-error" class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                                @enderror
                                <div wire:loading wire:target="form.documentFiles.{{ $kind }}" class="mt-2 text-sm text-muted">{{ __('products.uploading') }}</div>

                                @if ($current[$kind])
                                    <p class="mt-3 text-sm"><a href="{{ $current[$kind] }}" target="_blank" rel="noopener noreferrer" class="font-semibold underline underline-offset-4">{{ __('products.file_current') }}</a></p>
                                @endif
                            </div>
                        @elseif ($form->documentSources[$kind] === 'url')
                            <div class="mt-3">
                                <x-dashboard.field :name="'form.documentUrls.'.$kind" :label="__('products.fields.document_url')" :hint="__('products.hints.url')" type="url" wire:model="form.documentUrls.{{ $kind }}" autocomplete="off" />
                            </div>
                        @endif
                    </fieldset>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="max-w-2xl">
            <h2 class="text-xl font-bold">{{ __('products.fields.video') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('products.hints.video') }}</p>

            <fieldset class="mt-4">
                <legend class="sr-only">{{ __('products.fields.video') }}</legend>
                <div class="flex flex-wrap gap-x-6">
                    @foreach (['' => 'none', 'file' => 'file', 'url' => 'url'] as $value => $label)
                        <label class="inline-flex min-h-11 items-center gap-3 font-semibold">
                            <input type="radio" name="source-video" value="{{ $value }}" wire:model.live="form.videoSource" class="size-5 border-ink/50 accent-brand-600">
                            {{ __('products.sources.'.$label) }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            @if ($form->videoSource === 'file')
                <div class="mt-3">
                    <label for="form-video" class="field-label">{{ __('products.fields.video_file') }}</label>
                    <input id="form-video" type="file" wire:model="form.video" accept="video/mp4,video/webm"
                           @error('form.video') aria-invalid="true" aria-describedby="form-video-error" @else aria-describedby="form-video-hint" @enderror
                           class="mt-3 block w-full rounded-lg border-2 border-dashed border-ink/25 bg-white p-3 text-base file:me-4 file:min-h-10 file:cursor-pointer file:rounded-md file:border-0 file:bg-brand-600 file:px-4 file:font-bold file:text-white hover:file:bg-brand-700">
                    <p id="form-video-hint" class="mt-2 text-sm text-muted">{{ __('products.hints.video_file') }}</p>
                    @error('form.video')
                        <p id="form-video-error" class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                    @enderror
                    <div wire:loading wire:target="form.video" class="mt-2 text-sm text-muted">{{ __('products.uploading') }}</div>

                    @if ($current['video'])
                        <p class="mt-3 text-sm"><a href="{{ $current['video'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold underline underline-offset-4">{{ __('products.video_current') }}</a></p>
                    @endif
                </div>
            @elseif ($form->videoSource === 'url')
                <div class="mt-3">
                    <x-dashboard.field name="form.videoUrl" :label="__('products.fields.video_url')" :hint="__('products.hints.video_url')" type="url" wire:model="form.videoUrl" autocomplete="off" />
                </div>
            @endif
        </x-dashboard.card>

        <x-dashboard.card class="max-w-2xl">
            <h2 class="text-xl font-bold">{{ __('products.fields.links') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('products.hints.links') }}</p>

            <div class="mt-3">
                <label class="inline-flex min-h-11 items-center gap-3 font-semibold">
                    <input type="checkbox" wire:model="form.showShopLinks" class="size-5 rounded border-ink/50 accent-brand-600">
                    {{ __('products.fields.show_shop_links') }}
                </label>
                <p class="text-sm text-muted">{{ __('products.hints.show_shop_links') }}</p>
            </div>

            @error('form.links')
                <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
            @enderror

            <ul class="mt-4 space-y-4">
                @foreach ($form->links as $index => $link)
                    <li wire:key="link-{{ $index }}" class="grid gap-3 sm:grid-cols-[1fr_2fr_auto] sm:items-start">
                        <x-dashboard.field :name="'form.links.'.$index.'.label'" :label="__('products.fields.link_label')" wire:model="form.links.{{ $index }}.label" autocomplete="off" />
                        <x-dashboard.field :name="'form.links.'.$index.'.url'" :label="__('products.fields.link_url')" type="url" wire:model="form.links.{{ $index }}.url" autocomplete="off" />
                        <div class="sm:pt-8">
                            <button type="button" wire:click="removeLink({{ $index }})" class="row-action">{{ __('products.link_remove') }}<span class="sr-only"> {{ $index + 1 }}</span></button>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4">
                <x-dashboard.button type="button" variant="secondary" wire:click="addLink">{{ __('products.link_add') }}</x-dashboard.button>
            </div>
        </x-dashboard.card>

        <x-dashboard.card>
            <h2 class="text-xl font-bold">{{ __('products.fields.languages') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('products.hints.languages') }}</p>
            @error('form.descriptions')
                <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
            @enderror

            <nav aria-label="{{ __('products.fields.languages') }}" class="mt-4">
                <ul class="flex flex-wrap gap-2">
                    @foreach ($languages as $code)
                        <li>
                            <button type="button" wire:click="selectLocale('{{ $code }}')"
                                    @if ($activeLocale === $code) aria-current="true" @endif
                                    class="inline-flex min-h-11 items-center gap-2 rounded-lg border px-4 font-semibold {{ $activeLocale === $code ? 'border-brand-700 bg-brand-700 text-white' : 'border-ink/40 text-ink hover:border-brand-700 hover:text-brand-700' }}">
                                {{ config("locales.locales.{$code}.name") }}
                                @if (in_array($code, $erroredLocales, true))
                                    <span class="font-bold" aria-hidden="true">!</span>
                                @endif
                            </button>
                        </li>
                    @endforeach
                </ul>
            </nav>

            @foreach ($languages as $code)
                @php
                    $dir = config("locales.locales.{$code}.dir");
                    $lang = config("locales.locales.{$code}.html_lang");
                @endphp
                <div wire:key="panel-{{ $code }}" @class(['mt-6 max-w-2xl', 'hidden' => $activeLocale !== $code])>
                    <label for="form-descriptions-{{ $code }}" class="field-label">{{ __('products.fields.description') }}</label>
                    <textarea id="form-descriptions-{{ $code }}" rows="6" dir="{{ $dir }}" lang="{{ $lang }}" wire:model="form.descriptions.{{ $code }}"
                              @error('form.descriptions.'.$code) aria-invalid="true" @enderror
                              class="field-input"></textarea>
                    @error('form.descriptions.'.$code)
                        <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </x-dashboard.card>

        <div class="flex flex-wrap gap-3">
            <x-dashboard.button type="submit" wire:loading.attr="disabled" wire:target="save,form.image,form.documentFiles,form.video">{{ __('products.save') }}</x-dashboard.button>
            <x-dashboard.button variant="secondary" :href="route('app.products.index')">{{ __('products.cancel') }}</x-dashboard.button>
        </div>
    </form>
</div>
