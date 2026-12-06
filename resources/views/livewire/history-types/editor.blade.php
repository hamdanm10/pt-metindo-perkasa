<div>
    <x-dashboard.page-header :title="$type === null ? __('history_types.create_title') : __('history_types.edit_title')" :description="$type === null ? __('history_types.create_description') : __('history_types.edit_description')" />

    <x-dashboard.card class="max-w-2xl">
        <form wire:submit="save" class="space-y-6" novalidate>
            <x-dashboard.field name="form.nameEn" :label="__('history_types.fields.name_en')" wire:model="form.nameEn" maxlength="100" autocomplete="off" required />
            <x-dashboard.field name="form.nameId" :label="__('history_types.fields.name_id')" wire:model="form.nameId" maxlength="100" autocomplete="off" :hint="__('history_types.hints.name_id')" />

            <div class="flex flex-wrap gap-3">
                <x-dashboard.button type="submit">{{ __('history_types.save') }}</x-dashboard.button>
                <x-dashboard.button variant="secondary" :href="route('app.history-types.index')">{{ __('history_types.cancel') }}</x-dashboard.button>
            </div>
        </form>
    </x-dashboard.card>
</div>
