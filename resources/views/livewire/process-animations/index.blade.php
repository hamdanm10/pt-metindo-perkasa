<div class="form-friendly">
    <x-dashboard.page-header :title="__('process_animations.title')" :description="__('process_animations.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <x-dashboard.table>
            <thead>
                <tr>
                    <th scope="col">{{ __('process_animations.fields.animation') }}</th>
                    <th scope="col">{{ __('process_animations.fields.description') }}</th>
                    <th scope="col">{{ __('process_animations.fields.languages') }}</th>
                    <th scope="col"><span class="sr-only">{{ __('process_animations.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($animations as $animation)
                    @php($filled = $languages[$animation->value] ?? [])
                    <tr wire:key="animation-{{ $animation->value }}" class="align-middle">
                        <td class="font-semibold whitespace-nowrap">{{ $titles[$animation->value] }}</td>
                        <td class="text-muted"><span class="cell-truncate" title="{{ $english[$animation->value] ?? '' }}">{{ $english[$animation->value] ?? '' }}</span></td>
                        <td>
                            <ul class="flex gap-1.5">
                                @foreach ($locales as $code)
                                    <li>
                                        <x-dashboard.badge :tone="in_array($code, $filled, true) ? 'active' : 'muted'">
                                            <span class="uppercase" aria-hidden="true">{{ $code }}</span>
                                            <span class="sr-only">{{ config("locales.locales.{$code}.name") }}:</span>
                                            <span class="sr-only">{{ __(in_array($code, $filled, true) ? 'process_animations.language_filled' : 'process_animations.language_empty') }}</span>
                                        </x-dashboard.badge>
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-end whitespace-nowrap">
                            <a href="{{ route('app.process-animations.edit', $animation->value) }}" class="row-action">{{ __('process_animations.edit') }}<span class="sr-only"> {{ $titles[$animation->value] }}</span></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-dashboard.table>
    </x-dashboard.card>
</div>
