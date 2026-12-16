@php
    $isEdit = $history !== null;
    $sections = __('forms.history');
    $errored = $this->erroredSections();
    $pending = collect($form->files)->map(fn ($file) => $file->getClientOriginalName());
    $kept = $history ? $history->files->reject(fn ($file) => in_array($file->id, $form->removedFileIds, true))->pluck('name') : collect();
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$isEdit ? __('histories.edit_title') : __('histories.create_title')" :description="$isEdit ? __('histories.edit_description') : __('histories.kinds.'.$kind.'.create_description')" />

    <x-dashboard.form.stepper :sections="array_column($sections, 0)" :current="$section" :errored="$errored" class="max-w-3xl" />
    <x-dashboard.form.errors class="max-w-3xl" />

    <form wire:submit="{{ $isEdit || $section === 4 ? 'save' : 'nextSection' }}" class="space-y-6" novalidate data-guard>
        <x-dashboard.form.section wire:key="section-1" :number="1" :current="$section" :title="$sections[0][0]" :help="$sections[0][1]">
            <x-dashboard.lookup-field name="form.customerId" :label="__('histories.kinds.'.$kind.'.owner')" badge="required">
                <livewire:lookup :source="$kind" wire:model.live="form.customerId" input-id="form-customerId" :placeholder="__('histories.kinds.'.$kind.'.choose_owner')" :invalid="$errors->has('form.customerId')" />
            </x-dashboard.lookup-field>
            <div class="grid gap-6 sm:grid-cols-2">
                <x-dashboard.lookup-field name="form.typeId" :label="__('histories.fields.type')" badge="required">
                    <livewire:lookup source="history_type" wire:model.live="form.typeId" input-id="form-typeId" :placeholder="__('histories.choose_type')" :invalid="$errors->has('form.typeId')" />
                </x-dashboard.lookup-field>
                <x-dashboard.field name="form.occurredAt" :label="__('histories.fields.occurred_at')" type="date" wire:model.live.blur="form.occurredAt" :max="now()->toDateString()" badge="required" />
            </div>
            <x-dashboard.field name="form.title" :label="__('histories.fields.title')" wire:model.live.blur="form.title" maxlength="255" badge="required" />
            <div class="grid gap-6 sm:grid-cols-2">
                <x-dashboard.lookup-field name="form.productId" :label="__('histories.fields.product')" badge="optional">
                    <livewire:lookup source="product" wire:model.live="form.productId" input-id="form-productId" :placeholder="__('histories.none')" :empty-label="__('histories.none')" :invalid="$errors->has('form.productId')" />
                </x-dashboard.lookup-field>
                <x-dashboard.lookup-field name="form.serviceId" :label="__('histories.fields.service')" badge="optional">
                    <livewire:lookup source="service" wire:model.live="form.serviceId" input-id="form-serviceId" :placeholder="__('histories.none')" :empty-label="__('histories.none')" :invalid="$errors->has('form.serviceId')" />
                </x-dashboard.lookup-field>
            </div>
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-2" :number="2" :current="$section" :title="$sections[1][0]" :help="$sections[1][1]">
            <x-dashboard.form.textarea name="form.description" :label="__('histories.fields.description')" rows="5" badge="optional" wire:model="form.description" maxlength="5000" />

            <fieldset>
                <legend class="field-label">{{ __('histories.fields.questions') }}<span class="field-badge">{{ __('forms.optional') }}</span></legend>
                <p class="mt-1 text-sm text-muted">{{ __('histories.hints.questions') }}</p>
                @error('form.questions')
                    <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                @enderror
                <ul class="mt-3 space-y-3">
                    @foreach ($form->questions as $index => $row)
                        <li wire:key="question-{{ $row['key'] }}" class="space-y-4 rounded-lg border-2 border-ink/15 p-4">
                            @foreach (['question' => 2000, 'answer' => 5000] as $field => $max)
                                <x-dashboard.form.textarea :name="'form.questions.'.$index.'.'.$field" :label="__('histories.fields.'.$field)" :rows="$field === 'question' ? 2 : 3" badge="required" :maxlength="$max" wire:model="form.questions.{{ $index }}.{{ $field }}" />
                            @endforeach
                            <button type="button" wire:click="removeQuestion({{ $index }})" class="row-action row-action--danger">{{ __('histories.remove_question', ['number' => $loop->iteration]) }}</button>
                        </li>
                    @endforeach
                </ul>
                @if (count($form->questions) < $maxQuestions)
                    <button type="button" wire:click="addQuestion" class="add-row mt-3"><span class="text-xl" aria-hidden="true">+</span> {{ __('histories.add_question') }}</button>
                @endif
            </fieldset>
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-3" :number="3" :current="$section" :title="$sections[2][0]" :help="$sections[2][1]">
            <x-dashboard.form.dropzone name="uploads" :label="__('histories.fields.files')" :hint="__('histories.hints.files', ['max' => $maxFiles])" badge="optional" :also-errors="['uploads.*', 'form.files', 'form.files.*']" multiple wire:model="uploads" accept="image/jpeg,image/png,image/webp,application/pdf,.doc,.docx,.xls,.xlsx,video/mp4,video/webm,video/quicktime" />

            @if (($history && $history->files->isNotEmpty()) || $form->files !== [])
                <ul class="divide-y divide-ink/10 rounded-lg border border-ink/15">
                    @if ($history)
                        @foreach ($history->files as $file)
                            @php $removing = in_array($file->id, $form->removedFileIds, true); @endphp
                            <li wire:key="file-{{ $file->id }}" class="flex flex-wrap items-center justify-between gap-3 p-3">
                                <span class="min-w-0 {{ $removing ? 'opacity-40' : '' }}">
                                    <span class="block truncate font-semibold" title="{{ $file->name }}">{{ $file->name }}</span>
                                    <span class="text-xs text-muted">{{ $removing ? __('histories.will_be_removed') : \Illuminate\Support\Number::fileSize($file->size) }}</span>
                                </span>
                                <button type="button" wire:click="toggleRemoveFile({{ $file->id }})" class="row-action shrink-0 {{ $removing ? '' : 'row-action--danger' }}">
                                    {{ $removing ? __('histories.undo_remove', ['name' => $file->name]) : __('histories.remove_file', ['name' => $file->name]) }}
                                </button>
                            </li>
                        @endforeach
                    @endif
                    @foreach ($form->files as $index => $file)
                        <li wire:key="pending-{{ $index }}-{{ $file->getFilename() }}" class="flex flex-wrap items-center justify-between gap-3 p-3">
                            <span class="min-w-0">
                                <span class="block truncate font-semibold" title="{{ $file->getClientOriginalName() }}">{{ $file->getClientOriginalName() }}</span>
                                <span class="text-xs text-muted">{{ __('histories.new_file') }}</span>
                            </span>
                            <button type="button" wire:click="removePending({{ $index }})" class="row-action row-action--danger shrink-0">{{ __('histories.remove_file', ['name' => $file->getClientOriginalName()]) }}</button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-4" :number="4" :current="$section" :title="$sections[3][0]" :help="$sections[3][1]">
            <x-dashboard.form.review :rows="[
                [1, __('histories.fields.title'), $form->title],
                [1, __('histories.fields.occurred_at'), $form->occurredAt],
                [2, __('histories.fields.description'), $form->description],
                [2, __('histories.fields.questions'), collect($form->questions)->pluck('question')->filter()->implode(', ')],
                [3, __('histories.fields.files'), $kept->concat($pending)->implode(', ')],
            ]" />
        </x-dashboard.form.section>

        <x-dashboard.form.actions :cancel="route($routes.'.index')" :section="$section" :total="4" :save-anywhere="$isEdit" target="save,uploads" />
    </form>
</div>
