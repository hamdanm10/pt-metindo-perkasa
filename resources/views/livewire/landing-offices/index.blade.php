<div class="form-friendly">
    <x-dashboard.page-header :title="__('landing_lists.offices.title')" :description="__('landing_lists.offices.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex justify-end">
            <x-dashboard.button :href="route('app.landing-offices.create')">{{ __('landing_lists.offices.create') }}</x-dashboard.button>
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('landing_lists.offices.fields.city') }}</th>
                        <th scope="col">{{ __('landing_lists.offices.fields.name') }}</th>
                        <th scope="col">{{ __('landing_lists.status') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('landing_lists.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($offices as $office)
                        <tr wire:key="office-{{ $office->id }}" class="align-middle">
                            <td class="font-semibold"><span class="cell-truncate" title="{{ $office->city }}">{{ $office->city }}</span></td>
                            <td class="text-muted"><span class="cell-truncate" title="{{ $office->name }}">{{ $office->name }}</span></td>
                            <td>
                                <x-dashboard.badge :tone="$office->is_active ? 'active' : 'muted'">{{ $office->is_active ? __('landing_lists.on') : __('landing_lists.off') }}</x-dashboard.badge>
                            </td>
                            <td class="text-end whitespace-nowrap">
                                <a href="{{ route('app.landing-offices.edit', $office) }}" class="row-action">{{ __('landing_lists.edit') }}<span class="sr-only"> {{ $office->city }}</span></a>
                                <button type="button" wire:click="toggle({{ $office->id }})" class="row-action">{{ $office->is_active ? __('landing_lists.deactivate') : __('landing_lists.activate') }}<span class="sr-only"> {{ $office->city }}</span></button>
                                <button type="button" wire:click="move({{ $office->id }}, 'up')" @disabled($loop->first) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_up') }}<span class="sr-only"> {{ $office->city }}</span></button>
                                <button type="button" wire:click="move({{ $office->id }}, 'down')" @disabled($loop->last) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_down') }}<span class="sr-only"> {{ $office->city }}</span></button>
                                <button type="button" wire:click="delete({{ $office->id }})" data-confirm="{{ __('landing_lists.offices.confirm_delete') }}" data-confirm-label="{{ __('landing_lists.delete') }}" class="row-action row-action--danger">{{ __('landing_lists.delete') }}<span class="sr-only"> {{ $office->city }}</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-muted">{{ __('landing_lists.offices.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>
    </x-dashboard.card>
</div>
