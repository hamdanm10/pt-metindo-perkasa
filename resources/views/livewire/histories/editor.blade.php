<div>
    <x-dashboard.page-header :title="$history === null ? __('histories.create_title') : __('histories.edit_title')" :description="$history === null ? __('histories.kinds.'.$kind.'.create_description') : __('histories.edit_description')" />

    <x-dashboard.card class="max-w-3xl">
        <form wire:submit="save" class="space-y-6" novalidate>
            <x-dashboard.lookup-field name="form.customerId" :label="__('histories.kinds.'.$kind.'.owner')" required>
                <livewire:lookup :source="$kind" wire:model="form.customerId" input-id="form-customerId" :placeholder="__('histories.kinds.'.$kind.'.choose_owner')" :invalid="$errors->has('form.customerId')" />
            </x-dashboard.lookup-field>

            <div class="grid gap-6 sm:grid-cols-2">
                <x-dashboard.lookup-field name="form.typeId" :label="__('histories.fields.type')" required>
                    <livewire:lookup source="history_type" wire:model="form.typeId" input-id="form-typeId" :placeholder="__('histories.choose_type')" :invalid="$errors->has('form.typeId')" />
                </x-dashboard.lookup-field>
                <x-dashboard.field name="form.occurredAt" :label="__('histories.fields.occurred_at')" type="date" wire:model="form.occurredAt" :max="now()->toDateString()" required />
            </div>

            <x-dashboard.field name="form.title" :label="__('histories.fields.title')" wire:model="form.title" maxlength="255" required />

            <div>
                <label for="form-description" class="field-label">{{ __('histories.fields.description') }}</label>
                <textarea id="form-description" rows="5" wire:model="form.description" maxlength="5000"
                          @error('form.description') aria-invalid="true" aria-describedby="form-description-error" @enderror
                          class="field-input"></textarea>
                @error('form.description')
                    <p id="form-description-error" class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <x-dashboard.lookup-field name="form.productId" :label="__('histories.fields.product')">
                    <livewire:lookup source="product" wire:model="form.productId" input-id="form-productId" :placeholder="__('histories.none')" :empty-label="__('histories.none')" :invalid="$errors->has('form.productId')" />
                </x-dashboard.lookup-field>
                <x-dashboard.lookup-field name="form.serviceId" :label="__('histories.fields.service')">
                    <livewire:lookup source="service" wire:model="form.serviceId" input-id="form-serviceId" :placeholder="__('histories.none')" :empty-label="__('histories.none')" :invalid="$errors->has('form.serviceId')" />
                </x-dashboard.lookup-field>
            </div>

            <fieldset>
                <legend class="field-label">{{ __('histories.fields.questions') }}</legend>
                <p class="mt-1 text-sm text-muted">{{ __('histories.hints.questions') }}</p>
                @error('form.questions')
                    <p class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                @enderror
                <ul class="mt-3 space-y-4">
                    @foreach ($form->questions as $index => $row)
                        <li wire:key="question-{{ $row['key'] }}" class="space-y-4 rounded-lg border border-ink/10 p-4">
                            @foreach (['question' => 2000, 'answer' => 5000] as $field => $max)
                                <div>
                                    <label for="form-questions-{{ $index }}-{{ $field }}" class="field-label">{{ __('histories.fields.'.$field) }}<span class="text-brand-600" aria-hidden="true"> *</span></label>
                                    <textarea id="form-questions-{{ $index }}-{{ $field }}" rows="{{ $field === 'question' ? 2 : 3 }}" maxlength="{{ $max }}" wire:model="form.questions.{{ $index }}.{{ $field }}"
                                              @error('form.questions.'.$index.'.'.$field) aria-invalid="true" aria-describedby="form-questions-{{ $index }}-{{ $field }}-error" @enderror
                                              class="field-input"></textarea>
                                    @error('form.questions.'.$index.'.'.$field)
                                        <p id="form-questions-{{ $index }}-{{ $field }}-error" class="mt-2 text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                            <button type="button" wire:click="removeQuestion({{ $index }})" class="row-action row-action--danger">{{ __('histories.remove_question', ['number' => $loop->iteration]) }}</button>
                        </li>
                    @endforeach
                </ul>
                @if (count($form->questions) < $maxQuestions)
                    <x-dashboard.button type="button" variant="secondary" class="mt-4" wire:click="addQuestion">{{ __('histories.add_question') }}</x-dashboard.button>
                @endif
            </fieldset>

            <div>
                <label for="uploads" class="field-label">{{ __('histories.fields.files') }}</label>
                <input id="uploads" type="file" multiple wire:model="uploads" accept="image/jpeg,image/png,image/webp,application/pdf,.doc,.docx,.xls,.xlsx,video/mp4,video/webm,video/quicktime"
                       @if ($errors->has('uploads.*') || $errors->has('form.files') || $errors->has('form.files.*')) aria-invalid="true" aria-describedby="uploads-error" @else aria-describedby="uploads-hint" @endif
                       class="mt-3 block w-full rounded-lg border-2 border-dashed border-ink/25 bg-white p-3 text-base file:me-4 file:min-h-10 file:cursor-pointer file:rounded-md file:border-0 file:bg-brand-600 file:px-4 file:font-bold file:text-white hover:file:bg-brand-700">
                <p id="uploads-hint" class="mt-2 text-sm text-muted">{{ __('histories.hints.files', ['max' => $maxFiles]) }}</p>
                <div id="uploads-error" role="alert">
                    @foreach ($errors->get('uploads.*') as $messages)
                        @foreach ($messages as $message)
                            <p class="mt-2 text-sm font-bold text-brand-700">{{ $message }}</p>
                        @endforeach
                    @endforeach
                    @foreach ($errors->get('form.files*') as $messages)
                        @foreach ($messages as $message)
                            <p class="mt-2 text-sm font-bold text-brand-700">{{ $message }}</p>
                        @endforeach
                    @endforeach
                </div>
                <div wire:loading wire:target="uploads" class="mt-2 text-sm text-muted">…</div>

                @if (($history && $history->files->isNotEmpty()) || $form->files !== [])
                    <ul class="mt-4 divide-y divide-ink/10 rounded-lg border border-ink/10">
                        @if ($history)
                            @foreach ($history->files as $file)
                                @php($removing = in_array($file->id, $form->removedFileIds, true))
                                <li wire:key="file-{{ $file->id }}" class="flex items-center justify-between gap-4 p-3">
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
                            <li wire:key="pending-{{ $index }}-{{ $file->getFilename() }}" class="flex items-center justify-between gap-4 p-3">
                                <span class="min-w-0">
                                    <span class="block truncate font-semibold" title="{{ $file->getClientOriginalName() }}">{{ $file->getClientOriginalName() }}</span>
                                    <span class="text-xs text-muted">{{ __('histories.new_file') }}</span>
                                </span>
                                <button type="button" wire:click="removePending({{ $index }})" class="row-action row-action--danger shrink-0">{{ __('histories.remove_file', ['name' => $file->getClientOriginalName()]) }}</button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="flex flex-wrap gap-3">
                <x-dashboard.button type="submit" wire:loading.attr="disabled" wire:target="save,uploads">{{ __('histories.save') }}</x-dashboard.button>
                <x-dashboard.button variant="secondary" :href="route($routes.'.index')">{{ __('histories.cancel') }}</x-dashboard.button>
            </div>
        </form>
    </x-dashboard.card>
</div>
