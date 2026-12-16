<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$type === null ? __('history_types.create_title') : __('history_types.edit_title')" :description="$type === null ? __('history_types.create_description') : __('history_types.edit_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.field name="form.nameEn" :label="__('history_types.fields.name_en')" wire:model.live.blur="form.nameEn" maxlength="100" autocomplete="off" badge="required" />
                <x-dashboard.field name="form.nameId" :label="__('history_types.fields.name_id')" wire:model="form.nameId" maxlength="100" autocomplete="off" :hint="__('history_types.hints.name_id')" badge="optional" />
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.history-types.index')" />
    </form>
</div>
