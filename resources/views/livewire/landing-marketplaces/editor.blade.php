<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$store === null ? __('landing_lists.marketplaces.create_title') : __('landing_lists.marketplaces.edit_title')" :description="__('landing_lists.marketplaces.form_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.field name="form.name" :label="__('landing_lists.marketplaces.fields.name')" :hint="__('landing_lists.marketplaces.hints.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" maxlength="100" />
                <x-dashboard.field name="form.url" :label="__('landing_lists.marketplaces.fields.url')" :hint="__('landing_lists.marketplaces.hints.url')" type="url" dir="ltr" wire:model.live.blur="form.url" autocomplete="off" badge="required" maxlength="2048" />
                <x-dashboard.field name="form.color" :label="__('landing_lists.marketplaces.fields.color')" :hint="__('landing_lists.marketplaces.hints.color')" dir="ltr" wire:model.live.blur="form.color" autocomplete="off" badge="required" maxlength="7" />
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.landing-marketplaces.index')" />
    </form>
</div>
