<div class="form-friendly">
    <x-dashboard.page-header :title="__('history_types.title')" :description="__('history_types.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex justify-end">
            <x-dashboard.button :href="route('app.history-types.create')">{{ __('history_types.create') }}</x-dashboard.button>
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('history_types.fields.name_en') }}</th>
                        <th scope="col">{{ __('history_types.fields.name_id') }}</th>
                        <th scope="col">{{ __('history_types.fields.records') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('history_types.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($types as $type)
                        <tr wire:key="type-{{ $type->id }}" class="align-middle">
                            <td class="font-semibold"><span class="cell-truncate" title="{{ $type->names['en'] ?? $type->key }}">{{ $type->names['en'] ?? $type->key }}</span></td>
                            <td class="text-muted"><span class="cell-truncate" title="{{ $type->names['id'] ?? '' }}">{{ $type->names['id'] ?? '—' }}</span></td>
                            <td class="whitespace-nowrap text-muted">{{ number_format($type->histories_count) }}</td>
                            <td class="text-end whitespace-nowrap">
                                <a href="{{ route('app.history-types.edit', $type) }}" class="row-action">{{ __('history_types.edit') }}<span class="sr-only"> {{ $type->label() }}</span></a>
                                <button type="button" wire:click="move({{ $type->id }}, 'up')" @disabled($loop->first) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('history_types.move_up') }}<span class="sr-only"> {{ $type->label() }}</span></button>
                                <button type="button" wire:click="move({{ $type->id }}, 'down')" @disabled($loop->last) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('history_types.move_down') }}<span class="sr-only"> {{ $type->label() }}</span></button>
                                <button type="button" wire:click="delete({{ $type->id }})" data-confirm="{{ __('history_types.confirm_delete') }}" data-confirm-label="{{ __('history_types.delete') }}" class="row-action row-action--danger">{{ __('history_types.delete') }}<span class="sr-only"> {{ $type->label() }}</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-muted">{{ __('history_types.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>
    </x-dashboard.card>
</div>
