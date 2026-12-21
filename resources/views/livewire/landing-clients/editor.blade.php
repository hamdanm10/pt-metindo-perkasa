<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$client === null ? __('landing_lists.clients.kinds.'.$kind.'.create_title') : __('landing_lists.clients.kinds.'.$kind.'.edit_title')" :description="__('landing_lists.clients.form_description')" />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <form wire:submit="save" class="space-y-6" novalidate data-guard>
        <x-dashboard.card class="max-w-3xl">
            <div class="space-y-6">
                <x-dashboard.field name="form.name" :label="__('landing_lists.clients.fields.name')" :hint="__('landing_lists.clients.hints.name')" wire:model.live.blur="form.name" autocomplete="off" badge="required" maxlength="150" />

                <div>
                    <x-dashboard.form.dropzone name="form.logo" :label="__('landing_lists.clients.fields.logo')" :hint="__('landing_lists.clients.hints.logo')" :badge="$client === null ? 'required' : 'optional'" :file="$form->logo?->getClientOriginalName()" wire:model="form.logo" accept="image/jpeg,image/png,image/webp" />
                    @if ($form->logo && $form->logo->isPreviewable() && ! $errors->has('form.logo'))
                        <img src="{{ $form->logo->temporaryUrl() }}" alt="" class="mt-4 max-h-32 w-auto max-w-full rounded-lg border border-ink/10 bg-lavender object-contain p-2">
                    @elseif ($currentLogo)
                        <figure class="mt-4">
                            <img src="{{ $currentLogo }}" alt="" class="max-h-32 w-auto max-w-full rounded-lg border border-ink/10 bg-lavender object-contain p-2">
                            <figcaption class="mt-1 text-sm text-muted">{{ __('landing_lists.clients.logo_current') }}</figcaption>
                        </figure>
                    @endif
                </div>
            </div>
        </x-dashboard.card>

        <x-dashboard.form.actions :cancel="route($routes.'.index')" target="save,form.logo" />
    </form>
</div>
