<div class="form-friendly">
    <x-dashboard.page-header :title="__('landing_lists.testimonials.title')" :description="__('landing_lists.testimonials.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex justify-end">
            <x-dashboard.button :href="route('app.landing-testimonials.create')">{{ __('landing_lists.testimonials.create') }}</x-dashboard.button>
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('landing_lists.testimonials.fields.name') }}</th>
                        <th scope="col">{{ __('landing_lists.testimonials.fields.kind') }}</th>
                        <th scope="col">{{ __('landing_lists.testimonials.fields.quote') }}</th>
                        <th scope="col">{{ __('landing_lists.status') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('landing_lists.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr wire:key="testimonial-{{ $testimonial->id }}" class="align-middle">
                            <td class="font-semibold"><span class="cell-truncate" title="{{ $testimonial->name }}">{{ $testimonial->name }}</span></td>
                            <td class="whitespace-nowrap text-muted">{{ __('landing_lists.testimonials.kinds.'.$testimonial->kind) }}</td>
                            <td class="text-muted"><span class="cell-truncate" title="{{ $testimonial->quotes['en'] ?? '' }}">{{ $testimonial->quotes['en'] ?? '' }}</span></td>
                            <td>
                                <x-dashboard.badge :tone="$testimonial->is_active ? 'active' : 'muted'">{{ $testimonial->is_active ? __('landing_lists.on') : __('landing_lists.off') }}</x-dashboard.badge>
                            </td>
                            <td class="text-end whitespace-nowrap">
                                <a href="{{ route('app.landing-testimonials.edit', $testimonial) }}" class="row-action">{{ __('landing_lists.edit') }}<span class="sr-only"> {{ $testimonial->name }}</span></a>
                                <button type="button" wire:click="toggle({{ $testimonial->id }})" class="row-action">{{ $testimonial->is_active ? __('landing_lists.deactivate') : __('landing_lists.activate') }}<span class="sr-only"> {{ $testimonial->name }}</span></button>
                                <button type="button" wire:click="move({{ $testimonial->id }}, 'up')" class="row-action">{{ __('landing_lists.move_up') }}<span class="sr-only"> {{ $testimonial->name }}</span></button>
                                <button type="button" wire:click="move({{ $testimonial->id }}, 'down')" class="row-action">{{ __('landing_lists.move_down') }}<span class="sr-only"> {{ $testimonial->name }}</span></button>
                                <button type="button" wire:click="delete({{ $testimonial->id }})" data-confirm="{{ __('landing_lists.testimonials.confirm_delete') }}" data-confirm-label="{{ __('landing_lists.delete') }}" class="row-action row-action--danger">{{ __('landing_lists.delete') }}<span class="sr-only"> {{ $testimonial->name }}</span></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-muted">{{ __('landing_lists.testimonials.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>
    </x-dashboard.card>
</div>
