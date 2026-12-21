<div class="form-friendly">
    <x-dashboard.page-header :title="__('landing_lists.clients.kinds.'.$kind.'.title')" :description="__('landing_lists.clients.kinds.'.$kind.'.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex justify-end">
            <x-dashboard.button :href="route($routes.'.create')">{{ __('landing_lists.clients.kinds.'.$kind.'.create') }}</x-dashboard.button>
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('landing_lists.clients.fields.logo') }}</th>
                        <th scope="col">{{ __('landing_lists.clients.fields.name') }}</th>
                        <th scope="col">{{ __('landing_lists.status') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('landing_lists.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr wire:key="client-{{ $client->id }}" class="align-middle">
                            <td><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($client->logo_path) }}" alt="" loading="lazy" class="h-10 w-20 rounded border border-ink/10 bg-lavender object-contain p-1"></td>
                            <td class="font-semibold"><span class="cell-truncate" title="{{ $client->name }}">{{ $client->name }}</span></td>
                            <td>
                                <x-dashboard.badge :tone="$client->is_active ? 'active' : 'muted'">{{ $client->is_active ? __('landing_lists.on') : __('landing_lists.off') }}</x-dashboard.badge>
                            </td>
                            <td class="text-end whitespace-nowrap">
                                <a href="{{ route($routes.'.edit', $client) }}" class="row-action">{{ __('landing_lists.edit') }}<span class="sr-only"> {{ $client->name }}</span></a>
                                <button type="button" wire:click="toggle({{ $client->id }})" class="row-action">{{ $client->is_active ? __('landing_lists.deactivate') : __('landing_lists.activate') }}<span class="sr-only"> {{ $client->name }}</span></button>
                                <button type="button" wire:click="move({{ $client->id }}, 'up')" @disabled($loop->first) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_up') }}<span class="sr-only"> {{ $client->name }}</span></button>
                                <button type="button" wire:click="move({{ $client->id }}, 'down')" @disabled($loop->last) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_down') }}<span class="sr-only"> {{ $client->name }}</span></button>
                                <button type="button" wire:click="delete({{ $client->id }})" data-confirm="{{ __('landing_lists.clients.kinds.'.$kind.'.confirm_delete') }}" data-confirm-label="{{ __('landing_lists.delete') }}" class="row-action row-action--danger">{{ __('landing_lists.delete') }}<span class="sr-only"> {{ $client->name }}</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-muted">{{ __('landing_lists.clients.kinds.'.$kind.'.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>
    </x-dashboard.card>
</div>
