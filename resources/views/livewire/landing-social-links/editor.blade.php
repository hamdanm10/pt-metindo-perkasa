<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$link === null ? __('landing_lists.social_links.create_title') : __('landing_lists.social_links.edit_title')" :description="__('landing_lists.social_links.form_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.select name="form.platform" :label="__('landing_lists.social_links.fields.platform')" wire:model="form.platform" badge="required">
                    @foreach ($platforms as $key => $name)
                        <option value="{{ $key }}">{{ $name }}</option>
                    @endforeach
                </x-dashboard.select>
                <x-dashboard.field name="form.url" :label="__('landing_lists.social_links.fields.url')" :hint="__('landing_lists.social_links.hints.url')" type="url" dir="ltr" wire:model.live.blur="form.url" autocomplete="off" badge="required" maxlength="2048" />
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route('app.landing-social-links.index')" />
    </form>
</div>
