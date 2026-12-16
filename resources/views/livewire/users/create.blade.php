<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="__('users.kinds.'.$kind.'.create_title')" :description="__('users.kinds.'.$kind.'.create_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.field name="form.name" :label="__('users.fields.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" />
                <x-dashboard.field name="form.email" :label="__('users.fields.email')" type="email" wire:model.live.blur="form.email" autocomplete="off" badge="required" />
                <x-dashboard.field name="form.password" :label="__('users.fields.initial_password')" :hint="__('users.password_hint')" type="password" wire:model="form.password" autocomplete="new-password" badge="required" />
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route($prefix.'.index')" />
    </form>
</div>
