<div class="form-friendly">
    <x-dashboard.page-header :title="$kind === '' ? __('histories.title') : __('histories.kinds.'.$kind.'.title')" :description="$kind === '' ? __('histories.description') : __('histories.kinds.'.$kind.'.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="grid flex-1 gap-4 sm:grid-cols-2 {{ $area === 'app' ? 'lg:grid-cols-3' : '' }}">
                <x-dashboard.field name="search" :label="$area === 'app' ? __('histories.search') : __('histories.search_own')" type="search" wire:model.live.debounce.300ms="search" />
                <x-dashboard.lookup-field name="type" :label="__('histories.fields.type')">
                    <livewire:lookup source="history_type" wire:model.live="type" input-id="type" :placeholder="__('histories.all_types')" :empty-label="__('histories.all_types')" :invalid="false" />
                </x-dashboard.lookup-field>
                @if ($area === 'app')
                    <x-dashboard.lookup-field name="customer" :label="__('histories.kinds.'.$kind.'.owner')">
                        <livewire:lookup :source="$kind" wire:model.live="customer" input-id="customer" :placeholder="__('histories.kinds.'.$kind.'.all_owners')" :empty-label="__('histories.kinds.'.$kind.'.all_owners')" :invalid="false" />
                    </x-dashboard.lookup-field>
                @endif
            </div>
            @if ($canCreate)
                <x-dashboard.button :href="route($routes.'.create')">{{ __('histories.create') }}</x-dashboard.button>
            @endif
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('histories.fields.title') }}</th>
                        @if ($area === 'app')
                            <th scope="col">{{ __('histories.kinds.'.$kind.'.owner') }}</th>
                        @endif
                        <th scope="col">{{ __('histories.fields.type') }}</th>
                        <th scope="col">{{ __('histories.fields.occurred_at') }}</th>
                        <th scope="col">{{ __('histories.contents') }}</th>
                        @if ($area === 'app')
                            <th scope="col">{{ __('histories.fields.created_by') }}</th>
                        @endif
                        <th scope="col"><span class="sr-only">{{ __('histories.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($histories as $history)
                        <tr wire:key="history-{{ $history->id }}" class="align-middle">
                            <td>
                                <a href="{{ route($routes.'.show', $history) }}" class="cell-truncate font-semibold hover:text-brand-700" title="{{ $history->title }}">{{ $history->title }}</a>
                            </td>
                            @if ($area === 'app')
                                <td class="text-muted"><span class="cell-truncate" title="{{ $history->customer->name }}">{{ $history->customer->name }}</span></td>
                            @endif
                            <td><x-dashboard.badge>{{ $history->type->label() }}</x-dashboard.badge></td>
                            <td class="whitespace-nowrap text-muted">{{ $history->occurred_at->isoFormat('LL') }}</td>
                            <td class="text-muted">
                                {{ trans_choice('histories.questions_count', $history->questions_count) }}
                                @if ($history->files_count > 0)
                                    <span class="block text-xs">{{ trans_choice('histories.files_count', $history->files_count) }}</span>
                                @endif
                            </td>
                            @if ($area === 'app')
                                <td class="text-muted"><span class="cell-truncate" title="{{ $history->creator?->name ?? __('histories.unknown_author') }}">{{ $history->creator?->name ?? __('histories.unknown_author') }}</span></td>
                            @endif
                            <td class="text-end whitespace-nowrap">
                                <a href="{{ route($routes.'.show', $history) }}" class="row-action">{{ __('histories.view') }}<span class="sr-only"> {{ $history->title }}</span></a>
                                @can('update', $history)
                                    <a href="{{ route($routes.'.edit', $history) }}" class="row-action">{{ __('histories.edit') }}<span class="sr-only"> {{ $history->title }}</span></a>
                                @endcan
                                @can('delete', $history)
                                    <button type="button" wire:click="delete({{ $history->id }})" data-confirm="{{ __('histories.confirm_delete') }}" data-confirm-label="{{ __('histories.delete') }}" class="row-action row-action--danger">{{ __('histories.delete') }}<span class="sr-only"> {{ $history->title }}</span></button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $area === 'app' ? 7 : 5 }}" class="py-12 text-center text-muted">{{ $search !== '' || $customer !== '' || $type !== '' ? __('histories.empty_filtered') : __('histories.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>

        <div class="mt-6">{{ $histories->links() }}</div>
    </x-dashboard.card>
</div>
