<div class="form-friendly">
    <x-dashboard.page-header :title="__('article_manager.title')" :description="__('article_manager.description')" />

    <x-dashboard.flash />

    <x-dashboard.card>
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="grid flex-1 gap-4 sm:grid-cols-3">
                <x-dashboard.field name="search" :label="__('article_manager.search')" type="search" wire:model.live.debounce.300ms="search" />
                <x-dashboard.select name="type" :label="__('article_manager.fields.type')" wire:model.live="type">
                    <option value="">{{ __('article_manager.all_types') }}</option>
                    @foreach (\App\Enums\ArticleType::cases() as $case)
                        <option value="{{ $case->value }}">{{ __('article_manager.types.'.$case->value) }}</option>
                    @endforeach
                </x-dashboard.select>
                <x-dashboard.select name="status" :label="__('article_manager.fields.status')" wire:model.live="status">
                    <option value="">{{ __('article_manager.all_statuses') }}</option>
                    @foreach (\App\Enums\PublicationStatus::cases() as $case)
                        <option value="{{ $case->value }}">{{ __('article_manager.status.'.$case->value) }}</option>
                    @endforeach
                </x-dashboard.select>
            </div>
            <x-dashboard.button :href="route('app.articles.create')">{{ __('article_manager.create') }}</x-dashboard.button>
        </div>

        <div class="mt-6">
            <x-dashboard.table>
                <thead>
                    <tr>
                        <th scope="col">{{ __('article_manager.fields.title') }}</th>
                        <th scope="col">{{ __('article_manager.fields.type') }}</th>
                        <th scope="col">{{ __('article_manager.fields.languages') }}</th>
                        <th scope="col">{{ __('article_manager.fields.views') }}</th>
                        <th scope="col">{{ __('article_manager.fields.created_by') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('article_manager.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        @php
                            $translations = $article->translations->keyBy('locale');
                            $title = $article->displayTitle() ?? __('article_manager.untitled');
                        @endphp
                        <tr wire:key="article-{{ $article->id }}" class="align-middle">
                            <td class="font-semibold"><span class="cell-truncate" title="{{ $title }}">{{ $title }}</span></td>
                            <td><x-dashboard.badge tone="role">{{ __('article_manager.types.'.$article->type->value) }}</x-dashboard.badge></td>
                            <td>
                                <ul class="flex gap-1.5">
                                    @foreach (config('locales.landing') as $code)
                                        @php($translation = $translations->get($code))
                                        <li>
                                            <x-dashboard.badge :tone="$translation?->status === \App\Enums\PublicationStatus::Published ? 'active' : 'muted'">
                                                <span class="uppercase" aria-hidden="true">{{ $code }}</span>
                                                <span class="sr-only">{{ config("locales.locales.{$code}.name") }}:</span>
                                                <span class="sr-only">{{ __('article_manager.status.'.($translation?->status->value ?? 'none')) }}</span>
                                            </x-dashboard.badge>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                @php($published = $article->translations->filter(fn ($item) => $item->status === \App\Enums\PublicationStatus::Published))
                                @if ($published->isEmpty())
                                    <span class="text-muted" aria-label="{{ __('article_manager.no_views') }}">&mdash;</span>
                                @else
                                    <div class="flex items-center gap-3 whitespace-nowrap tabular-nums">
                                        <span class="inline-flex items-center gap-1.5 text-base font-black">
                                            <x-dashboard.icon name="eye" class="size-4 text-muted" />
                                            {{ \Illuminate\Support\Number::format($published->sum('views_count')) }}
                                            <span class="sr-only">{{ __('article_manager.fields.views') }}</span>
                                        </span>
                                        <span class="h-4 w-px bg-ink/20" aria-hidden="true"></span>
                                        <ul class="flex gap-x-3 text-xs text-muted">
                                            @foreach ($published as $item)
                                                <li><span class="font-bold uppercase text-ink">{{ $item->locale }}</span> {{ \Illuminate\Support\Number::abbreviate($item->views_count, maxPrecision: 1) }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </td>
                            <td class="text-muted"><span class="cell-truncate" title="{{ $article->creator?->name ?? __('article_manager.unknown_author') }}">{{ $article->creator?->name ?? __('article_manager.unknown_author') }}</span></td>
                            <td class="text-end whitespace-nowrap">
                                @can('update', $article)
                                    <a href="{{ route('app.articles.edit', $article) }}" class="row-action">{{ __('article_manager.edit') }}<span class="sr-only"> {{ $title }}</span></a>
                                @endcan
                                @can('delete', $article)
                                    <button type="button" wire:click="delete({{ $article->id }})" data-confirm="{{ __('article_manager.confirm_delete') }}" data-confirm-label="{{ __('article_manager.delete') }}" class="row-action row-action--danger">{{ __('article_manager.delete') }}<span class="sr-only"> {{ $title }}</span></button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-muted">{{ __('article_manager.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-dashboard.table>
        </div>

        <div class="mt-6">{{ $articles->links() }}</div>
    </x-dashboard.card>
</div>
