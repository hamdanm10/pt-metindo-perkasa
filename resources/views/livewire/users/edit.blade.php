<div class="form-friendly space-y-6">
    <x-dashboard.page-header :title="$user->name" :description="__('users.kinds.'.$kind.'.edit_description')">
        <p class="mt-3 text-sm font-bold" dir="ltr">{{ $user->email }}</p>
    </x-dashboard.page-header>

    <x-dashboard.flash />

    <x-dashboard.form.errors :linked="false" class="max-w-3xl" />

    <x-dashboard.card class="max-w-3xl">
        <h2 class="text-xl font-bold">{{ __('users.kinds.'.$kind.'.edit_title') }}</h2>
        <form wire:submit="save" class="mt-6 space-y-6" novalidate data-guard>
            <x-dashboard.field name="form.name" :label="__('users.fields.name')" wire:model="form.name" autocomplete="off" badge="required" />
            <x-dashboard.field name="form.email" :label="__('users.fields.email')" type="email" wire:model="form.email" autocomplete="off" badge="required" />

            <div class="flex flex-wrap gap-3">
                <x-dashboard.button type="submit">{{ __('users.save') }}</x-dashboard.button>
                <x-dashboard.button variant="secondary" :href="route($prefix.'.index')">{{ __('users.kinds.'.$kind.'.back') }}</x-dashboard.button>
            </div>
        </form>
    </x-dashboard.card>

    <x-dashboard.card class="max-w-3xl">
        <h2 class="text-xl font-bold">{{ __('users.reset_title') }}</h2>
        <p class="mt-2 text-sm text-muted">{{ __('users.reset_text') }}</p>
        <form wire:submit="resetPassword" class="mt-6 space-y-6" novalidate data-guard>
            <x-dashboard.field name="newPassword" :label="__('users.fields.new_password')" :hint="__('users.password_hint')" type="password" wire:model="newPassword" autocomplete="new-password" badge="required" />
            <x-dashboard.button type="submit" variant="secondary">{{ __('users.reset_password') }}</x-dashboard.button>
        </form>
    </x-dashboard.card>

    @can('setActive', $user)
        <x-dashboard.card class="max-w-3xl">
            <h2 class="text-xl font-bold">{{ __('users.status_title') }}</h2>
            <p class="mt-2 text-sm text-muted">{{ $user->is_active ? __('users.deactivate_text') : __('users.activate_text') }}</p>
            <div class="mt-6">
                @if ($user->is_active)
                    <x-dashboard.button variant="danger" wire:click="toggleActive" data-confirm="{{ __('users.confirm_deactivate') }}" data-confirm-label="{{ __('users.deactivate') }}">{{ __('users.deactivate') }}</x-dashboard.button>
                @else
                    <x-dashboard.button wire:click="toggleActive">{{ __('users.activate') }}</x-dashboard.button>
                @endif
            </div>
        </x-dashboard.card>
    @endcan
</div>
