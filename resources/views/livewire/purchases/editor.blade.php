@php
    $isEdit = $purchase !== null;
    $sections = __('forms.purchase');
    $errored = $this->erroredSections();
    $pending = collect($form->files)->map(fn ($file) => $file->getClientOriginalName());
    $kept = $purchase ? $purchase->files->reject(fn ($file) => in_array($file->id, $form->removedFileIds, true))->pluck('name') : collect();
    $chosen = count(array_filter($form->items, fn ($item) => $item['productId'] !== ''));
@endphp

<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$isEdit ? __('purchases.edit_title') : __('purchases.create_title')" :description="$isEdit ? __('purchases.edit_description') : __('purchases.kinds.'.$kind.'.create_description')" />

    <x-dashboard.form.stepper :sections="array_column($sections, 0)" :current="$section" :errored="$errored" class="max-w-3xl" />
    <x-dashboard.form.errors class="max-w-3xl" />

    <form wire:submit="{{ $isEdit || $section === 4 ? 'save' : 'nextSection' }}" class="space-y-6" novalidate data-guard>
        <x-dashboard.form.section wire:key="section-1" :number="1" :current="$section" :title="$sections[0][0]" :help="$sections[0][1]">
            <x-dashboard.lookup-field name="form.buyerId" :label="__('purchases.kinds.'.$kind.'.buyer')" badge="required">
                <livewire:lookup :source="$kind" wire:model.live="form.buyerId" input-id="form-buyerId" :placeholder="__('purchases.kinds.'.$kind.'.choose_buyer')" :invalid="$errors->has('form.buyerId')" />
            </x-dashboard.lookup-field>
            <div class="grid gap-6 sm:grid-cols-2">
                <x-dashboard.field name="form.purchasedAt" :label="__('purchases.fields.purchased_at')" type="date" wire:model.live.blur="form.purchasedAt" :max="now()->toDateString()" badge="required" />
                <x-dashboard.field name="form.invoiceNumber" :label="__('purchases.fields.invoice_number')" wire:model="form.invoiceNumber" maxlength="100" badge="optional" />
            </div>
            <x-dashboard.form.textarea name="form.notes" :label="__('purchases.fields.notes')" rows="3" badge="optional" wire:model="form.notes" maxlength="2000" />
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-2" :number="2" :current="$section" :title="$sections[1][0]" :help="$sections[1][1]">
            @error('form.items')
                <p class="text-sm font-bold text-brand-700" role="alert">{{ $message }}</p>
            @enderror
            <ul class="space-y-3">
                @foreach ($form->items as $index => $item)
                    <li wire:key="item-{{ $item['key'] }}" class="rounded-lg border-2 border-ink/15 p-4">
                        <div class="grid gap-4 sm:grid-cols-[1fr_8rem]">
                            <div>
                                <x-dashboard.lookup-field :name="'form.items.'.$index.'.productId'" :label="__('purchases.fields.product')" badge="required">
                                    <livewire:lookup source="product" wire:model.live="form.items.{{ $index }}.productId" :input-id="'form-items-'.$index.'-productId'" :placeholder="__('purchases.choose_product')" :invalid="$errors->has('form.items.'.$index.'.productId')" wire:key="lookup-{{ $item['key'] }}" />
                                </x-dashboard.lookup-field>
                                @if ($item['name'] !== '' && $item['productId'] === '')
                                    <p class="mt-2 text-sm text-muted">{{ __('purchases.product_removed', ['name' => $item['name']]) }}</p>
                                @endif
                            </div>
                            <x-dashboard.field :name="'form.items.'.$index.'.quantity'" :label="__('purchases.fields.quantity')" type="number" min="1" max="999999" step="1" inputmode="numeric" wire:model="form.items.{{ $index }}.quantity" />
                        </div>
                        @if (count($form->items) > 1)
                            <button type="button" wire:click="removeItem({{ $index }})" class="row-action row-action--danger mt-3">{{ __('purchases.remove_product', ['number' => $loop->iteration]) }}</button>
                        @endif
                    </li>
                @endforeach
            </ul>
            @if (count($form->items) < $maxItems)
                <button type="button" wire:click="addItem" class="add-row"><span class="text-xl" aria-hidden="true">+</span> {{ __('purchases.add_product') }}</button>
            @endif
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-3" :number="3" :current="$section" :title="$sections[2][0]" :help="$sections[2][1]">
            <x-dashboard.form.dropzone name="uploads" :label="__('purchases.fields.files')" :hint="__('purchases.hints.files', ['max' => $maxFiles])" badge="optional" :also-errors="['uploads.*', 'form.files', 'form.files.*']" multiple wire:model="uploads" accept="application/pdf,image/jpeg,image/png" />

            @if (($purchase && $purchase->files->isNotEmpty()) || $form->files !== [])
                <ul class="divide-y divide-ink/10 rounded-lg border border-ink/15">
                    @if ($purchase)
                        @foreach ($purchase->files as $file)
                            @php $removing = in_array($file->id, $form->removedFileIds, true); @endphp
                            <li wire:key="file-{{ $file->id }}" class="flex flex-wrap items-center justify-between gap-3 p-3">
                                <span class="min-w-0 {{ $removing ? 'opacity-40' : '' }}">
                                    <span class="block truncate font-semibold" title="{{ $file->name }}">{{ $file->name }}</span>
                                    <span class="text-xs text-muted">{{ $removing ? __('purchases.will_be_removed') : \Illuminate\Support\Number::fileSize($file->size) }}</span>
                                </span>
                                <button type="button" wire:click="toggleRemoveFile({{ $file->id }})" class="row-action shrink-0 {{ $removing ? '' : 'row-action--danger' }}">
                                    {{ $removing ? __('purchases.undo_remove', ['name' => $file->name]) : __('purchases.remove_file', ['name' => $file->name]) }}
                                </button>
                            </li>
                        @endforeach
                    @endif
                    @foreach ($form->files as $index => $file)
                        <li wire:key="pending-{{ $index }}-{{ $file->getFilename() }}" class="flex flex-wrap items-center justify-between gap-3 p-3">
                            <span class="min-w-0">
                                <span class="block truncate font-semibold" title="{{ $file->getClientOriginalName() }}">{{ $file->getClientOriginalName() }}</span>
                                <span class="text-xs text-muted">{{ __('purchases.new_file') }}</span>
                            </span>
                            <button type="button" wire:click="removePending({{ $index }})" class="row-action row-action--danger shrink-0">{{ __('purchases.remove_file', ['name' => $file->getClientOriginalName()]) }}</button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-dashboard.form.section>

        <x-dashboard.form.section wire:key="section-4" :number="4" :current="$section" :title="$sections[3][0]" :help="$sections[3][1]">
            <x-dashboard.form.review :rows="[
                [1, __('purchases.fields.purchased_at'), $form->purchasedAt],
                [1, __('purchases.fields.invoice_number'), $form->invoiceNumber],
                [1, __('purchases.fields.notes'), $form->notes],
                [2, __('purchases.fields.products'), $chosen > 0 ? __('forms.attachments', ['count' => $chosen]) : ''],
                [3, __('purchases.fields.files'), $kept->concat($pending)->implode(', ')],
            ]" />
        </x-dashboard.form.section>

        <x-dashboard.form.actions :cancel="route($routes.'.index')" :section="$section" :total="4" :save-anywhere="$isEdit" target="save,uploads" />
    </form>
</div>
