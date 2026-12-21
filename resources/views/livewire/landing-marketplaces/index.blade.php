<div class="form-friendly">
    <x-dashboard.page-header :title="__('landing_lists.marketplaces.title')" :description="__('landing_lists.marketplaces.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex justify-end">
            <x-dashboard.button :href="route('app.landing-marketplaces.create')">{{ __('landing_lists.marketplaces.create') }}</x-dashboard.button>
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('landing_lists.marketplaces.fields.name') }}</th>
                        <th scope="col">{{ __('landing_lists.marketplaces.fields.url') }}</th>
                        <th scope="col">{{ __('landing_lists.status') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('landing_lists.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stores as $store)
                        <tr wire:key="store-{{ $store->id }}" class="align-middle">
                            <td class="font-semibold"><span class="cell-truncate" title="{{ $store->name }}">{{ $store->name }}</span></td>
                            <td class="text-muted" dir="ltr"><span class="cell-truncate" title="{{ $store->url }}">{{ $store->url }}</span></td>
                            <td>
                                <x-dashboard.badge :tone="$store->is_active ? 'active' : 'muted'">{{ $store->is_active ? __('landing_lists.on') : __('landing_lists.off') }}</x-dashboard.badge>
                            </td>
                            <td class="text-end whitespace-nowrap">
                                <a href="{{ route('app.landing-marketplaces.edit', $store) }}" class="row-action">{{ __('landing_lists.edit') }}<span class="sr-only"> {{ $store->name }}</span></a>
                                <button type="button" wire:click="toggle({{ $store->id }})" class="row-action">{{ $store->is_active ? __('landing_lists.deactivate') : __('landing_lists.activate') }}<span class="sr-only"> {{ $store->name }}</span></button>
                                <button type="button" wire:click="move({{ $store->id }}, 'up')" @disabled($loop->first) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_up') }}<span class="sr-only"> {{ $store->name }}</span></button>
                                <button type="button" wire:click="move({{ $store->id }}, 'down')" @disabled($loop->last) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_down') }}<span class="sr-only"> {{ $store->name }}</span></button>
                                <button type="button" wire:click="delete({{ $store->id }})" data-confirm="{{ __('landing_lists.marketplaces.confirm_delete') }}" data-confirm-label="{{ __('landing_lists.delete') }}" class="row-action row-action--danger">{{ __('landing_lists.delete') }}<span class="sr-only"> {{ $store->name }}</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-muted">{{ __('landing_lists.marketplaces.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>
    </x-dashboard.card>
</div>
