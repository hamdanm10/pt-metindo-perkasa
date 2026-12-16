@php
    $isEdit = $inquiry !== null;
    $sections = __('forms.inquiry');
    $errored = $this->erroredSections();
    $pictures = count($form->images) + ($inquiry ? $inquiry->images->count() - count($form->removedImageIds) : 0);
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$isEdit ? __('inquiries.edit_title') : __('inquiries.create_title')" :description="$isEdit ? __('inquiries.edit_description') : __('inquiries.kinds.'.$kind.'.create_description')" />

    <x-dashboard.form.stepper :sections="array_column($sections, 0)" :current="$section" :errored="$errored" class="max-w-3xl" />
    <x-dashboard.form.errors class="max-w-3xl" />

    <form wire:submit="{{ $isEdit || $section === 4 ? 'save' : 'nextSection' }}" class="space-y-6" novalidate data-guard>
        <x-dashboard.form.section wire:key="section-1" :number="1" :current="$section" :title="$sections[0][0]" :help="$sections[0][1]">
            <x-dashboard.lookup-field name="form.customerId" :label="__('inquiries.kinds.'.$kind.'.owner')" badge="required">
                <livewire:lookup :source="$kind" wire:model.live="form.customerId" input-id="form-customerId" :placeholder="__('inquiries.kinds.'.$kind.'.choose_owner')" :invalid="$errors->has('form.customerId')" />
            </x-dashboard.lookup-field>
            <x-dashboard.form.textarea name="form.question" :label="__('inquiries.fields.question')" rows="4" badge="required" wire:model.live.blur="form.question" />
            <x-dashboard.field name="form.askedAt" :label="__('inquiries.fields.asked_at')" type="date" wire:model="form.askedAt" :max="now()->toDateString()" badge="optional" />
            <div class="grid gap-6 sm:grid-cols-2">
                <x-dashboard.lookup-field name="form.serviceId" :label="__('inquiries.fields.service')" badge="optional">
                    <livewire:lookup source="service" wire:model.live="form.serviceId" input-id="form-serviceId" :placeholder="__('inquiries.none')" :empty-label="__('inquiries.none')" :invalid="$errors->has('form.serviceId')" />
                </x-dashboard.lookup-field>
                <x-dashboard.lookup-field name="form.processCategoryId" :label="__('inquiries.fields.process_category')" badge="optional">
                    <livewire:lookup source="process_category" wire:model.live="form.processCategoryId" input-id="form-processCategoryId" :placeholder="__('inquiries.none')" :empty-label="__('inquiries.none')" :invalid="$errors->has('form.processCategoryId')" />
                </x-dashboard.lookup-field>
            </div>
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-2" :number="2" :current="$section" :title="$sections[1][0]" :help="$sections[1][1]">
            <div>
                <span id="answer-label" class="field-label">{{ __('inquiries.fields.answer') }}<span class="field-badge field-badge--required">{{ __('forms.required') }}</span></span>
                <div wire:ignore data-tiptap data-labelled-by="answer-label" data-input="form-answer"
                     data-dir="ltr" data-lang="{{ str_replace('_', '-', app()->getLocale()) }}"
                     data-labels="{{ json_encode(__('article_manager.editor')) }}"
                     data-content="{{ $form->answer }}"
                     class="mt-2"></div>
                <textarea id="form-answer" wire:model="form.answer" class="sr-only" tabindex="-1" aria-hidden="true"></textarea>
                @error('form.answer')
                    <p id="form-answer-error" class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-3" :number="3" :current="$section" :title="$sections[2][0]" :help="$sections[2][1]">
            <x-dashboard.form.dropzone name="uploads" :label="__('inquiries.fields.images')" :hint="__('inquiries.hints.images', ['max' => $max])" badge="optional" :also-errors="['uploads.*', 'form.images', 'form.images.*']" multiple wire:model="uploads" accept="image/jpeg,image/png,image/webp" />

            @if (($inquiry && $inquiry->images->isNotEmpty()) || $form->images !== [])
                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @if ($inquiry)
                        @foreach ($inquiry->images as $image)
                            @php $removing = in_array($image->id, $form->removedImageIds, true); @endphp
                            <li wire:key="image-{{ $image->id }}">
                                <div class="overflow-hidden rounded-lg border border-ink/10 bg-lavender {{ $removing ? 'opacity-40' : '' }}">
                                    <img src="{{ route('app.inquiry-images.show', $image) }}" alt="" loading="lazy" class="aspect-[4/3] w-full object-cover">
                                </div>
                                @if ($removing)
                                    <p class="mt-1 text-xs text-muted">{{ __('inquiries.will_be_removed') }}</p>
                                @endif
                                <button type="button" wire:click="toggleRemoveImage({{ $image->id }})" class="row-action mt-2 {{ $removing ? '' : 'row-action--danger' }}">
                                    {{ $removing ? __('inquiries.undo_remove', ['number' => $loop->iteration]) : __('inquiries.remove_picture', ['number' => $loop->iteration]) }}
                                </button>
                            </li>
                        @endforeach
                    @endif
                    @foreach ($form->images as $index => $file)
                        <li wire:key="pending-{{ $index }}-{{ $file->getFilename() }}">
                            <div class="overflow-hidden rounded-lg border border-ink/10 bg-lavender">
                                @if ($file->isPreviewable())
                                    <img src="{{ $file->temporaryUrl() }}" alt="" class="aspect-[4/3] w-full object-cover">
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-muted">{{ __('inquiries.new_picture') }}</p>
                            <button type="button" wire:click="removePending({{ $index }})" class="row-action row-action--danger mt-2">{{ __('inquiries.remove_picture', ['number' => ($inquiry?->images->count() ?? 0) + $loop->iteration]) }}</button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-4" :number="4" :current="$section" :title="$sections[3][0]" :help="$sections[3][1]">
            <x-dashboard.form.review :rows="[
                [1, __('inquiries.fields.question'), $form->question],
                [1, __('inquiries.fields.asked_at'), $form->askedAt],
                [2, __('inquiries.fields.answer'), trim(html_entity_decode(strip_tags($form->answer)))],
                [3, __('inquiries.fields.images'), $pictures > 0 ? __('forms.attachments', ['count' => $pictures]) : ''],
            ]" />
        </x-dashboard.form.section>

        <x-dashboard.form.actions :cancel="route($routes.'.index')" :section="$section" :total="4" :save-anywhere="$isEdit" target="save,uploads" />
    </form>
</div>
