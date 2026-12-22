@php
    $languages = config('locales.landing');
    $defaultLocale = config('locales.default');
    $stepCount = count($form->steps);
    $sections = __('processes.sections');
    $titles = __('processes.section_titles');
    $help = __('processes.section_help');
    $keys = collect($errors->keys());
    $erroredSections = $keys->map(fn ($key) => preg_match('/^form\.(steps\.\d+\.)?descriptions/', $key) ? 3 : (str_starts_with($key, 'form.steps') ? 2 : (str_starts_with($key, 'form.video') ? 4 : 1)))->unique()->values()->all();
    $erroredLocales = $keys->map(fn ($key) => preg_match('/descriptions\.([a-z]+)$/', $key, $m) ? $m[1] : null)->filter()->unique()->all();
    $isEdit = $process !== null;
    $isLast = $section === count($sections);
    $written = array_values(array_filter($languages, fn ($code) => trim($form->descriptions[$code] ?? '') !== ''));
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$isEdit ? __('processes.edit_title') : __('processes.create_title')" :description="$isEdit ? __('processes.edit_description') : __('processes.create_description')" />

    <x-dashboard.form.stepper :sections="$sections" :current="$section" :errored="$erroredSections" class="max-w-3xl" />
    <x-dashboard.form.errors class="max-w-3xl" />

    <form wire:submit="{{ $isEdit || $isLast ? 'save' : 'nextSection' }}" class="space-y-6" novalidate data-guard>
        @foreach (range(1, 5) as $number)
            <x-dashboard.card wire:key="section-{{ $number }}" :class="$section === $number ? 'max-w-3xl' : 'hidden'">
                <h2 class="text-2xl font-bold outline-none" tabindex="-1" @if ($section === $number) data-section-heading @endif>{{ $titles[$number - 1] }}</h2>
                <p class="mt-1 text-muted">{{ $help[$number - 1] }}</p>

                <div class="mt-6 space-y-6">
                    @if ($number === 1)
                        <x-dashboard.field name="form.name" :label="__('processes.fields.name')" :hint="__('processes.hints.name')" :placeholder="__('processes.name_example')" wire:model.live.blur="form.name" autocomplete="off" badge="required" />

                        <x-dashboard.lookup-field name="form.processCategoryId" :label="__('processes.fields.category')" badge="required">
                            <livewire:lookup source="process_category" wire:model="form.processCategoryId" input-id="form-processCategoryId" :placeholder="__('processes.choose_category')" :invalid="$errors->has('form.processCategoryId')" />
                        </x-dashboard.lookup-field>

                        <x-dashboard.form.switch wire:model="form.isActive" :label="__('processes.fields.active')" :hint="__('processes.hints.active')" />
                    @elseif ($number === 2)
                        <p class="text-sm text-muted">{{ __('processes.hints.steps') }}</p>

                        @if ($stepCount === 0)
                            <p class="rounded-lg border-2 border-dashed border-ink/25 p-5 text-center text-muted">{{ __('processes.steps_empty') }}</p>
                        @endif

                        <ol class="space-y-3">
                            @foreach ($form->steps as $index => $step)
                                @php $open = $openStep === $index; @endphp
                                <li wire:key="step-{{ $index }}" class="rounded-lg border-2 {{ $errors->has('form.steps.'.$index.'.*') ? 'border-brand-600' : ($open ? 'border-ink' : 'border-ink/15') }}">
                                    <div class="flex flex-wrap items-center gap-3 p-3">
                                        <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-extrabold text-white" aria-hidden="true">{{ $index + 1 }}</span>
                                        <button type="button" wire:click="toggleStep({{ $index }})" aria-expanded="{{ $open ? 'true' : 'false' }}" class="min-h-11 min-w-0 flex-1 basis-40 text-start">
                                            <span class="block truncate font-bold">{{ $step['name'] !== '' ? $step['name'] : __('processes.step_untitled') }}</span>
                                            <span class="block text-sm text-muted">{{ __('processes.step_count', ['count' => count($step['products'])]) }} · <span class="font-semibold text-brand-700">{{ $open ? __('processes.step_close') : __('processes.step_open') }}</span></span>
                                        </button>
                                        <div class="ms-auto flex gap-1">
                                            <button type="button" wire:click="moveStep({{ $index }}, true)" @disabled($index === 0) class="row-action disabled:cursor-not-allowed disabled:opacity-30" title="{{ __('processes.move_up') }}"><span aria-hidden="true">↑</span><span class="sr-only">{{ __('processes.move_up') }} {{ $index + 1 }}</span></button>
                                            <button type="button" wire:click="moveStep({{ $index }}, false)" @disabled($index === $stepCount - 1) class="row-action disabled:cursor-not-allowed disabled:opacity-30" title="{{ __('processes.move_down') }}"><span aria-hidden="true">↓</span><span class="sr-only">{{ __('processes.move_down') }} {{ $index + 1 }}</span></button>
                                            <button type="button" wire:click="removeStep({{ $index }})" data-confirm="{{ __('processes.confirm_step', ['number' => $index + 1]) }}" data-confirm-label="{{ __('processes.step_remove') }}" class="row-action row-action--danger">{{ __('processes.step_remove') }}<span class="sr-only"> {{ $index + 1 }}</span></button>
                                        </div>
                                    </div>

                                    <div @class(['space-y-5 border-t border-ink/10 p-4', 'hidden' => ! $open])>
                                        <x-dashboard.field :name="'form.steps.'.$index.'.name'" :label="__('processes.fields.step_name')" wire:model.live.blur="form.steps.{{ $index }}.name" autocomplete="off" badge="required" />

                                        <div>
                                            <p class="field-label">{{ __('processes.fields.step_products') }}<span class="field-badge">{{ __('forms.optional') }}</span></p>
                                            @if ($step['products'] !== [])
                                                <ul class="mt-2 flex flex-wrap gap-2">
                                                    @foreach ($step['products'] as $productId)
                                                        <li wire:key="step-{{ $index }}-product-{{ $productId }}">
                                                            <span class="inline-flex min-h-11 items-center gap-1 rounded-lg bg-lavender ps-3 text-sm font-semibold">
                                                                {{ $productNames[$productId] ?? '#'.$productId }}
                                                                <button type="button" wire:click="removeProduct({{ $index }}, {{ $productId }})" class="inline-flex size-11 items-center justify-center text-lg text-brand-700">
                                                                    <span aria-hidden="true">×</span><span class="sr-only">{{ __('processes.product_remove', ['name' => $productNames[$productId] ?? '#'.$productId]) }}</span>
                                                                </button>
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            @foreach (['form.steps.'.$index.'.products', 'form.steps.'.$index.'.products.*'] as $key)
                                                @error($key)
                                                    <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                                                @enderror
                                            @endforeach
                                            <div class="mt-2">
                                                <livewire:lookup source="product" wire:model.live="picker.{{ $index }}" :input-id="'picker-'.$index" :placeholder="__('processes.add_product')" :invalid="false" wire:key="picker-{{ $index }}-{{ count($step['products']) }}" />
                                            </div>
                                        </div>

                                        <div class="grid items-end gap-4 sm:grid-cols-[1fr_11rem]">
                                            <x-dashboard.select :name="'form.steps.'.$index.'.animation'" :label="__('processes.fields.step_animation')" wire:model.live="form.steps.{{ $index }}.animation" badge="optional">
                                                <option value="">{{ __('processes.animations.none') }}</option>
                                                @foreach (\App\Enums\StepAnimation::cases() as $animation)
                                                    <option value="{{ $animation->value }}">{{ $animationTitles[$animation->value] }}</option>
                                                @endforeach
                                            </x-dashboard.select>
                                            <div class="flex aspect-[4/3] w-44 items-center justify-center overflow-hidden rounded-lg bg-lavender" wire:key="step-{{ $index }}-preview-{{ $step['animation'] }}">
                                                @if ($step['animation'] !== '')
                                                    <x-process.step-animation :name="$step['animation']" class="size-full" />
                                                    <span class="sr-only">{{ __('processes.animations.preview') }}</span>
                                                @else
                                                    <span class="px-2 text-center text-xs text-muted">{{ __('processes.animations.none_preview') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if ($step['animation'] !== '' && isset($animationTexts[$step['animation']]))
                                            <p class="text-sm text-muted">{{ $animationTexts[$step['animation']] }} <a href="{{ route('app.process-animations.edit', $step['animation']) }}" class="font-semibold underline underline-offset-2" target="_blank" rel="noopener">{{ __('process_animations.edit') }}</a></p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                        @error('form.steps')
                            <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                        @enderror

                        <button type="button" wire:click="addStep" class="flex min-h-14 w-full items-center justify-center gap-2 rounded-lg border-2 border-dashed border-ink/30 font-bold hover:border-brand-600 hover:bg-brand-50 hover:text-brand-700">
                            <span class="text-xl" aria-hidden="true">+</span> {{ __('processes.step_add') }}
                        </button>
                    @elseif ($number === 3)
                        <p class="text-sm text-muted">{{ __('processes.hints.languages') }}</p>

                        <nav aria-label="{{ __('processes.fields.languages') }}">
                            <ul class="flex flex-wrap gap-2">
                                @foreach ($languages as $code)
                                    @php $filled = in_array($code, $written, true); @endphp
                                    <li>
                                        <button type="button" wire:click="selectLocale('{{ $code }}')" @if ($activeLocale === $code) aria-current="true" @endif
                                                class="flex min-h-14 flex-col items-start justify-center rounded-lg border-2 px-4 {{ $activeLocale === $code ? 'border-ink bg-ink text-white' : (in_array($code, $erroredLocales, true) ? 'border-brand-600' : 'border-ink/20 hover:border-ink') }}">
                                            <span class="font-bold">{{ config("locales.locales.{$code}.name") }}</span>
                                            <span class="text-xs font-semibold opacity-80">
                                                @if ($filled) ✓ {{ __('processes.language_filled') }} @elseif ($code === $defaultLocale) {{ __('processes.required_language') }} @else {{ __('processes.language_empty') }} @endif
                                            </span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                        @error('form.descriptions')
                            <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                        @enderror

                        @foreach ($languages as $code)
                            @php
                                $dir = config("locales.locales.{$code}.dir");
                                $lang = config("locales.locales.{$code}.html_lang");
                            @endphp
                            <div wire:key="panel-{{ $code }}" @class(['space-y-6', 'hidden' => $activeLocale !== $code])>
                                <div>
                                    <label for="form-descriptions-{{ $code }}" class="field-label">{{ __('processes.fields.description') }}<span class="field-badge {{ $code === $defaultLocale ? 'field-badge--required' : '' }}">{{ $code === $defaultLocale ? __('forms.required') : __('forms.optional') }}</span></label>
                                    <textarea id="form-descriptions-{{ $code }}" rows="6" dir="{{ $dir }}" lang="{{ $lang }}" wire:model.live.blur="form.descriptions.{{ $code }}"
                                              @error('form.descriptions.'.$code) aria-invalid="true" @enderror class="field-input"></textarea>
                                    @error('form.descriptions.'.$code)
                                        <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>

                                @foreach ($form->steps as $index => $step)
                                    <div wire:key="step-text-{{ $code }}-{{ $index }}">
                                        <label for="form-steps-{{ $index }}-{{ $code }}" class="field-label">{{ __('processes.fields.step_description') }} {{ $index + 1 }}@if ($step['name'] !== ''): {{ $step['name'] }}@endif<span class="field-badge">{{ __('forms.optional') }}</span></label>
                                        <textarea id="form-steps-{{ $index }}-{{ $code }}" rows="2" dir="{{ $dir }}" lang="{{ $lang }}" wire:model="form.steps.{{ $index }}.descriptions.{{ $code }}"
                                                  @error('form.steps.'.$index.'.descriptions.'.$code) aria-invalid="true" @enderror class="field-input min-h-0!"></textarea>
                                        @error('form.steps.'.$index.'.descriptions.'.$code)
                                            <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @elseif ($number === 4)
                        <fieldset>
                            <legend class="sr-only">{{ __('processes.fields.video') }}</legend>
                            <div class="grid gap-3 sm:grid-cols-3">
                                @foreach (['' => 'video_none', 'file' => 'video_file', 'url' => 'video_url'] as $value => $label)
                                    <label class="flex min-h-16 cursor-pointer items-center gap-3 rounded-lg border-2 border-ink/20 px-4 font-bold has-checked:border-brand-600 has-checked:bg-brand-50">
                                        <input type="radio" name="video-source" value="{{ $value }}" wire:model.live="form.videoSource" class="size-5 accent-brand-600">
                                        {{ __('processes.video_sources.'.$label) }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <p class="text-sm text-muted">{{ __('processes.hints.video') }}</p>

                        @if ($form->videoSource === 'file')
                            <x-dashboard.form.dropzone name="form.video" :label="__('processes.fields.video_file')" :hint="__('processes.hints.video_file')" :file="$form->video?->getClientOriginalName()" wire:model="form.video" accept="video/mp4,video/webm" />
                            <p wire:loading wire:target="form.video" class="font-semibold">{{ __('processes.video_uploading') }}</p>
                            @if ($currentVideo)
                                <p><a href="{{ $currentVideo }}" target="_blank" rel="noopener noreferrer" class="font-semibold underline underline-offset-4">{{ __('processes.video_current') }}</a></p>
                            @endif
                        @elseif ($form->videoSource === 'url')
                            <x-dashboard.field name="form.videoUrl" :label="__('processes.fields.video_url')" :hint="__('processes.hints.video_url')" type="url" wire:model="form.videoUrl" autocomplete="off" placeholder="https://www.youtube.com/watch?v=…" badge="required" />
                        @endif
                    @else
                        <dl class="divide-y divide-ink/10">
                            @foreach ([
                                [1, __('processes.fields.name'), $form->name !== '' ? $form->name : __('processes.review_empty')],
                                [1, __('processes.fields.category'), $categoryName ?? __('processes.review_empty')],
                                [1, __('processes.status'), $form->isActive ? __('processes.active') : __('processes.inactive')],
                                [2, __('processes.fields.steps'), __('processes.review_steps', ['count' => $stepCount]).($stepCount > 0 ? ': '.collect($form->steps)->map(fn ($step) => $step['name'] !== '' ? $step['name'] : __('processes.step_untitled'))->implode(', ') : '')],
                                [3, __('processes.review_languages'), $written !== [] ? collect($written)->map(fn ($code) => config("locales.locales.{$code}.name"))->implode(', ') : __('processes.review_empty')],
                                [4, __('processes.fields.video'), __('processes.video_sources.'.['' => 'video_none', 'file' => 'video_file', 'url' => 'video_url'][$form->videoSource])],
                            ] as [$target, $label, $value])
                                <div class="grid gap-1 py-3 sm:grid-cols-[12rem_1fr_auto] sm:items-center sm:gap-4">
                                    <dt class="text-sm font-bold text-muted">{{ $label }}</dt>
                                    <dd class="font-semibold">{{ $value }}</dd>
                                    <dd><button type="button" wire:click="goToSection({{ $target }})" class="row-action">{{ __('forms.change') }}<span class="sr-only"> {{ $label }}</span></button></dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </x-dashboard.card>
        @endforeach

        <x-dashboard.form.actions :cancel="route('app.processes.index')" :section="$section" :total="5" :save-anywhere="$isEdit" target="save,form.video" />
    </form>
</div>
