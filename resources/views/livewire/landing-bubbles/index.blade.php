<div class="form-friendly">
    <x-dashboard.page-header :title="__('landing_lists.bubbles.title')" :description="__('landing_lists.bubbles.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex items-center justify-end gap-4">
            @unless ($canAdd)
                <p class="text-sm text-muted">{{ __('landing_lists.bubbles.errors.max', ['max' => \App\Models\LandingBubble::MAX]) }}</p>
            @endunless
            @if ($canAdd)
                <x-dashboard.button :href="route('app.landing-bubbles.create')">{{ __('landing_lists.bubbles.create') }}</x-dashboard.button>
            @endif
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('landing_lists.bubbles.fields.image') }}</th>
                        <th scope="col">{{ __('landing_lists.bubbles.fields.text') }}</th>
                        <th scope="col">{{ __('landing_lists.status') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('landing_lists.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bubbles as $bubble)
                        @php($label = $bubble->texts['en'] ?? (string) collect($bubble->texts)->first())
                        <tr wire:key="bubble-{{ $bubble->id }}" class="align-middle">
                            <td>
                                @if ($bubble->image_path)
                                    <img src="{{ $images->url($bubble->image_path) }}" alt="" loading="lazy" class="size-10 rounded border border-ink/10 bg-lavender object-contain p-1">
                                @else
                                    <span class="text-muted">&ndash;</span>
                                @endif
                            </td>
                            <td class="font-semibold"><span class="cell-truncate" title="{{ $label }}">{{ $label }}</span></td>
                            <td>
                                <x-dashboard.badge :tone="$bubble->is_active ? 'active' : 'muted'">{{ $bubble->is_active ? __('landing_lists.on') : __('landing_lists.off') }}</x-dashboard.badge>
                            </td>
                            <td class="text-end whitespace-nowrap">
                                <a href="{{ route('app.landing-bubbles.edit', $bubble) }}" class="row-action">{{ __('landing_lists.edit') }}<span class="sr-only"> {{ $label }}</span></a>
                                <button type="button" wire:click="toggle({{ $bubble->id }})" class="row-action">{{ $bubble->is_active ? __('landing_lists.deactivate') : __('landing_lists.activate') }}<span class="sr-only"> {{ $label }}</span></button>
                                <button type="button" wire:click="move({{ $bubble->id }}, 'up')" @disabled($loop->first) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_up') }}<span class="sr-only"> {{ $label }}</span></button>
                                <button type="button" wire:click="move({{ $bubble->id }}, 'down')" @disabled($loop->last) class="row-action disabled:cursor-not-allowed disabled:opacity-40">{{ __('landing_lists.move_down') }}<span class="sr-only"> {{ $label }}</span></button>
                                <button type="button" wire:click="delete({{ $bubble->id }})" data-confirm="{{ __('landing_lists.bubbles.confirm_delete') }}" data-confirm-label="{{ __('landing_lists.delete') }}" class="row-action row-action--danger">{{ __('landing_lists.delete') }}<span class="sr-only"> {{ $label }}</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-muted">{{ __('landing_lists.bubbles.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>
    </x-dashboard.card>
</div>
