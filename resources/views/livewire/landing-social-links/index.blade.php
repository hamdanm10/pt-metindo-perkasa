<div class="form-friendly">
    <x-dashboard.page-header :title="__('landing_lists.social_links.title')" :description="__('landing_lists.social_links.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex justify-end">
            <x-dashboard.button :href="route('app.landing-social-links.create')">{{ __('landing_lists.social_links.create') }}</x-dashboard.button>
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('landing_lists.social_links.fields.platform') }}</th>
                        <th scope="col">{{ __('landing_lists.social_links.fields.url') }}</th>
                        <th scope="col">{{ __('landing_lists.status') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('landing_lists.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($links as $link)
                        @php($name = \App\Models\LandingSocialLink::PLATFORMS[$link->platform] ?? $link->platform)
                        <tr wire:key="social-link-{{ $link->id }}" class="align-middle">
                            <td class="font-semibold whitespace-nowrap">{{ $name }}</td>
                            <td class="text-muted"><span class="cell-truncate" title="{{ $link->url }}" dir="ltr">{{ $link->url }}</span></td>
                            <td>
                                <x-dashboard.badge :tone="$link->is_active ? 'active' : 'muted'">{{ $link->is_active ? __('landing_lists.on') : __('landing_lists.off') }}</x-dashboard.badge>
                            </td>
                            <td class="text-end whitespace-nowrap">
                                <a href="{{ route('app.landing-social-links.edit', $link) }}" class="row-action">{{ __('landing_lists.edit') }}<span class="sr-only"> {{ $name }}</span></a>
                                <button type="button" wire:click="toggle({{ $link->id }})" class="row-action">{{ $link->is_active ? __('landing_lists.deactivate') : __('landing_lists.activate') }}<span class="sr-only"> {{ $name }}</span></button>
                                <button type="button" wire:click="move({{ $link->id }}, 'up')" @disabled($loop->first) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_up') }}<span class="sr-only"> {{ $name }}</span></button>
                                <button type="button" wire:click="move({{ $link->id }}, 'down')" @disabled($loop->last) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_down') }}<span class="sr-only"> {{ $name }}</span></button>
                                <button type="button" wire:click="delete({{ $link->id }})" data-confirm="{{ __('landing_lists.social_links.confirm_delete') }}" data-confirm-label="{{ __('landing_lists.delete') }}" class="row-action row-action--danger">{{ __('landing_lists.delete') }}<span class="sr-only"> {{ $name }}</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-muted">{{ __('landing_lists.social_links.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>
    </x-dashboard.card>
</div>
