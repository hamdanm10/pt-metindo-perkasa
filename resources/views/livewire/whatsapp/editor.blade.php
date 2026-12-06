<div>
    <x-dashboard.page-header :title="$agent === null ? __('whatsapp_manager.create_title') : __('whatsapp_manager.edit_title')" :description="$agent === null ? __('whatsapp_manager.create_description') : __('whatsapp_manager.edit_description')" />

    <x-dashboard.card class="max-w-2xl">
        <form wire:submit="save" class="space-y-6" novalidate>
            <x-dashboard.field name="form.name" :label="__('whatsapp_manager.fields.name')" wire:model="form.name" autocomplete="off" required />
            <x-dashboard.field name="form.number" :label="__('whatsapp_manager.fields.number')" wire:model="form.number" type="tel" dir="ltr" autocomplete="off" :hint="__('whatsapp_manager.hints.number')" required />

            <div>
                <h2 class="text-xl font-bold">{{ __('whatsapp_manager.fields.description') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('whatsapp_manager.hints.description') }}</p>

                <nav aria-label="{{ __('whatsapp_manager.fields.description') }}" class="mt-4">
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($languages as $code)
                            <li>
                                <button type="button" wire:click="selectLocale('{{ $code }}')"
                                        @if ($activeLocale === $code) aria-current="true" @endif
                                        class="inline-flex min-h-11 items-center gap-2 rounded-lg border px-4 font-semibold {{ $activeLocale === $code ? 'border-brand-700 bg-brand-700 text-white' : 'border-ink/40 text-ink hover:border-brand-700 hover:text-brand-700' }}">
                                    {{ config("locales.locales.{$code}.name") }}
                                    @if (trim($form->descriptions[$code] ?? '') !== '')
                                        <span class="size-2 rounded-full bg-current" aria-hidden="true"></span>
                                        <span class="sr-only">{{ __('whatsapp_manager.filled') }}</span>
                                    @endif
                                    @error('form.descriptions.'.$code)
                                        <span class="font-bold" aria-hidden="true">!</span>
                                    @enderror
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                @foreach ($languages as $code)
                    <div wire:key="description-{{ $code }}" @class(['mt-4', 'hidden' => $activeLocale !== $code])>
                        <label for="form-descriptions-{{ $code }}" class="sr-only">{{ __('whatsapp_manager.fields.description') }} ({{ config("locales.locales.{$code}.name") }})</label>
                        <textarea id="form-descriptions-{{ $code }}" rows="4" maxlength="500" dir="{{ config("locales.locales.{$code}.dir") }}" lang="{{ config("locales.locales.{$code}.html_lang") }}" wire:model="form.descriptions.{{ $code }}"
                                  @error('form.descriptions.'.$code) aria-invalid="true" aria-describedby="form-descriptions-{{ $code }}-error" @enderror
                                  class="field-input"></textarea>
                        @error('form.descriptions.'.$code)
                            <p id="form-descriptions-{{ $code }}-error" class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap gap-3">
                <x-dashboard.button type="submit">{{ __('whatsapp_manager.save') }}</x-dashboard.button>
                <x-dashboard.button variant="secondary" :href="route('app.whatsapp.index')">{{ __('whatsapp_manager.cancel') }}</x-dashboard.button>
            </div>
        </form>
    </x-dashboard.card>
</div>
